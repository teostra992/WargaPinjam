@extends('member.layout.main')
@section('title', 'Ganti Password Warga')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">
            <div class="card border-0 shadow-sm" style="border-radius: 18px;">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="font-weight-bold text-dark mb-0"><i class="fas fa-key text-warning mr-2"></i> Perbarui Password Akun Warga</h5>
                </div>

                <form role="form" action="{{ route('member.ganti-password') }}" method="POST" id="gantiPasswordForm">
                    @csrf
                    @method('PUT')
                    
                    <div class="card-body p-4">
                        <div class="form-group mb-3">
                            <label for="password_saat_ini" class="font-weight-bold text-sm">Password Saat Ini</label>
                            <input type="password" class="form-control @error('password_saat_ini') is-invalid @enderror"
                                   name="password_saat_ini" id="password_saat_ini" placeholder="Masukkan password saat ini" required>
                            @error('password_saat_ini')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-3">
                            <label for="password_baru" class="font-weight-bold text-sm">Password Baru (Min. 8 Karakter)</label>
                            <input type="password" class="form-control @error('password_baru') is-invalid @enderror"
                                   name="password_baru" id="password_baru" placeholder="Masukkan password baru" required>
                            @error('password_baru')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group mb-0">
                            <label for="konfirmasi_password" class="font-weight-bold text-sm">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control @error('konfirmasi_password') is-invalid @enderror"
                                   name="konfirmasi_password" id="konfirmasi_password" placeholder="Ulangi password baru" required>
                            @error('konfirmasi_password')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div class="card-footer bg-light p-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary font-weight-bold px-4">
                            <i class="fas fa-save mr-1"></i> Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
