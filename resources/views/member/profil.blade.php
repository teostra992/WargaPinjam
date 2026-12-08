@extends('member.layout.main')
@section('title', 'Profil Warga')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
            <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-user-circle text-primary mr-2"></i> Profil Data Warga Peminjam</h5>
                </div>

                <form role="form" action="{{ route('member.profil') }}" method="POST" enctype="multipart/form-data" id="profilForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body p-4">
                        <div class="row align-items-center mb-4 pb-3 border-bottom">
                            <div class="col-sm-4 text-center mb-3 mb-sm-0">
                                <img class="img-preview rounded-circle border shadow-sm"
                                     src="{{ asset('storage/' . (Auth::user()->image ?? 'profil-pic/default.jpg')) }}"
                                     style="width: 100px; height: 100px; object-fit: cover;">
                            </div>
                            <div class="col-sm-8">
                                <h5 class="font-weight-bold text-dark mb-1">{{ Auth::user()->nama }}</h5>
                                <span class="badge badge-info px-3 py-1 font-weight-bold mb-2">Warga Terdaftar</span>
                                <div class="custom-file" style="max-width: 300px;">
                                    <input type="file" class="custom-file-input" id="image" name="image" accept="image/png,image/jpeg,image/jpg" onchange="previewImage()" disabled>
                                    <label class="custom-file-label" for="image">Ganti foto profil...</label>
                                </div>
                                <input type="hidden" name="oldImage" value="{{ Auth::user()->image }}">
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="nama" class="font-weight-bold">Nama Lengkap</label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   name="nama" id="nama" value="{{ Auth::user()->nama }}" data-initial-value="{{ Auth::user()->nama }}" readonly required>
                            @error('nama')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="alamat" class="font-weight-bold">Alamat Tempat Tinggal / RT & RW</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                      name="alamat" id="alamat" rows="2" data-initial-value="{{ Auth::user()->alamat }}" readonly required>{{ Auth::user()->alamat }}</textarea>
                            @error('alamat')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="email" class="font-weight-bold">Alamat Email</label>
                            <input type="email" class="form-control bg-light" name="email" id="email" value="{{ Auth::user()->email }}" readonly>
                        </div>
                    </div>

                    <div class="card-footer bg-light p-3 d-flex justify-content-between align-items-center">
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
        $('#nama').val($('#nama').data('initial-value')).prop('readonly', true);
        $('#alamat').val($('#alamat').data('initial-value')).prop('readonly', true);
        $('.img-preview').attr('src', '{{ asset('storage/' . (Auth::user()->image ?? 'profil-pic/default.jpg')) }}');
        $('.custom-file-label').text('Ganti foto profil...');
    });
});

function previewImage() {
    const file = $('#image')[0].files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            $('.img-preview').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
        $('.custom-file-label').html(file.name);
    }
}
</script>
@endpush
