<?php

namespace App\Http\Controllers;

use App\Exports\PinjamExport;
use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Buku;
use App\Models\Pinjam;
use App\Models\PinjamDetail;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;

class PinjamController extends Controller
{
    /**
     * Tampilan Sedang Pinjam untuk Member/Warga
     */
    public function sedangPinjam(User $user)
    {
        if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
            return redirect()->route('member.index')->with('error', 'Akses ditolak.');
        }

        $sedang_pinjam = Pinjam::with([
            'pinjam_detail' => function ($query) {
                $query->where('status', 'Pinjam');
            },
            'pinjam_detail.buku.kategori',
            'pinjam_detail.petugas_kembali',
            'petugas_pinjam'
        ])
        ->where('id_user', $user->id)
        ->whereHas('pinjam_detail', function ($q) {
            $q->where('status', 'Pinjam');
        })
        ->orderBy('no_pinjam', 'ASC')
        ->get();

        if ($sedang_pinjam->isEmpty()) {
            return redirect()->route('member.index')->with('info', 'Tidak ada barang yang sedang Anda pinjam.');
        }

        return view('member.sedang_pinjam', compact('sedang_pinjam', 'user'));
    }

    /**
     * Tampilan Riwayat Pinjam untuk Member/Warga
     */
    public function riwayatPinjam(User $user)
    {
        if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
            return redirect()->route('member.index')->with('error', 'Akses ditolak.');
        }

        $riwayat_pinjam = Pinjam::with([
            'pinjam_detail.buku.kategori',
            'pinjam_detail.petugas_kembali',
            'petugas_pinjam'
        ])
        ->where('id_user', $user->id)
        ->orderBy('no_pinjam', 'DESC')
        ->get();

        if ($riwayat_pinjam->isEmpty()) {
            return redirect()->route('member.index')->with('info', 'Belum ada riwayat peminjaman barang.');
        }

        return view('member.riwayat_pinjam', compact('riwayat_pinjam', 'user'));
    }

    /**
     * Tampilan Data Transaksi Peminjaman untuk Admin
     */
    public function index(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = Pinjam::with([
            'pinjam_detail' => function ($query) {
                $query->where('status', 'Pinjam');
            },
            'pinjam_detail.buku',
            'pinjam_detail.petugas_kembali',
            'petugas_pinjam',
            'anggota'
        ])
        ->whereHas('pinjam_detail', function ($query) {
            $query->where('status', 'Pinjam');
        });

        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween('tgl_pinjam', [$startDate, Carbon::parse($endDate)->endOfDay()->toDateTimeString()]);
        }

        $data_pinjam = $query->orderBy('no_pinjam', 'DESC')->get();

        return view('admin.pinjam.index', compact('data_pinjam', 'startDate', 'endDate'));
    }

    /**
     * Data AJAX untuk DataTable Peminjaman
     */
    public function getData(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = Pinjam::with([
            'pinjam_detail' => function ($query) {
                $query->where('status', 'Pinjam');
            },
            'pinjam_detail.buku',
            'pinjam_detail.petugas_kembali',
            'petugas_pinjam',
            'anggota'
        ])
        ->whereHas('pinjam_detail', function ($query) {
            $query->where('status', 'Pinjam');
        });

        if (!empty($startDate) && !empty($endDate)) {
            $query->whereBetween('tgl_pinjam', [$startDate, Carbon::parse($endDate)->endOfDay()->toDateTimeString()]);
        }

        $data_pinjam = $query->orderBy('no_pinjam', 'DESC')->get();

        $rows = [];
        $index = 1;
        foreach ($data_pinjam as $pinjam) {
            foreach ($pinjam->pinjam_detail as $detail) {
                $rows[] = [
                    'DT_RowIndex' => $index++,
                    'no_pinjam' => $pinjam->no_pinjam,
                    'tgl_pinjam' => Carbon::parse($pinjam->tgl_pinjam)->format('d-m-Y H:i'),
                    'tgl_kembali' => $detail->tgl_kembali ? Carbon::parse($detail->tgl_kembali)->format('d-m-Y') : '-',
                    'judul_buku' => $detail->buku->judul_buku ?? 'Barang Dihapus',
                    'status' => $detail->status,
                    'gambar' => $detail->buku && $detail->buku->image ? asset('storage/' . $detail->buku->image) : asset('storage/cover-buku/book-default-cover.jpg'),
                    'anggota' => $pinjam->anggota->nama ?? 'Tidak Ada Anggota',
                    'petugas' => $pinjam->petugas_pinjam->nama ?? 'Admin',
                    'id_buku' => $detail->id_buku,
                    'denda' => number_format($detail->denda, 0, ',', '.'),
                    'aksi' => url("admin/transaksi/pinjam/kembalikanBuku/{$pinjam->no_pinjam}/{$detail->id_buku}")
                ];
            }
        }

        return response()->json([
            'draw' => intval($request->draw),
            'recordsTotal' => count($rows),
            'recordsFiltered' => count($rows),
            'data' => $rows,
        ]);
    }

    /**
     * Proses Booking menjadi Peminjaman Aktif oleh Admin
     */
    public function store(Request $request)
    {
        $id_booking = $request->input('id_booking');
        $booking = Booking::where('id_booking', $id_booking)->firstOrFail();
        $id_user = $booking->id_user;

        // Buat no_pinjam format Pyymmdd001
        $todayDate = Carbon::now()->format('ymd');
        $countToday = Pinjam::whereDate('created_at', Carbon::today())->count();
        $nextPinjamNumber = str_pad($countToday + 1, 3, '0', STR_PAD_LEFT);
        $no_pinjam = 'P' . $todayDate . $nextPinjamNumber;

        $tgl_pinjam = Carbon::now();
        $status = 'Pinjam';

        DB::transaction(function () use ($request, $no_pinjam, $tgl_pinjam, $id_booking, $id_user, $status) {
            // Simpan header pinjam
            Pinjam::create([
                'no_pinjam' => $no_pinjam,
                'tgl_pinjam' => $tgl_pinjam,
                'id_booking' => $id_booking,
                'id_user' => $id_user,
                'id_petugas_pinjam' => Auth::id(),
            ]);

            $dendaList = $request->input('denda', []);
            $lamaList = $request->input('lama', []);
            $bookingDetails = BookingDetail::where('id_booking', $id_booking)->get();

            foreach ($bookingDetails as $index => $bDetail) {
                $id_buku = $bDetail->id_buku;
                $lama_pinjam = isset($lamaList[$index]) ? (int) $lamaList[$index] : 3;
                $denda = isset($dendaList[$index]) ? (float) $dendaList[$index] : 5000;
                $tgl_kembali = Carbon::parse($tgl_pinjam)->addDays($lama_pinjam);

                PinjamDetail::create([
                    'no_pinjam' => $no_pinjam,
                    'id_buku' => $id_buku,
                    'tgl_kembali' => $tgl_kembali,
                    'tgl_pengembalian' => null,
                    'denda' => $denda,
                    'lama_pinjam' => $lama_pinjam,
                    'status' => $status,
                ]);

                // Update stok buku: dibooking -= 1, dipinjam += 1
                $buku = Buku::find($id_buku);
                if ($buku) {
                    $buku->dibooking = max(0, $buku->dibooking - 1);
                    $buku->dipinjam += 1;
                    $buku->save();
                }
            }

            // Hapus data booking yang sudah diproses menjadi pinjam
            BookingDetail::where('id_booking', $id_booking)->delete();
            Booking::where('id_booking', $id_booking)->delete();
        });

        return redirect()->route('admin.transaksi.booking.index')
            ->with('success', "Barang berhasil dipinjamkan! No. Peminjaman: {$no_pinjam}");
    }

    /**
     * Proses Pengembalian Barang oleh Admin
     */
    public function kembalikanBuku($no_pinjam, $id_buku)
    {
        $pinjamDetail = PinjamDetail::where('no_pinjam', $no_pinjam)
            ->where('id_buku', $id_buku)
            ->first();

        if ($pinjamDetail) {
            $now = Carbon::now();
            $pinjamDetail->tgl_pengembalian = $now;
            $pinjamDetail->status = 'Kembali';
            $pinjamDetail->id_petugas_kembali = Auth::id();

            // Hitung denda jika telat
            $tglKembali = Carbon::parse($pinjamDetail->tgl_kembali);
            if ($now->gt($tglKembali)) {
                $terlambatHari = (int) ceil($tglKembali->diffInDays($now, false));
                if ($terlambatHari > 0) {
                    $nominalDenda = $pinjamDetail->denda * $terlambatHari;
                    Pinjam::where('no_pinjam', $no_pinjam)->increment('total_denda', $nominalDenda);
                }
            }

            $pinjamDetail->save();

            // Kembalikan stok buku/barang
            $buku = Buku::find($id_buku);
            if ($buku) {
                $buku->dipinjam = max(0, $buku->dipinjam - 1);
                $buku->stok += 1;
                $buku->save();
            }

            if (request()->ajax() || request()->wantsJson()) {
                return response()->json(['success' => 'Barang berhasil dikembalikan dan stok diperbarui!']);
            }

            return redirect()->back()->with('success', 'Barang berhasil dikembalikan!');
        }

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['error' => 'Detail pinjaman tidak ditemukan.'], 404);
        }

        return redirect()->back()->with('error', 'Detail pinjaman tidak ditemukan.');
    }

    /**
     * Tampilan Riwayat Pengembalian untuk Admin
     */
    public function pengembalian_index(Request $request)
    {
        $data_pinjam = Pinjam::with([
            'pinjam_detail' => function ($query) {
                $query->where('status', 'Kembali');
            },
            'pinjam_detail.buku',
            'pinjam_detail.petugas_kembali',
            'petugas_pinjam',
            'anggota'
        ])
        ->whereHas('pinjam_detail', function ($query) {
            $query->where('status', 'Kembali');
        })
        ->orderBy('no_pinjam', 'DESC')
        ->get();

        return view('admin.pinjam.pengembalian_index', compact('data_pinjam'));
    }

    /**
     * Export PDF Data Peminjaman untuk Admin
     */
    public function exportPdfPinjam(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $query = Pinjam::with([
            'pinjam_detail.buku',
            'pinjam_detail.petugas_kembali',
            'petugas_pinjam',
            'anggota'
        ])
        ->whereHas('pinjam_detail', function ($query) {
            $query->where('status', 'Pinjam');
        });

        if (!empty($startDate) && !empty($endDate)) {
            $end = Carbon::parse($endDate)->endOfDay()->toDateTimeString();
            $query->whereBetween('tgl_pinjam', [$startDate, $end]);
        }

        $data_pinjam = $query->orderBy('no_pinjam', 'DESC')->get();

        $pdf = Pdf::loadView('admin.pinjam.pinjam_pdf', compact('data_pinjam', 'startDate', 'endDate'));
        return $pdf->download('Laporan_Peminjaman_WargaPinjam.pdf');
    }

    /**
     * Export Excel Data Peminjaman untuk Admin
     */
    public function exportExcelPinjam(Request $request)
    {
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        return Excel::download(new PinjamExport($startDate, $endDate), 'Laporan_Peminjaman_WargaPinjam.xlsx');
    }
}
