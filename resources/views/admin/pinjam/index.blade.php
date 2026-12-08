@extends('admin.layout.main')
@section('title', 'Transaksi Peminjaman Aktif')
@section('content')
<div class="container-fluid px-4">
    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius: 14px;">
        <div class="card-header bg-white border-bottom py-3">
            <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-filter text-primary mr-2"></i> Filter Rentang Tanggal & Ekspor</h5>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.transaksi.peminjaman.index') }}" id="filterForm">
                <div class="row align-items-center">
                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="font-weight-bold text-xs text-uppercase text-muted">Tanggal Mulai</label>
                        <input type="date" id="start_date" name="start_date" class="form-control" value="{{ request('start_date', $startDate) }}">
                    </div>
                    <div class="col-lg-3 col-md-6 mb-2">
                        <label class="font-weight-bold text-xs text-uppercase text-muted">Tanggal Akhir</label>
                        <input type="date" id="end_date" name="end_date" class="form-control" value="{{ request('end_date', $endDate) }}">
                    </div>
                    <div class="col-lg-6 col-12 d-flex align-items-end mb-2 pt-2 flex-wrap">
                        <button type="submit" id="filter" class="btn btn-primary font-weight-bold mr-2 mb-1">
                            <i class="fas fa-filter mr-1"></i> Filter Data
                        </button>
                        <button type="button" id="btn-export-pdf" class="btn btn-outline-danger font-weight-bold mr-2 mb-1">
                            <i class="fas fa-file-pdf mr-1"></i> Export PDF
                        </button>
                        <button type="button" id="btn-export-excel" class="btn btn-outline-success font-weight-bold mr-2 mb-1">
                            <i class="fas fa-file-excel mr-1"></i> Export Excel
                        </button>
                        @if (request()->hasAny(['start_date', 'end_date']))
                            <a href="{{ route('admin.transaksi.peminjaman.index') }}" class="btn btn-secondary font-weight-bold mb-1">Reset</a>
                        @endif
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Active Loans Table -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
            <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-hand-holding-box text-primary mr-2"></i> Daftar Barang Yang Sedang Dipinjam Warga</h5>
            <span class="badge badge-primary px-3 py-1 font-weight-bold">Status: Aktif Dipinjam</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="transaksi-table">
                    <thead>
                        <tr>
                            <th style="width: 40px;">No</th>
                            <th>No. Pinjam</th>
                            <th>Warga Peminjam</th>
                            <th>Barang Fasilitas</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th class="text-center">Status</th>
                            <th>Denda/Hari</th>
                            <th>Petugas</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($data_pinjam as $pinjam)
                            @foreach ($pinjam->pinjam_detail as $detail)
                            <tr>
                                <td>{{ $loop->parent->iteration }}</td>
                                <td class="font-weight-bold text-primary">{{ $pinjam->no_pinjam }}</td>
                                <td>
                                    <div class="font-weight-bold text-dark">{{ $pinjam->anggota->nama ?? '-' }}</div>
                                    <small class="text-muted">{{ $pinjam->anggota->alamat ?? '' }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/' . ($detail->buku->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                                             class="rounded mr-2 border" style="width: 45px; height: 45px; object-fit: cover;">
                                        <div>
                                            <span class="font-weight-bold text-dark d-block">{{ $detail->buku->judul_buku ?? 'Barang' }}</span>
                                            <small class="text-muted"><i class="fas fa-barcode mr-1"></i> {{ $detail->buku->isbn ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d-m-Y H:i') }}</td>
                                <td>
                                    @php
                                        $tglKembali = \Carbon\Carbon::parse($detail->tgl_kembali);
                                        $isTerlambat = \Carbon\Carbon::now()->gt($tglKembali);
                                    @endphp
                                    <span class="{{ $isTerlambat ? 'text-danger font-weight-bold' : 'text-dark font-weight-semibold' }}">
                                        {{ $tglKembali->format('d-m-Y') }}
                                        @if ($isTerlambat)
                                            <span class="badge badge-danger ml-1">Terlambat</span>
                                        @endif
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-primary">{{ $detail->status }}</span>
                                </td>
                                <td class="text-muted">Rp {{ number_format($detail->denda, 0, ',', '.') }}</td>
                                <td>{{ $pinjam->petugas_pinjam->nama ?? 'Admin' }}</td>
                                <td class="text-center">
                                    <form action="{{ route('admin.transaksi.pinjam.kembalikanBuku', ['no_pinjam' => $pinjam->no_pinjam, 'id_buku' => $detail->id_buku]) }}" method="POST">
                                        @csrf
                                        @method('PUT')
                                        <button type="submit" class="btn btn-sm btn-success font-weight-bold kembalikan-buku shadow-sm"
                                                onclick="return confirm('Konfirmasi bahwa barang ini sudah dikembalikan dalam kondisi baik?')">
                                            <i class="fas fa-check-circle mr-1"></i> Kembalikan
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    <i class="fas fa-box fa-2x mb-2 d-block text-secondary"></i>
                                    Tidak ada transaksi peminjaman aktif saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    if ($('#transaksi-table tbody tr td').length > 1) {
        $('#transaksi-table').DataTable({
            responsive: true,
            autoWidth: false,
        });
    }

    $('#btn-export-pdf').on('click', function() {
        var start = $('#start_date').val();
        var end = $('#end_date').val();
        var url = '{{ route('admin.transaksi.pinjam.exportPdfPinjam') }}?start_date=' + start + '&end_date=' + end;
        window.location.href = url;
    });

    $('#btn-export-excel').on('click', function() {
        var start = $('#start_date').val();
        var end = $('#end_date').val();
        var url = '{{ route('admin.transaksi.pinjam.exportExcelPinjam') }}?start_date=' + start + '&end_date=' + end;
        window.location.href = url;
    });
});
</script>
@endpush
