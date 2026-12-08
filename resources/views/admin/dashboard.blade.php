@extends('admin.layout.main')
@section('title', 'Dashboard Administrator')
@section('content')
<div class="container-fluid px-4">
    <!-- Welcome Banner -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm text-white" style="background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%); border-radius: 16px;">
                <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                    <div>
                        <span class="badge badge-light text-primary font-weight-bold mb-2 px-3 py-1 text-uppercase" style="letter-spacing: 0.05em; font-size: 0.75rem;">Portal Pengurus Lingkungan</span>
                        <h2 class="font-weight-bold mb-1">Selamat datang, {{ Auth::user()->nama }}! 👋</h2>
                        <p class="mb-0 text-white-50" style="font-size: 0.95rem;">Kelola inventaris fasilitas warga, konfirmasi booking pengambilan, dan pantau pengembalian secara real-time.</p>
                    </div>
                    <div class="mt-3 mt-md-0 d-flex flex-wrap gap-2">
                        <a href="{{ route('admin.master.buku.create') }}" class="btn btn-light font-weight-bold text-primary shadow-sm mr-2 mb-2">
                            <i class="fas fa-plus-circle mr-1"></i> Tambah Barang
                        </a>
                        <a href="{{ route('admin.transaksi.booking.index') }}" class="btn btn-outline-light font-weight-bold shadow-sm mb-2">
                            <i class="fas fa-receipt mr-1"></i> Cek Booking
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row">
        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center bg-primary text-white rounded-circle mr-3" style="width: 54px; height: 54px; font-size: 1.4rem;">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase font-weight-bold text-xs">Total Inventaris</div>
                        <h3 class="font-weight-bold mb-0 text-dark">{{ $totalBarang }} <span style="font-size: 0.9rem; font-weight: normal;" class="text-muted">Item</span></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center bg-info text-white rounded-circle mr-3" style="width: 54px; height: 54px; font-size: 1.4rem;">
                        <i class="fas fa-tags"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase font-weight-bold text-xs">Kategori Fasilitas</div>
                        <h3 class="font-weight-bold mb-0 text-dark">{{ $totalKategori }} <span style="font-size: 0.9rem; font-weight: normal;" class="text-muted">Kategori</span></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center bg-warning text-white rounded-circle mr-3" style="width: 54px; height: 54px; font-size: 1.4rem;">
                        <i class="fas fa-clock"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase font-weight-bold text-xs">Booking Menunggu</div>
                        <h3 class="font-weight-bold mb-0 text-dark">{{ $totalBooking }} <span style="font-size: 0.9rem; font-weight: normal;" class="text-muted">Transaksi</span></h3>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 col-12 mb-3">
            <div class="card border-0 shadow-sm h-100" style="border-radius: 14px;">
                <div class="card-body d-flex align-items-center">
                    <div class="d-flex align-items-center justify-content-center bg-success text-white rounded-circle mr-3" style="width: 54px; height: 54px; font-size: 1.4rem;">
                        <i class="fas fa-hand-holding-hand"></i>
                    </div>
                    <div>
                        <div class="text-muted text-uppercase font-weight-bold text-xs">Sedang Dipinjam</div>
                        <h3 class="font-weight-bold mb-0 text-dark">{{ $totalDipinjam }} <span style="font-size: 0.9rem; font-weight: normal;" class="text-muted">Unit</span></h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Two Column Sections: Recent Loans & Popular Items -->
    <div class="row">
        <!-- Recent Loans -->
        <div class="col-lg-8 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3 d-flex justify-content-between align-items-center">
                    <h5 class="font-weight-bold mb-0 text-dark"><i class="fas fa-clock-rotate-left mr-2 text-primary"></i> Transaksi Peminjaman Terbaru</h5>
                    <a href="{{ route('admin.transaksi.peminjaman.index') }}" class="btn btn-sm btn-outline-primary font-weight-bold">
                        Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th>No. Pinjam</th>
                                    <th>Warga Peminjam</th>
                                    <th>Barang</th>
                                    <th>Tgl Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentPinjam as $rp)
                                    @foreach ($rp->pinjam_detail as $dtl)
                                        <tr>
                                            <td class="font-weight-bold text-primary">{{ $rp->no_pinjam }}</td>
                                            <td>
                                                <div class="font-weight-bold">{{ $rp->anggota->nama ?? '-' }}</div>
                                                <small class="text-muted">{{ $rp->anggota->email ?? '' }}</small>
                                            </td>
                                            <td>
                                                <span class="font-weight-semibold">{{ $dtl->buku->judul_buku ?? 'Item' }}</span>
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($rp->tgl_pinjam)->format('d M Y') }}</td>
                                            <td>
                                                <span class="badge {{ $dtl->status == 'Pinjam' ? 'badge-primary' : 'badge-success' }}">
                                                    {{ $dtl->status }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                                            Belum ada transaksi peminjaman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Popular / Featured Items -->
        <div class="col-lg-4 mb-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-header bg-white border-bottom py-3">
                    <h5 class="font-weight-bold mb-0 text-dark"><i class="fas fa-fire mr-2 text-danger"></i> Fasilitas Paling Sering Dipinjam</h5>
                </div>
                <div class="card-body p-3">
                    @forelse ($barangPopuler as $bp)
                        <div class="d-flex align-items-center p-2 mb-2 rounded bg-light border">
                            <img src="{{ asset('storage/' . $bp->image) }}" class="rounded mr-3" style="width: 50px; height: 50px; object-fit: cover;" alt="{{ $bp->judul_buku }}">
                            <div class="flex-grow-1">
                                <h6 class="font-weight-bold mb-0 text-dark text-truncate" style="max-width: 170px;">{{ $bp->judul_buku }}</h6>
                                <small class="text-muted d-block">{{ $bp->kategori->nama_kategori ?? 'Fasilitas Warga' }}</small>
                                <span class="badge badge-success px-2 py-0 text-xs">Stok: {{ $bp->stok }}</span>
                            </div>
                            <div class="text-right">
                                <span class="badge badge-primary font-weight-bold">{{ $bp->dipinjam }}x Dipinjam</span>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-muted">Belum ada data barang.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
