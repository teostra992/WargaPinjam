@extends('admin.layout.main')
@section('title', 'Tambah Barang Fasilitas')
@section('content')
<div class="container-fluid px-4">
    <div class="card card-primary border-0 shadow-sm" style="border-radius: 16px;">
        <div class="card-header">
            <h3 class="card-title"><i class="fas fa-plus-circle mr-2"></i> Tambah Barang Fasilitas Baru</h3>
        </div>

        <form action="{{ route('admin.master.buku.store') }}" method="POST" id="bukuForm" enctype="multipart/form-data">
            @csrf
            <!-- Default values for dipinjam & dibooking (0 untuk barang baru) -->
            <input type="hidden" name="dipinjam" value="0">
            <input type="hidden" name="dibooking" value="0">

            <div class="card-body p-4">
                <div class="row">
                    <!-- Kolom Kiri: Informasi Inti Barang -->
                    <div class="col-lg-7 pr-lg-4">
                        <div class="form-group mb-3">
                            <label for="judul_buku" class="font-weight-bold text-dark">
                                Nama Barang <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg @error('judul_buku') is-invalid @enderror"
                                   id="judul_buku" name="judul_buku"
                                   value="{{ old('judul_buku') }}" required autofocus>
                            @error('judul_buku')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-7 col-12">
                                <div class="form-group mb-3">
                                    <label for="id_kategori" class="font-weight-bold text-dark">
                                        Kategori Barang <span class="text-danger">*</span>
                                    </label>
                                    <select class="form-control select2 @error('id_kategori') is-invalid @enderror" name="id_kategori" id="id_kategori" required>
                                        <option value="">-- Pilih Kategori --</option>
                                        @foreach ($kategori as $item)
                                            <option value="{{ $item->id }}" {{ old('id_kategori') == $item->id ? 'selected' : '' }}>
                                                {{ $item->nama_kategori }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('id_kategori')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-5 col-12">
                                <div class="form-group mb-3">
                                    <label for="stok" class="font-weight-bold text-dark">
                                        Jumlah Barang <span class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control @error('stok') is-invalid @enderror" id="stok" name="stok"
                                           value="{{ old('stok', 1) }}" min="1" required>
                                    @error('stok')
                                        <span class="invalid-feedback">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-7 col-12">
                                <div class="form-group mb-3">
                                    <label for="penerbit" class="font-weight-bold text-dark">Lokasi Penyimpanan</label>
                                    <input type="text" class="form-control" id="penerbit" name="penerbit"
                                           value="{{ old('penerbit') }}">
                                    <small class="text-muted">Opsional: Tempat barang disimpan saat ini.</small>
                                </div>
                            </div>
                            <div class="col-md-5 col-12">
                                <div class="form-group mb-3">
                                    <label for="isbn" class="font-weight-bold text-dark">Kode Inventaris / Barcode</label>
                                    <div class="input-group">
                                        <input type="text" class="form-control bg-light font-weight-bold text-primary text-monospace" id="isbn" name="isbn"
                                               value="{{ old('isbn', $kodeOtomatis ?? '') }}">
                                        <div class="input-group-append">
                                            <button type="button" class="btn btn-outline-secondary" id="btnGenerateKode" title="Buat Ulang Kode Otomatis">
                                                <i class="fas fa-sync-alt"></i>
                                            </button>
                                        </div>
                                    </div>
                                    <small class="text-muted">Terisi otomatis oleh sistem (dapat diubah jika perlu).</small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6 col-12">
                                <div class="form-group mb-0">
                                    <label for="tahun_terbit" class="font-weight-bold text-dark">Tahun Pengadaan</label>
                                    <input type="number" class="form-control" id="tahun_terbit" name="tahun_terbit"
                                           value="{{ old('tahun_terbit', date('Y')) }}" min="2000" max="{{ date('Y') + 1 }}">
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Kolom Kanan: Foto Barang (Minimalis & Rapi) -->
                    <div class="col-lg-5 mt-4 mt-lg-0 border-left pl-lg-4">
                        <label class="font-weight-bold text-dark mb-2">Foto Barang</label>
                        <div class="text-center p-3 border rounded bg-light mb-3" style="border-radius: 12px !important;">
                            <img class="img-preview img-fluid rounded mb-2 shadow-sm"
                                 src="{{ asset('storage/cover-buku/book-default-cover.jpg') }}"
                                 style="max-height: 190px; width: 100%; object-fit: contain;">
                            <a href="#" class="btn btn-xs btn-outline-danger d-none" id="reset" onclick="resetImage()">Reset Foto</a>
                        </div>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" id="image" name="image" accept="image/png,image/jpeg,image/jpg" onchange="previewImage()">
                            <label class="custom-file-label" for="image">Pilih foto (opsional)...</label>
                        </div>
                        <small class="text-muted d-block mt-2">Format: JPG, PNG. Jika dikosongkan, foto default akan digunakan.</small>
                    </div>
                </div>
            </div>

            <div class="card-footer bg-light p-3 d-flex justify-content-between">
                <a href="{{ route('admin.master.buku.index') }}" class="btn btn-secondary font-weight-bold">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali
                </a>
                <button type="submit" class="btn btn-primary font-weight-bold px-4 shadow-sm">
                    <i class="fas fa-save mr-1"></i> Simpan Barang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
function previewImage() {
    const file = $('#image')[0].files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('.img-preview').attr('src', e.target.result);
            $('#reset').removeClass('d-none');
        };
        reader.readAsDataURL(file);
        $('.custom-file-label').html(file.name);
    }
}

function resetImage() {
    $('#image').val('');
    $('.img-preview').attr('src', '{{ asset('storage/cover-buku/book-default-cover.jpg') }}');
    $('.custom-file-label').html('Pilih foto (opsional)...');
    $('#reset').addClass('d-none');
}

$(function() {
    $('#btnGenerateKode').on('click', function() {
        $.get('{{ route('admin.master.barang.generateKode') }}', function(res) {
            if (res && res.kode) {
                $('#isbn').val(res.kode);
            }
        });
    });
});
</script>
@endpush
