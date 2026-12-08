@extends('admin.layout.main')
@section('title', 'Master Kategori Barang')
@section('content')
<div class="container-fluid px-4">
    <!-- Header Action -->
    <div class="row mb-3">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h5 class="font-weight-bold text-dark mb-0">Kelola Kategori Fasilitas & Inventaris</h5>
                <small class="text-muted">Klik tombol tambah atau klik pada kartu kategori untuk mengubah/menghapus.</small>
            </div>
            <button type="button" class="btn btn-primary font-weight-bold shadow-sm" data-toggle="modal" data-target="#categoryModal" onclick="resetCategoryModal()">
                <i class="fas fa-plus mr-1"></i> Tambah Kategori
            </button>
        </div>
    </div>

    <!-- Category Grid Cards -->
    <div class="row">
        @php
            $gradients = [
                'linear-gradient(135deg, #1e40af 0%, #3b82f6 100%)',
                'linear-gradient(135deg, #065f46 0%, #10b981 100%)',
                'linear-gradient(135deg, #991b1b 0%, #ef4444 100%)',
                'linear-gradient(135deg, #854d0e 0%, #f59e0b 100%)',
                'linear-gradient(135deg, #581c87 0%, #a855f7 100%)',
                'linear-gradient(135deg, #0e7490 0%, #06b6d4 100%)',
            ];
            $icons = ['fa-boxes-stacked', 'fa-tools', 'fa-volume-high', 'fa-pump-soap', 'fa-baseball-bat-ball', 'fa-kit-medical'];
        @endphp

        @forelse ($kategori as $index => $item)
            @php
                $bg = $gradients[$index % count($gradients)];
                $icon = $icons[$index % count($icons)];
            @endphp
            <div class="col-xl-3 col-lg-4 col-md-6 col-12 mb-3">
                <div class="card border-0 shadow-sm category-card h-100" style="cursor: pointer; border-radius: 14px;"
                     data-toggle="modal" data-target="#categoryModal"
                     data-kategori="{{ $item->nama_kategori }}" data-id="{{ $item->id }}"
                     title="Klik untuk Edit / Hapus">
                    <div class="card-body p-3 d-flex align-items-center">
                        <div class="d-flex align-items-center justify-content-center text-white rounded-circle mr-3 shadow-sm"
                             style="width: 50px; height: 50px; background: {{ $bg }}; font-size: 1.25rem;">
                            <i class="fas {{ $icon }}"></i>
                        </div>
                        <div class="flex-grow-1">
                            <h6 class="font-weight-bold text-dark mb-1 text-truncate" style="max-width: 170px;">{{ $item->nama_kategori }}</h6>
                            <span class="badge badge-light border text-muted">
                                <i class="fas fa-box-open mr-1 text-primary"></i> {{ $item->buku_count }} Barang
                            </span>
                        </div>
                        <div class="text-muted ml-2">
                            <i class="fas fa-chevron-right text-xs"></i>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center text-muted">
                <i class="fas fa-tags fa-3x mb-3 d-block text-secondary"></i>
                <h5>Belum ada kategori fasilitas</h5>
                <p>Silakan klik tombol "Tambah Kategori" untuk membuat kategori baru.</p>
            </div>
        @endforelse
    </div>
</div>

<!-- Modal Tambah / Ubah Kategori -->
<div class="modal fade" id="categoryModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="categoryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title font-weight-bold text-dark" id="categoryModalLabel">Tambah Kategori Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.master.kategori.store') }}" method="POST" id="kategoriForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group mb-0">
                        <label for="nama_kategori" class="font-weight-bold">Nama Kategori Barang</label>
                        <input type="text" class="form-control form-control-lg" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Perkakas Pertukangan" required>
                        <small class="text-muted mt-1 d-block">Gunakan nama yang jelas untuk memudahkan pengelompokan barang warga.</small>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Tutup</button>
                    <div id="actionContainer" class="d-flex align-items-center">
                        <button type="submit" class="btn btn-primary font-weight-bold simpan-ubah">Simpan Kategori</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function resetCategoryModal() {
    $('#categoryModalLabel').text('Tambah Kategori Baru');
    $('.simpan-ubah').text('Simpan Kategori');
    $('#nama_kategori').val('');
    $('#kategoriForm').attr('action', '{{ route('admin.master.kategori.store') }}');
    $('#kategoriForm').find('input[name="_method"]').remove();
    $('#kategoriForm').find('input[name="id"]').remove();
    $('#hapusKategoriForm').remove();
}

$('.category-card').click(function() {
    var nama_kategori = $(this).attr('data-kategori');
    var id_kategori = $(this).attr('data-id');
    var form = $('#kategoriForm');

    $('#categoryModalLabel').text('Ubah Kategori Barang');
    $('.simpan-ubah').text('Simpan Perubahan');
    $('#nama_kategori').val(nama_kategori);
    form.attr('action', '{{ url('admin/master/kategori') }}/' + id_kategori);

    if (form.find('input[name="_method"]').length === 0) {
        form.append('<input type="hidden" name="_method" value="PUT">');
        form.append('<input type="hidden" name="id" value="' + id_kategori + '">');
        
        $(`
            <form action="{{ url('admin/master/kategori') }}/` + id_kategori + `" method="POST" id="hapusKategoriForm" class="d-inline mr-2">
                @csrf
                <input type="hidden" name="_method" value="DELETE">
                <button type="button" class="btn btn-danger font-weight-bold hapus-data"><i class="fas fa-trash-alt mr-1"></i> Hapus</button>
            </form>
        `).insertBefore(".simpan-ubah");
    } else {
        form.find('input[name="_method"]').val('PUT');
        form.find('input[name="id"]').val(id_kategori);
        $('#hapusKategoriForm').attr('action', '{{ url('admin/master/kategori') }}/' + id_kategori);
    }
});

$(document).on('click', '.hapus-data', function() {
    if (confirm('Yakin ingin menghapus kategori ini? Seluruh barang dalam kategori ini mungkin terpengaruh.')) {
        $(this).closest("form").submit();
    }
});
</script>
@endpush
