@extends('admin.layout.main')
@section('title', 'Detail Barang Fasilitas')
@section('content')
<div class="container-fluid px-4">
    <div class="card card-primary border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h3 class="card-title"><i class="fas fa-info-circle mr-2"></i> Detail Informasi Fasilitas / Inventaris</h3>
            <a href="{{ route('admin.master.buku.edit', $buku->id) }}" class="btn btn-sm btn-light font-weight-bold">
                <i class="fas fa-edit mr-1"></i> Edit Data
            </a>
        </div>

        <div class="card-body p-4">
            <div class="row">
                <!-- Info Section -->
                <div class="col-lg-8">
                    <div class="row mb-3">
                        <div class="col-sm-6 mb-3">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Nama Barang</label>
                            <h4 class="font-weight-bold text-dark">{{ $buku->judul_buku }}</h4>
                        </div>
                        <div class="col-sm-6 mb-3">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Kategori</label>
                            <div>
                                <span class="badge badge-primary px-3 py-2" style="font-size: 0.9rem;">
                                    <i class="fas fa-tag mr-1"></i> {{ $buku->kategori->nama_kategori ?? '-' }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row mb-3 border-top pt-3">
                        <div class="col-sm-12 mb-2">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Lokasi Penyimpanan</label>
                            <p class="font-weight-semibold text-dark">{{ $buku->penerbit ?: '-' }}</p>
                        </div>
                    </div>

                    <div class="row mb-3 border-top pt-3">
                        <div class="col-sm-4 mb-2">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Kode Inventaris</label>
                            <p class="text-monospace font-weight-bold text-dark">{{ $buku->isbn ?: '-' }}</p>
                        </div>
                        <div class="col-sm-4 mb-2">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Tahun Pengadaan</label>
                            <p class="font-weight-bold text-dark">{{ $buku->tahun_terbit }}</p>
                        </div>
                        <div class="col-sm-4 mb-2">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Stok Tersedia</label>
                            <div>
                                <span class="badge {{ $buku->stok > 0 ? 'badge-success' : 'badge-danger' }} px-3 py-1 font-weight-bold">
                                    {{ $buku->stok }} Unit
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="row border-top pt-3">
                        <div class="col-sm-6 mb-2">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Sedang Dibooking Warga</label>
                            <p class="text-warning font-weight-bold">{{ $buku->dibooking }} Unit</p>
                        </div>
                        <div class="col-sm-6 mb-2">
                            <label class="text-muted text-uppercase text-xs font-weight-bold">Sedang Dipinjam</label>
                            <p class="text-primary font-weight-bold">{{ $buku->dipinjam }} Unit</p>
                        </div>
                    </div>
                </div>

                <!-- Image Section -->
                <div class="col-lg-4 text-center">
                    <label class="text-muted text-uppercase text-xs font-weight-bold d-block text-left">Foto Inventaris</label>
                    <div class="p-2 border rounded bg-light shadow-sm">
                        <img src="{{ asset('storage/' . ($buku->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                             class="img-fluid rounded" alt="{{ $buku->judul_buku }}"
                             style="max-height: 280px; width: 100%; object-fit: cover;">
                    </div>
                </div>
            </div>
        </div>

        <div class="card-footer bg-light p-3">
            <a href="{{ route('admin.master.buku.index') }}" class="btn btn-secondary font-weight-bold">
                <i class="fas fa-arrow-left mr-1"></i> Kembali ke Daftar Barang
            </a>
        </div>
    </div>
</div>
@endsection
