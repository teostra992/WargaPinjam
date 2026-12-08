@extends('admin.layout.main')
@section('title', 'Proses Peminjaman Barang')
@section('content')
<div class="container-fluid px-4">
    <div class="card card-primary border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-handshake mr-2"></i> Konfirmasi Penyerahan Barang (Proses Pinjam)</h3>
        </div>

        <form action="{{ route('admin.transaksi.peminjaman.store') }}" method="POST" id="formProsesPinjam">
            @csrf
            <input type="hidden" name="id_booking" value="{{ $data_booking[0]->id_booking }}">

            <div class="card-body p-4">
                <!-- Alert Info -->
                <div class="alert alert-info border-0 shadow-sm mb-4" style="border-radius: 12px;">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-info-circle fa-2x mr-3 text-info"></i>
                        <div>
                            <h6 class="font-weight-bold mb-1">Verifikasi Bukti Booking Warga</h6>
                            <p class="mb-0 text-sm">Pastikan warga peminjam hadir langsung membawa bukti booking. Tentukan <b>Lama Pinjam (Hari)</b> dan <b>Tarif Denda Keterlambatan per Hari</b> untuk setiap barang sebelum mengklik <b>Proses Pinjam</b>.</p>
                        </div>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-3 bg-light rounded border text-center">
                            <span class="text-muted text-xs text-uppercase font-weight-bold d-block">ID Booking</span>
                            <span class="font-weight-bold text-primary" style="font-size: 1.1rem;">{{ $data_booking[0]->id_booking }}</span>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-3 bg-light rounded border text-center">
                            <span class="text-muted text-xs text-uppercase font-weight-bold d-block">Warga Peminjam</span>
                            <span class="font-weight-bold text-dark" style="font-size: 1rem;">{{ $data_booking[0]->anggota->nama ?? '-' }}</span>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-3 bg-light rounded border text-center">
                            <span class="text-muted text-xs text-uppercase font-weight-bold d-block">Waktu Booking</span>
                            <span class="font-weight-bold text-dark" style="font-size: 0.95rem;">{{ \Carbon\Carbon::parse($data_booking[0]->tgl_booking)->format('d-m-Y H:i') }}</span>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 mb-2">
                        <div class="p-3 bg-light rounded border text-center">
                            <span class="text-muted text-xs text-uppercase font-weight-bold d-block">Batas Pengambilan</span>
                            <span class="font-weight-bold text-danger" style="font-size: 0.95rem;">{{ \Carbon\Carbon::parse($data_booking[0]->batas_ambil)->format('d-m-Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Table Item Booking -->
                <h5 class="font-weight-bold text-dark mb-3"><i class="fas fa-boxes-stacked mr-2 text-primary"></i> Daftar Barang Yang Akan Diserahkan</h5>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="bg-light">
                            <tr>
                                <th style="width: 40px;">#</th>
                                <th style="width: 70px;" class="text-center">Foto</th>
                                <th>Nama Barang</th>
                                <th>Kategori</th>
                                <th>Merk & Posisi</th>
                                <th style="width: 170px;">Tarif Denda/Hari (Rp) <span class="text-danger">*</span></th>
                                <th style="width: 150px;">Lama Pinjam (Hari) <span class="text-danger">*</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($data_booking as $booking)
                                @foreach ($booking->booking_detail as $detail)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td class="text-center">
                                        <img src="{{ asset('storage/' . ($detail->buku->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                                             class="rounded border" style="width: 55px; height: 55px; object-fit: cover;" alt="{{ $detail->buku->judul_buku }}">
                                    </td>
                                    <td>
                                        <span class="font-weight-bold text-dark">{{ $detail->buku->judul_buku }}</span>
                                        <small class="text-muted d-block"><i class="fas fa-barcode mr-1"></i> {{ $detail->buku->isbn ?? '-' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge badge-light border">{{ $detail->buku->kategori->nama_kategori ?? '-' }}</span>
                                    </td>
                                    <td>
                                        <small class="text-dark font-weight-semibold d-block">{{ $detail->buku->pengarang ?: '-' }}</small>
                                        <small class="text-muted">{{ $detail->buku->penerbit ?: '-' }}</small>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text font-weight-bold">Rp</span>
                                            </div>
                                            <input type="number" class="form-control font-weight-bold" name="denda[]" value="5000" min="0" step="500" required>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="input-group input-group-sm">
                                            <input type="number" class="form-control font-weight-bold" name="lama[]" value="3" min="1" max="30" required>
                                            <div class="input-group-append">
                                                <span class="input-group-text">Hari</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer bg-light p-3 d-flex justify-content-between align-items-center">
                <a href="{{ route('admin.transaksi.booking.index') }}" class="btn btn-secondary font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Booking
                </a>
                <button type="submit" class="btn btn-success font-weight-bold px-4 shadow-sm" onclick="return confirm('Konfirmasi bahwa barang sudah diserahkan ke warga dan proses peminjaman aktif?')">
                    <i class="fas fa-check-circle mr-1"></i> Proses Penyerahan Pinjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
