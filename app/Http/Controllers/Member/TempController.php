<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use App\Models\Booking;
use App\Models\Temp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TempController extends Controller
{
    public function tambahKeranjang(Request $request)
    {
        $userId = auth()->id();
        $bukuId = $request->id;

        // Cek stok buku/barang
        $barang = Buku::findOrFail($bukuId);
        if ($barang->stok <= 0) {
            return redirect()->back()->with('error', 'Stok barang ini sedang kosong.');
        }

        // Cek apakah buku yang diklik booking dengan user yang sedang login sudah ada di tabel temp atau belum
        $cek_keranjang = Temp::where(['id_buku' => $bukuId, 'id_user' => $userId])->count();
        
        $cek_pinjam = DB::table('pinjam as a')
            ->join('pinjam_detail as b', 'a.no_pinjam', '=', 'b.no_pinjam')
            ->where('a.id_user', $userId)
            ->where('b.id_buku', $bukuId)
            ->where('b.status', 'Pinjam')
            ->count();

        // Jika buku yang diklik booking sudah ada di temp atau sedang dipinjam
        if ($cek_keranjang > 0 || $cek_pinjam > 0) {
            return redirect()->route('member.index')->with('error', 'Barang sudah ada di keranjang atau sedang dipinjam.');
        }

        // Cek apakah ada data buku yang belum diambil (masih booking)
        $cek_booking = Booking::where('id_user', $userId)->count();
        if ($cek_booking > 0) {
            return redirect()->route('member.index')->with('error', 'Masih ada barang yang belum diambil di daftar booking. Silakan ambil barang atau menunggu pembatalan otomatis.');
        }

        // Cek jumlah buku dalam keranjang
        $cek_limit = Temp::where(['id_user' => $userId])->count();

        // Cek jumlah buku yang sedang dipinjam
        $total_pinjam = DB::table('pinjam as a')
            ->join('pinjam_detail as b', 'a.no_pinjam', '=', 'b.no_pinjam')
            ->where('a.id_user', $userId)
            ->where('b.status', 'Pinjam')
            ->count();

        // Jika jumlah keranjang + booking + pinjam sama dengan/lebih dari 3
        if (($total_pinjam + $cek_booking + $cek_limit) >= 3) {
            return redirect()->route('member.index')->with('error', 'Total barang di keranjang, booking, dan sedang pinjam maksimal 3 item.');
        }

        Temp::create([
            'id_buku' => $bukuId,
            'id_user' => $userId,
        ]);

        return redirect()->route('member.index')->with('success', 'Barang berhasil ditambahkan ke keranjang!');
    }

    public function dataKeranjang(User $user)
    {
        // Pastikan hanya user yang bersangkutan atau admin yang dapat melihat
        if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
            return redirect()->route('member.index')->with('error', 'Akses ditolak.');
        }

        $data_keranjang = Temp::with('buku', 'buku.kategori')
            ->where('id_user', $user->id)
            ->get();

        if (count($data_keranjang) == 0) {
            return redirect()->route('member.index')->with('info', 'Tidak ada barang di keranjang booking Anda.');
        }

        return view('member.data_keranjang', compact('data_keranjang'));
    }

    public function hapusKeranjang($buku, $user)
    {
        Temp::where('id_buku', $buku)
            ->where('id_user', $user)
            ->delete();

        return redirect()->back()->with('success', 'Barang berhasil dihapus dari keranjang.');
    }

    public function simpanBooking(Request $request)
    {
        $userId = $request->id ?? auth()->id();
        $cek_stok = Temp::with('buku')->where('id_user', $userId)->get();

        if ($cek_stok->isEmpty()) {
            return redirect()->route('member.index')->with('error', 'Keranjang booking Anda kosong.');
        }

        // Loop melalui setiap buku untuk memeriksa stok
        foreach ($cek_stok as $item) {
            if ($item->buku->stok <= 0) {
                return redirect()->back()->with('error', "Stok barang {$item->buku->judul_buku} habis, silakan hapus dari keranjang.");
            }
        }

        // Generate id_booking: B + ymd + 001
        $today = Carbon::today()->format('ymd');

        $latestBooking = DB::table('booking')
            ->whereDate('tgl_booking', Carbon::today())
            ->orderBy('id', 'desc')
            ->first();
        $latestBookingId = $latestBooking ? intval(substr($latestBooking->id_booking, -3)) : 0;

        $latestPinjam = DB::table('pinjam')
            ->whereDate('tgl_pinjam', Carbon::today())
            ->orderBy('id', 'desc')
            ->first();
        $latestPinjamId = $latestPinjam && !empty($latestPinjam->id_booking) ? intval(substr($latestPinjam->id_booking, -3)) : 0;

        $latestIdBooking = max($latestBookingId, $latestPinjamId);
        $newIdBooking = 'B' . $today . str_pad($latestIdBooking + 1, 3, '0', STR_PAD_LEFT);

        $tgl_booking = Carbon::now();
        $batas_ambil = $tgl_booking->copy()->addDay(); // 1x24 jam

        DB::beginTransaction();
        try {
            DB::table('booking')->insert([
                'id_booking' => $newIdBooking,
                'tgl_booking' => $tgl_booking,
                'batas_ambil' => $batas_ambil,
                'id_user' => $userId,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            foreach ($cek_stok as $item) {
                DB::table('booking_detail')->insert([
                    'id_booking' => $newIdBooking,
                    'id_buku' => $item->id_buku,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                // Kurangi stok dan tambah dibooking
                DB::table('buku')->where('id', $item->id_buku)->update([
                    'stok' => DB::raw('stok - 1'),
                    'dibooking' => DB::raw('dibooking + 1'),
                ]);
            }

            // Hapus dari keranjang temp
            Temp::where('id_user', $userId)->delete();

            DB::commit();

            return redirect()->route('member.dataBooking', $userId)->with('success', 'Booking berhasil dibuat! Kode Booking: ' . $newIdBooking . '. Harap ambil barang di Pos RW dalam 1x24 jam.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menyimpan booking: ' . $e->getMessage());
        }
    }
}
