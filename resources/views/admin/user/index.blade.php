@extends('admin.layout.main')
@section('title', 'Master Pengguna (Warga & Admin)')
@section('content')
<div class="container-fluid px-4">
    <!-- Header Controls -->
    <div class="row mb-3 align-items-center">
        <div class="col-sm-6">
            <h5 class="font-weight-bold text-dark mb-0">Daftar Pengguna & Anggota Warga</h5>
            <small class="text-muted">Kelola akun warga peminjam dan petugas pengurus RT/RW.</small>
        </div>
        <div class="col-sm-6 text-sm-right mt-2 mt-sm-0">
            <button type="button" class="btn btn-primary font-weight-bold shadow-sm" onclick="tampilUserModal(null, this)" data-original-title="Tambah User Baru">
                <i class="fas fa-user-plus mr-1"></i> Tambah Pengguna Baru
            </button>
        </div>
    </div>

    <!-- User Table Card -->
    <div class="card border-0 shadow-sm" style="border-radius: 14px;">
        <div class="card-body">
            <div class="table-responsive">
                <table id="example1" class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th style="width: 50px;">#</th>
                            <th>Nama Lengkap</th>
                            <th>Alamat Domisili</th>
                            <th>Email Akun</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Peran (Role)</th>
                            <th class="text-center" style="width: 80px;">Foto</th>
                            <th class="text-center" style="width: 140px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="font-weight-bold nama-user text-dark">{{ $item->nama }}</td>
                            <td class="text-muted" style="max-width: 200px;">{{ $item->alamat }}</td>
                            <td><span class="text-monospace">{{ $item->email }}</span></td>
                            <td class="text-center">
                                <span class="badge {{ $item->is_active ? 'badge-success' : 'badge-danger' }}">
                                    {{ $item->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="badge {{ $item->role_id == 1 ? 'badge-primary' : 'badge-info' }}">
                                    {{ $item->role_id == 1 ? 'Administrator' : 'Warga/Member' }}
                                </span>
                            </td>
                            <td class="text-center">
                                <img src="{{ asset('storage/' . ($item->image ?? 'profil-pic/default.jpg')) }}"
                                     alt="Foto User" class="rounded-circle border" style="width: 42px; height: 42px; object-fit: cover;">
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-xs btn-outline-info" data-toggle="tooltip" title="Detail"
                                        onclick="tampilUserModal('{{ $item->id }}', this)">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-xs btn-outline-warning" data-toggle="tooltip" title="Edit"
                                        onclick="tampilUserModal('{{ $item->id }}', this)">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <form action="{{ route('admin.master.user.resetPassword', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('PUT')
                                    <button type="button" class="btn btn-xs btn-outline-secondary reset-password" data-toggle="tooltip" title="Reset Password">
                                        <i class="fas fa-key"></i>
                                    </button>
                                </form>

                                @if ($item->id !== Auth::id())
                                <form action="{{ route('admin.master.user.destroy', $item->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="btn btn-xs btn-outline-danger hapus-data" data-toggle="tooltip" title="Hapus">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah/Edit/Detail User -->
<div class="modal fade" id="userModal" data-backdrop="static" tabindex="-1" role="dialog" aria-labelledby="userModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title font-weight-bold text-dark" id="userModalLabel">Tambah Pengguna Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('admin.master.user.store') }}" method="POST" id="userForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="_method" id="formMethod" value="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" value="" id="id">

                    <div class="form-group">
                        <label for="nama" class="font-weight-bold">Nama Lengkap</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Contoh: Budi Santoso" required>
                    </div>

                    <div class="form-group">
                        <label for="alamat" class="font-weight-bold">Alamat Domisili Warga</label>
                        <textarea class="form-control" id="alamat" name="alamat" rows="2" placeholder="Contoh: Jl. Mawar No. 12 RT 05 RW 02" required></textarea>
                    </div>

                    <div class="form-group">
                        <label for="email" class="font-weight-bold">Alamat Email</label>
                        <input type="email" class="form-control" id="email" name="email" placeholder="email@warga.id" required>
                    </div>

                    <div class="form-group d-none" id="statusGroup">
                        <label class="font-weight-bold d-block">Status Akun</label>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="aktif" name="status" value="1" class="custom-control-input" checked>
                            <label class="custom-control-label" for="aktif">Aktif</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="tidak_aktif" name="status" value="0" class="custom-control-input">
                            <label class="custom-control-label" for="tidak_aktif">Nonaktif</label>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="font-weight-bold d-block">Peran / Hak Akses</label>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="role_anggota" name="role_id" value="2" class="custom-control-input" checked>
                            <label class="custom-control-label" for="role_anggota">Warga / Member</label>
                        </div>
                        <div class="custom-control custom-radio custom-control-inline">
                            <input type="radio" id="role_admin" name="role_id" value="1" class="custom-control-input">
                            <label class="custom-control-label" for="role_admin">Administrator</label>
                        </div>
                    </div>

                    <div class="form-group mb-0">
                        <label class="font-weight-bold d-block">Foto Profil</label>
                        <input type="hidden" name="oldImage" value="" id="oldImage">
                        <div class="d-flex align-items-center">
                            <img class="img-preview rounded-circle border shadow-sm mr-3" src="{{ asset('storage/profil-pic/default.jpg') }}" style="width: 60px; height: 60px; object-fit: cover;">
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" id="image" name="image" accept="image/png,image/jpeg,image/jpg" onchange="previewImage()">
                                <label class="custom-file-label" for="image">Pilih foto...</label>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top">
                    <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Tutup</button>
                    <button type="submit" class="btn btn-primary font-weight-bold simpan-ubah">Simpan</button>
                </div>
            </form>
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

function tampilUserModal(id = null, element) {
    let $userModal = $('#userModal');
    let $title = element ? $(element).attr("data-original-title") : '';
    let $actionButton = $userModal.find('.simpan-ubah');
    let $form = $('#userForm');
    let $formMethod = $('#formMethod');
    let $status = $('#statusGroup');

    function setFormData(data, isReadOnly) {
        $('#id').val(data.id || '');
        $('#nama').val(data.nama || '').prop('readonly', isReadOnly);
        $('#alamat').val(data.alamat || '').prop('readonly', isReadOnly);
        $('#email').val(data.email || '').prop('readonly', true);
        $('input[name=status]').prop('disabled', isReadOnly);
        $('input[name=role_id]').prop('disabled', isReadOnly);
        
        if (data.is_active == '1') {
            $('#aktif').prop('checked', true);
        } else {
            $('#tidak_aktif').prop('checked', true);
        }

        if (data.role_id == '1') {
            $('#role_admin').prop('checked', true);
        } else {
            $('#role_anggota').prop('checked', true);
        }

        let imgSrc = data.image ? (APP_URL + '/storage/' + data.image) : (APP_URL + '/storage/profil-pic/default.jpg');
        $('.img-preview').attr('src', imgSrc);
        $('#image').prop('disabled', isReadOnly);
        $('#oldImage').val(data.image || '');
    }

    if (id == null) {
        $('#userModalLabel').text('Tambah Pengguna Baru');
        setFormData({}, false);
        $actionButton.text('Simpan Pengguna').show();
        $form.attr('action', '{{ route('admin.master.user.store') }}');
        $formMethod.val('POST');
        $status.addClass('d-none');
        $('#email').prop('readonly', false);
        $userModal.modal('show');
    } else {
        let isReadOnly = $title === 'Detail';
        $('#userModalLabel').text(isReadOnly ? 'Detail Informasi Pengguna' : 'Edit Data Pengguna');
        $status.removeClass('d-none');

        $.ajax({
            url: '{{ url('/admin/master/user') }}/' + id,
            dataType: 'json',
            type: 'GET',
            success: function(data) {
                setFormData(data, isReadOnly);
                if (isReadOnly) {
                    $actionButton.hide();
                    $form.attr('action', '');
                } else {
                    $actionButton.text('Simpan Perubahan').show();
                    $form.attr('action', '{{ url('/admin/master/user') }}/' + id);
                    $formMethod.val('PUT');
                }
                $userModal.modal('show');
            },
            error: function() {
                toastr.error('Gagal memuat data pengguna.');
            }
        });
    }
}

$(document).on('click', '.hapus-data', function(e) {
    e.preventDefault();
    var form = $(this).closest("form");
    var nama = $(this).closest("tr").find('.nama-user').text().trim();
    if (confirm('Yakin ingin menghapus data pengguna "' + nama + '"?')) {
        form.submit();
    }
});

$(document).on('click', '.reset-password', function(e) {
    e.preventDefault();
    var form = $(this).closest("form");
    var nama = $(this).closest("tr").find('.nama-user').text().trim();
    if (confirm('Yakin ingin mereset password untuk "' + nama + '" menjadi "password"?')) {
        form.submit();
    }
});
</script>
@endpush
