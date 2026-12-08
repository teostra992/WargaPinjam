@extends('member.layout.main')
@section('title', 'Riwayat Peminjaman Warga')
@section('content')
<div class="container">
    <div class="card border-0 shadow-sm" style="border-radius: 18px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-clock-rotate-left text-primary mr-2"></i> Arsip Riwayat Peminjaman Anda</h5>
                <small class="text-muted">Daftar semua fasilitas warga yang pernah Anda pinjam sebelumnya.</small>
            </div>
            <span class="badge badge-success px-3 py-2 font-weight-bold">
                {{ Auth::user()->totalRiwayatPinjam() }} Transaksi Tercatat
            </span>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="riwayat-pinjam" class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>No. Pinjam</th>
                            <th>Barang Fasilitas</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Tgl Dikembalikan</th>
                            <th class="text-center">Status</th>
                            <th>Denda Keterlambatan</th>
                            <th>Petugas Penerima</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($riwayat_pinjam as $pinjam)
                            @foreach ($pinjam->pinjam_detail as $detail)
                            <tr>
                                <td>{{ $loop->parent->iteration }}</td>
                                <td class="font-weight-bold text-primary">{{ $pinjam->no_pinjam }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/' . ($detail->buku->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                                             class="rounded mr-2 border" style="width: 45px; height: 45px; object-fit: cover;" alt="Cover">
                                        <div>
                                            <strong class="text-dark d-block">{{ $detail->buku->judul_buku ?? 'Barang' }}</strong>
                                            <small class="text-muted"><i class="fas fa-barcode mr-1"></i> {{ $detail->buku->isbn ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d-m-Y') }}</td>
                                <td>{{ $detail->tgl_kembali ? \Carbon\Carbon::parse($detail->tgl_kembali)->format('d-m-Y') : '-' }}</td>
                                <td>
                                    @if ($detail->tgl_pengembalian)
                                        <span class="font-weight-bold text-success">
                                            {{ \Carbon\Carbon::parse($detail->tgl_pengembalian)->format('d-m-Y H:i') }}
                                        </span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($detail->status == 'Pinjam')
                                        <span class="badge badge-info px-2 py-1">Sedang Dipinjam</span>
                                    @else
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-check-circle mr-1"></i> Selesai Kembali</span>
                                    @endif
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
                                        <span class="text-danger font-weight-bold d-block">Telat {{ $terlambat }} Hari</span>
                                        <span class="badge badge-danger">Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
                                    @else
                                        <span class="text-success"><i class="fas fa-check mr-1"></i> Tidak Ada Denda</span>
                                    @endif
                                </td>
                                <td>{{ $detail->petugas_kembali->nama ?? ($pinjam->petugas_pinjam->nama ?? 'Pengurus RW') }}</td>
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

@push('scripts')
<script>
$(document).ready(function() {
    $("#riwayat-pinjam").DataTable({
        responsive: true,
        autoWidth: false,
    });
});
</script>
@endpush
