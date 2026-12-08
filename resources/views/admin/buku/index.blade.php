@extends('admin.layout.main')
@section('title', 'Master Inventaris Barang')
@section('content')
<div class="container-fluid px-4">
    <!-- Header Controls -->
    <div class="row mb-3 align-items-center">
        <div class="col-sm-6">
            <h5 class="font-weight-bold text-dark mb-0">Daftar Fasilitas & Inventaris Warga</h5>
            <small class="text-muted">Kelola barang, pantau status ketersediaan, stok pinjam, dan booking.</small>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
            <a href="{{ route('admin.master.buku.create') }}" class="btn btn-primary font-weight-bold shadow-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Barang Baru
            </a>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="card border-0 shadow-sm mb-3" style="border-radius: 14px;">
        <div class="card-body py-3">
            <form method="GET" action="{{ route('admin.master.buku.index') }}" class="row align-items-center">
                <div class="col-md-4 mb-2 mb-md-0">
                    <select name="kategori" class="form-control select2">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($kategori as $kat)
                            <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5 mb-2 mb-md-0">
                    <div class="input-group">
                        <input type="text" name="keyword" class="form-control" placeholder="Cari nama barang atau kode inventaris..." value="{{ request('keyword') }}">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-outline-secondary"><i class="fas fa-search"></i></button>
                        </div>
                    </div>
                </div>
                <div class="col-md-3 d-flex">
                    <button type="submit" class="btn btn-primary btn-block font-weight-bold mr-2">Filter</button>
                    @if (request()->hasAny(['kategori', 'keyword']))
                        <a href="{{ route('admin.master.buku.index') }}" class="btn btn-outline-secondary" title="Reset Filter"><i class="fas fa-undo"></i></a>
                    @endif
                </div>
            </form>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body">
            <div class="table-responsive">
                <table id="data-buku" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 40px;">#</th>
                            <th style="width: 70px;" class="text-center">Foto</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi Penyimpanan</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center">Booking</th>
                            <th class="text-center">Dipinjam</th>
                            <th class="text-center" style="width: 120px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($buku as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-center">
                                <img src="{{ asset('storage/' . ($item->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                                     alt="Foto Barang" class="rounded border shadow-sm" style="width: 55px; height: 55px; object-fit: cover;">
                            </td>
                            <td>
                                <div class="font-weight-bold text-dark">{{ $item->judul_buku }}</div>
                                <small class="text-muted"><i class="fas fa-barcode mr-1"></i> {{ $item->isbn ?? '-' }} &bull; Thn {{ $item->tahun_terbit }}</small>
                            </td>
                            <td>
                                <span class="badge badge-light border text-dark">{{ $item->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td class="text-muted"><i class="fas fa-location-dot mr-1 text-danger"></i> {{ $item->penerbit ?? '-' }}</td>
                            <td class="text-center">
                                <span class="badge {{ $item->stok > 0 ? 'badge-success' : 'badge-danger' }} font-weight-bold px-2 py-1">
                                    {{ $item->stok }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-warning font-weight-bold px-2 py-1">
                                    {{ $item->dibooking }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-primary font-weight-bold px-2 py-1">
                                    {{ $item->dipinjam }}
                                </span>
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.master.buku.show', $item->id) }}" class="btn btn-xs btn-outline-info" data-toggle="tooltip" title="Lihat Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('admin.master.buku.edit', $item->id) }}" class="btn btn-xs btn-outline-warning" data-toggle="tooltip" title="Edit Barang">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('admin.master.buku.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-xs btn-outline-danger hapus-data" data-toggle="tooltip" title="Hapus Barang">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-4 text-muted">
                                <i class="fas fa-box-open fa-2x mb-2 d-block"></i>
                                Tidak ada data barang ditemukan.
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
    $("#data-buku").DataTable({
        responsive: true,
        autoWidth: false,
        pageLength: 10,
    });
    $('[data-toggle="tooltip"]').tooltip();
});

$(document).on('click', '.hapus-data', function(e) {
    e.preventDefault();
    var form = $(this).closest("form");
    if (confirm('Yakin ingin menghapus barang fasilitas ini?')) {
        form.submit();
    }
});
</script>
@endpush
