<?php

namespace App\Http\Controllers\Member;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function dataBooking(User $user)
    {
        if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
            return redirect()->route('member.index')->with('error', 'Akses ditolak.');
        }

        $data_booking = Booking::with(['booking_detail.buku.kategori', 'anggota'])
            ->where('id_user', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        if ($data_booking->isEmpty()) {
            return redirect()->route('member.index')->with('info', 'Anda belum memiliki transaksi booking aktif.');
        }

        return view('member.data_booking', compact('data_booking', 'user'));
    }

    public function bookingPdf(User $user)
    {
        if (auth()->id() !== $user->id && !auth()->user()->isAdmin()) {
            return redirect()->route('member.index')->with('error', 'Akses ditolak.');
        }

        $data_booking = Booking::with(['booking_detail.buku.kategori', 'anggota'])
            ->where('id_user', $user->id)
            ->orderBy('id', 'desc')
            ->get();

        if ($data_booking->isEmpty()) {
            return redirect()->route('member.index')->with('error', 'Tidak ada data booking untuk dicetak.');
        }

        $pdf = Pdf::loadView('member.booking_pdf', compact('data_booking', 'user'));
        return $pdf->stream('Bukti_Booking_' . ($data_booking[0]->id_booking ?? 'WargaPinjam') . '.pdf');
    }
}
