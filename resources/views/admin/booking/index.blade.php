@extends('admin.layout.main')
@section('title', 'Daftar Booking Pengambilan')
@section('content')
<div class="container-fluid px-4">
    <!-- Header Summary -->
    <div class="row mb-3 align-items-center">
        <div class="col-sm-8">
            <h5 class="font-weight-bold text-dark mb-0">Booking Fasilitas Menunggu Diambil</h5>
            <small class="text-muted">Konfirmasi warga yang datang membawa kode/bukti booking untuk penyerahan barang.</small>
        </div>
    </div>

    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example1" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th>ID Booking</th>
                            <th>Warga Peminjam</th>
                            <th>Tanggal Booking</th>
                            <th>Batas Akhir Ambil (1x24 Jam)</th>
                            <th class="text-center">Jumlah Item</th>
                            <th class="text-center" style="width: 130px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($booking as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>
                                <span class="badge badge-primary px-3 py-2 font-weight-bold" style="font-size: 0.9rem;">
                                    <i class="fas fa-ticket mr-1"></i> {{ $item->id_booking }}
                                </span>
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $item->anggota->nama ?? '-' }}</div>
                                <small class="text-muted">{{ $item->anggota->email ?? '' }}</small>
                            </td>
                            <td>{{ \Carbon\Carbon::parse($item->tgl_booking)->format('d-m-Y H:i') }}</td>
                            <td>
                                @php
                                    $isExpired = \Carbon\Carbon::now()->gt(\Carbon\Carbon::parse($item->batas_ambil));
                                @endphp
                                <span class="{{ $isExpired ? 'text-danger font-weight-bold' : 'text-dark font-weight-semibold' }}">
                                    {{ \Carbon\Carbon::parse($item->batas_ambil)->format('d-m-Y H:i') }}
                                    @if ($isExpired)
                                        <small class="badge badge-danger ml-1">Lewat Waktu</small>
                                    @endif
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info">{{ $item->booking_detail->count() }} Barang</span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.transaksi.booking.show', $item->id) }}" class="btn btn-sm btn-primary font-weight-bold" data-toggle="tooltip" title="Proses Penyerahan Pinjaman">
                                    <i class="fas fa-hand-holding mr-1"></i> Proses
                                </a>
                                <form action="{{ route('admin.transaksi.booking.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-sm btn-outline-danger hapus-data" data-toggle="tooltip" title="Batalkan Booking">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4 text-muted">
                                <i class="fas fa-check-double fa-2x mb-2 d-block text-success"></i>
                                Tidak ada booking menunggu saat ini.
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
    $('[data-toggle="tooltip"]').tooltip();
});

$(document).on('click', '.hapus-data', function(e) {
    e.preventDefault();
    var form = $(this).closest("form");
    if (confirm('Yakin ingin membatalkan booking ini? Stok barang akan dikembalikan ke status tersedia.')) {
        form.submit();
    }
});
</script>
@endpush
