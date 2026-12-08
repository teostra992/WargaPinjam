@extends('member.layout.main')
@section('title', 'Data Booking Aktif')
@section('content')
<div class="container">
    <!-- Notice Banner -->
    <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 16px;">
        <div class="d-flex align-items-center">
            <i class="fas fa-calendar-check fa-2x mr-3 text-info"></i>
            <div>
                <h5 class="font-weight-bold mb-1">Batas Pengambilan Barang: 1x24 Jam dari Waktu Booking!</h5>
                <p class="mb-0 text-sm">Harap bawa Bukti Booking ini (cetak atau tunjukkan layar HP) kepada petugas Posko RW untuk serah terima barang fasilitas.</p>
            </div>
        </div>
    </div>

    <!-- Booking Summary Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 18px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap">
            <h5 class="font-weight-bold text-dark mb-0">
                <i class="fas fa-ticket text-primary mr-2"></i> Transaksi Booking Aktif Anda
            </h5>
            <a href="{{ route('member.bookingPdf', $data_booking[0]->id_user) }}" class="btn btn-outline-danger font-weight-bold shadow-sm" target="_blank">
                <i class="fas fa-file-pdf mr-1"></i> Cetak Bukti Booking (PDF)
            </a>
        </div>

        <div class="card-body p-4">
            <div class="row text-center mb-4">
                <div class="col-md-4 col-12 mb-2">
                    <div class="p-3 bg-light rounded border">
                        <small class="text-muted text-uppercase font-weight-bold d-block">ID Booking</small>
                        <span class="font-weight-bold text-primary" style="font-size: 1.2rem;">{{ $data_booking[0]->id_booking }}</span>
                    </div>
                </div>
                <div class="col-md-4 col-6 mb-2">
                    <div class="p-3 bg-light rounded border">
                        <small class="text-muted text-uppercase font-weight-bold d-block">Waktu Booking</small>
                        <span class="font-weight-bold text-dark">{{ \Carbon\Carbon::parse($data_booking[0]->tgl_booking)->format('d M Y, H:i') }}</span>
                    </div>
                </div>
                <div class="col-md-4 col-6 mb-2">
                    <div class="p-3 bg-light rounded border">
                        <small class="text-muted text-uppercase font-weight-bold d-block">Batas Akhir Ambil</small>
                        <span class="font-weight-bold text-danger">{{ \Carbon\Carbon::parse($data_booking[0]->batas_ambil)->format('d M Y, H:i') }}</span>
                    </div>
                </div>
            </div>

            <h6 class="font-weight-bold text-dark mb-3">Rincian Barang Yang Dibooking:</h6>
            <div class="table-responsive">
                <table class="table table-hover align-middle border">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th style="width: 70px;" class="text-center">Foto</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi Pengambilan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_booking as $booking)
                            @foreach ($booking->booking_detail as $detail)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="text-center">
                                    <img src="{{ asset('storage/' . ($detail->buku->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                                         class="rounded border" style="width: 50px; height: 50px; object-fit: cover;" alt="Cover">
                                </td>
                                <td>
                                    <strong class="text-dark d-block">{{ $detail->buku->judul_buku }}</strong>
                                    <small class="text-muted"><i class="fas fa-barcode mr-1"></i> {{ $detail->buku->isbn ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge badge-light border">{{ $detail->buku->kategori->nama_kategori ?? '-' }}</span>
                                </td>
                                <td><i class="fas fa-location-dot text-danger mr-1"></i> {{ $detail->buku->penerbit ?: 'Balai RW 02' }}</td>
                            </tr>
                            @endforeach
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
