@extends('admin.layout.main')
@section('title', 'Profil Saya')
@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 col-lg-7">
            <div class="card card-primary shadow-sm border-0">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-user-gear mr-2"></i> Pengaturan Profil Pengurus</h3>
                </div>
                
                <form role="form" action="{{ route('admin.profil') }}" method="post" enctype="multipart/form-data" id="profilForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body">
                        <div class="form-group">
                            <label for="nama" class="font-weight-bold">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   name="nama" id="nama" placeholder="Nama Lengkap"
                                   value="{{ Auth::user()->nama }}" data-initial-value="{{ Auth::user()->nama }}" readonly>
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alamat" class="font-weight-bold">Alamat Rumah / Wilayah RT/RW</label>
                            <input type="text" class="form-control @error('alamat') is-invalid @enderror"
                                   name="alamat" id="alamat" placeholder="Alamat tinggal"
                                   value="{{ Auth::user()->alamat }}" data-initial-value="{{ Auth::user()->alamat }}" readonly>
                            @error('alamat')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Alamat Email (Akun)</label>
                            <input type="email" class="form-control bg-light"
                                   name="email" id="email" value="{{ Auth::user()->email }}" readonly>
                            <small class="text-muted">Email digunakan sebagai ID login administrator.</small>
                        </div>

                        <div class="form-group">
                            <label class="font-weight-bold">Foto Profil</label>
                            <input type="hidden" name="oldImage" value="{{ Auth::user()->image }}">
                            
                            <div class="d-flex align-items-center mb-3">
                                <img class="img-preview rounded-circle border shadow-sm mr-3"
                                     src="{{ asset('storage/' . (Auth::user()->image ?? 'profil-pic/default.jpg')) }}"
                                     style="width: 80px; height: 80px; object-fit: cover;">
                                <div>
                                    <div class="custom-file" style="max-width: 320px;">
                                        <input type="file" class="custom-file-input @error('image') is-invalid @enderror"
                                               id="image" name="image" accept="image/png,image/jpeg,image/jpg"
                                               onchange="previewImage()" disabled>
                                        <label class="custom-file-label" for="image">Pilih foto baru...</label>
                                    </div>
                                    <small class="text-muted d-block mt-1">Format: JPG/PNG, Maksimal 1 MB.</small>
                                </div>
                            </div>
                            @error('image')
                                <div class="text-danger font-weight-bold" style="font-size: 0.85rem;">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-between">
                        <button type="button" class="btn btn-secondary font-weight-bold" id="toggleButton">
                            <i class="fas fa-edit mr-1"></i> Klik untuk Ubah Profil
                        </button>
                        <button type="button" class="btn btn-outline-danger font-weight-bold d-none" id="batal">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    function toggleEditMode(isEditMode, batal) {
        $('#toggleButton')
            .removeClass(isEditMode ? 'btn-secondary' : 'btn-primary')
            .addClass(isEditMode ? 'btn-primary' : 'btn-secondary')
            .html(isEditMode ? '<i class="fas fa-save mr-1"></i> Simpan Perubahan' : '<i class="fas fa-edit mr-1"></i> Klik untuk Ubah Profil')
            .attr('type', isEditMode ? 'submit' : 'button');
            
        $('#batal').toggleClass('d-none', !isEditMode);
        $('#nama, #alamat').prop('readonly', !isEditMode);
        $('#nama').focus();
        if (isEditMode || batal) {
            $('#image').prop('disabled', !isEditMode);
        }
    }

    $('#toggleButton').click(function(e) {
        if ($(this).hasClass('btn-secondary')) {
            e.preventDefault();
            toggleEditMode(true);
        } else {
            $('#profilForm').submit();
        }
    });

    $('#batal').click(function() {
        toggleEditMode(false, true);
        $('#nama, #alamat').each(function() {
            $(this).val($(this).data('initial-value')).prop('readonly', true);
        });
        $('.img-preview').attr('src', '{{ asset('storage/' . (Auth::user()->image ?? 'profil-pic/default.jpg')) }}');
        $('.custom-file-label').text('Pilih foto baru...');
    });
});

function previewImage() {
    const file = $('#image')[0].files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(event) {
            $('.img-preview').attr('src', event.target.result);
        };
        reader.readAsDataURL(file);
        $('.custom-file-label').html(file.name);
    }
}
</script>
@endpush
