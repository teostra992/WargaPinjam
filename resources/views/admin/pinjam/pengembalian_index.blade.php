@extends('admin.layout.main')
@section('title', 'Riwayat Pengembalian Barang')
@section('content')
<div class="container-fluid px-4">
    <div class="row mb-3 align-items-center">
        <div class="col-sm-8">
            <h5 class="font-weight-bold text-dark mb-0">Arsip Transaksi Barang Yang Telah Dikembalikan</h5>
            <small class="text-muted">Daftar riwayat inventaris yang sudah kembali beserta kalkulasi denda keterlambatan.</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example1" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>No. Pinjam</th>
                            <th>Peminjam (Warga)</th>
                            <th>Barang</th>
                            <th>Tgl Pinjam</th>
                            <th>Tgl Kembali</th>
                            <th>Tgl Dikembalikan</th>
                            <th class="text-center">Status</th>
                            <th>Keterlambatan & Denda</th>
                            <th>Petugas Penerima</th>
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
                                             class="rounded mr-2 border" style="width: 42px; height: 42px; object-fit: cover;">
                                        <span class="font-weight-bold text-dark">{{ $detail->buku->judul_buku ?? 'Barang' }}</span>
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d-m-Y') }}</td>
                                <td>{{ $detail->tgl_kembali ? \Carbon\Carbon::parse($detail->tgl_kembali)->format('d-m-Y') : '-' }}</td>
                                <td>
                                    <span class="font-weight-bold text-success">
                                        {{ $detail->tgl_pengembalian ? \Carbon\Carbon::parse($detail->tgl_pengembalian)->format('d-m-Y H:i') : '-' }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Kembali</span>
                                </td>
                                <td>
                                    @php
                                        $tglKembali = \Carbon\Carbon::parse($detail->tgl_kembali);
                                        $terlambat = 0;
                                        if (!is_null($detail->tgl_pengembalian)) {
                                            $tglPengembalian = \Carbon\Carbon::parse($detail->tgl_pengembalian);
                                            if ($tglPengembalian->gt($tglKembali)) {
                                                $terlambat = ceil($tglKembali->diffInDays($tglPengembalian, false));
                                            }
                                        }
                                        $totalDenda = $terlambat * $detail->denda;
                                    @endphp
                                    @if ($terlambat > 0)
                                        <span class="text-danger font-weight-bold d-block"><i class="fas fa-exclamation-triangle mr-1"></i> Telat {{ $terlambat }} Hari</span>
                                        <span class="badge badge-danger font-weight-bold">Denda: Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-success font-weight-semibold"><i class="fas fa-clock-check mr-1"></i> Tepat Waktu</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-muted"><small>Penerima:</small></div>
                                    <span class="font-weight-bold text-dark">{{ $detail->petugas_kembali->nama ?? 'Pengurus RW' }}</span>
                                </td>
                            </tr>
                            @endforeach
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4 text-muted">
                                    Belum ada data barang yang telah dikembalikan.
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
    $("#example1").DataTable({
        responsive: true,
        autoWidth: false,
    });
});
</script>
@endpush
