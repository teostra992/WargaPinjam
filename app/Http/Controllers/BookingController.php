<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\BookingDetail;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class BookingController extends Controller
{
    public function index()
    {
        $booking = Booking::with(['anggota', 'booking_detail.buku'])->orderBy('id', 'desc')->get();
        return view('admin.booking.index', compact('booking'));
    }

    public function show(string $id)
    {
        $data_booking = Booking::with(['booking_detail.buku.kategori', 'anggota'])
            ->where('id', $id)
            ->get();

        if ($data_booking->isEmpty()) {
            return redirect()->route('admin.transaksi.booking.index')->with('error', 'Data booking tidak ditemukan.');
        }

        return view('admin.booking.show', compact('data_booking'));
    }

    public function destroy(string $id)
    {
        $booking = Booking::with('booking_detail')->findOrFail($id);

        DB::transaction(function () use ($booking) {
            foreach ($booking->booking_detail as $detail) {
                // Kembalikan stok buku/barang
                Buku::where('id', $detail->id_buku)->update([
                    'stok' => DB::raw('stok + 1'),
                    'dibooking' => DB::raw('CASE WHEN dibooking > 0 THEN dibooking - 1 ELSE 0 END'),
                ]);
            }

            BookingDetail::where('id_booking', $booking->id_booking)->delete();
            $booking->delete();
        });

        return redirect()->route('admin.transaksi.booking.index')->with('success', 'Transaksi booking berhasil dibatalkan dan stok barang telah dikembalikan.');
    }
}
