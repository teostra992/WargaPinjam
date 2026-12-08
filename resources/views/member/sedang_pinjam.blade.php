@extends('member.layout.main')
@section('title', 'Fasilitas Yang Sedang Dipinjam')
@section('content')
<div class="container">
    <div class="card border-0 shadow-sm" style="border-radius: 18px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap">
            <div>
                <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-hand-holding-box text-primary mr-2"></i> Daftar Barang Yang Sedang Anda Pinjam</h5>
                <small class="text-muted">Perhatikan batas tanggal pengembalian agar tidak terkena denda keterlambatan.</small>
            </div>
            <span class="badge badge-primary px-3 py-2 font-weight-bold">
                {{ Auth::user()->totalSedangPinjam() }} Barang Aktif
            </span>
        </div>

        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="sedang-pinjam" class="table table-hover align-middle">
                    <thead class="bg-light">
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>No. Pinjam</th>
                            <th>Barang Fasilitas</th>
                            <th>Tgl Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Durasi</th>
                            <th class="text-center">Status</th>
                            <th>Tarif Denda / Hari</th>
                            <th>Kondisi Pengembalian</th>
                            <th>Petugas Penyerah</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($sedang_pinjam as $pinjam)
                            @foreach ($pinjam->pinjam_detail as $detail)
                            <tr>
                                <td>{{ $loop->parent->iteration }}</td>
                                <td class="font-weight-bold text-primary">{{ $pinjam->no_pinjam }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ asset('storage/' . ($detail->buku->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                                             class="rounded mr-2 border" style="width: 50px; height: 50px; object-fit: cover;" alt="Cover">
                                        <div>
                                            <strong class="text-dark d-block">{{ $detail->buku->judul_buku ?? 'Barang' }}</strong>
                                            <small class="text-muted"><i class="fas fa-barcode mr-1"></i> {{ $detail->buku->isbn ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($pinjam->tgl_pinjam)->format('d-m-Y') }}</td>
                                <td>
                                    @php
                                        $tglKembali = \Carbon\Carbon::parse($detail->tgl_kembali);
                                        $now = \Carbon\Carbon::now();
                                        $terlambat = 0;
                                        if ($now->gt($tglKembali)) {
                                            $terlambat = ceil($tglKembali->diffInDays($now, false));
                                        }
                                        $totalDenda = $terlambat * $detail->denda;
                                    @endphp
                                    <span class="{{ $terlambat > 0 ? 'text-danger font-weight-bold' : 'text-dark font-weight-semibold' }}">
                                        {{ $tglKembali->format('d-m-Y') }}
                                    </span>
                                </td>
                                <td>{{ $detail->lama_pinjam }} Hari</td>
                                <td class="text-center">
                                    <span class="badge badge-primary px-3 py-1 font-weight-bold">{{ $detail->status }}</span>
                                </td>
                                <td>Rp {{ number_format($detail->denda, 0, ',', '.') }}</td>
                                <td>
                                    @if ($terlambat > 0)
                                        <span class="text-danger font-weight-bold d-block"><i class="fas fa-exclamation-triangle mr-1"></i> Terlambat {{ $terlambat }} Hari</span>
                                        <span class="badge badge-danger">Denda Akumulasi: Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
                                    @else
                                        <span class="badge badge-success px-2 py-1"><i class="fas fa-clock mr-1"></i> Masa Peminjaman Aman</span>
                                    @endif
                                </td>
                                <td>{{ $pinjam->petugas_pinjam->nama ?? 'Pengurus RT/RW' }}</td>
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
    $("#sedang-pinjam").DataTable({
        responsive: true,
        autoWidth: false,
    });
});
</script>
@endpush
