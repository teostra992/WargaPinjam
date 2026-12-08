@extends('admin.layout.main')
@section('title', 'Ganti Password')
@section('content')
<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-8 col-lg-6">
            <div class="card card-primary shadow-sm border-0">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-key mr-2"></i> Perbarui Password Administrator</h3>
                </div>

                <form role="form" action="{{ route('admin.ganti-password') }}" method="post" id="gantiPasswordForm">
                    @csrf
                    <div class="card-body">
                        <div class="form-group">
                            <label for="password-saat-ini" class="font-weight-bold">Password Saat Ini</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password_saat_ini') is-invalid @enderror"
                                       name="password_saat_ini" id="password-saat-ini" placeholder="Masukkan password saat ini" required>
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                </div>
                            </div>
                            @error('password_saat_ini')
                                <span class="text-danger font-weight-bold" style="font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="password-baru" class="font-weight-bold">Password Baru</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('password_baru') is-invalid @enderror"
                                       name="password_baru" id="password-baru" placeholder="Minimal 8 karakter" required>
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-shield-alt"></i></span>
                                </div>
                            </div>
                            @error('password_baru')
                                <span class="text-danger font-weight-bold" style="font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="konfirmasi-password" class="font-weight-bold">Konfirmasi Password Baru</label>
                            <div class="input-group">
                                <input type="password" class="form-control @error('konfirmasi_password') is-invalid @enderror"
                                       name="konfirmasi_password" id="konfirmasi-password" placeholder="Ulangi password baru" required>
                                <div class="input-group-append">
                                    <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                                </div>
                            </div>
                            @error('konfirmasi_password')
                                <span class="text-danger font-weight-bold" style="font-size: 0.85rem;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary font-weight-bold">
                            <i class="fas fa-save mr-1"></i> Simpan Password Baru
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
    $('#password-saat-ini').focus();
});
</script>
@endpush
