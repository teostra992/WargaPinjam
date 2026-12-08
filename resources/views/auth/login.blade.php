<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>WargaPinjam | Masuk Sistem</title>

    <!-- Google Font: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- AdminLTE & Bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
    <!-- Toastr -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 50%, #2563eb 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        .login-box {
            width: 440px;
            max-width: 100%;
        }
        .card {
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.15);
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(20px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.25);
            overflow: hidden;
        }
        .card-header {
            background: transparent;
            border-bottom: 1px solid #f1f5f9;
            padding: 2rem 2rem 1.25rem 2rem;
            text-align: center;
        }
        .logo-icon {
            width: 58px;
            height: 58px;
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            color: #ffffff;
            border-radius: 16px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.6rem;
            margin-bottom: 0.75rem;
            box-shadow: 0 8px 16px rgba(37, 99, 235, 0.3);
        }
        .btn-primary {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            padding: 0.75rem;
            border-radius: 10px;
            font-weight: 700;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
            transition: all 0.2s ease;
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 16px rgba(37, 99, 235, 0.45);
        }
        .form-control {
            border-radius: 10px;
            padding: 0.75rem 1rem;
            height: auto;
            border: 1px solid #cbd5e1;
            font-size: 0.95rem;
        }
        .form-control:focus {
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.15);
        }
        .input-group-text {
            border-radius: 0 10px 10px 0;
            background-color: #f8fafc;
            border-color: #cbd5e1;
            color: #64748b;
        }
        .demo-pill {
            cursor: pointer;
            transition: all 0.2s;
            border: 1px dashed #cbd5e1;
            border-radius: 8px;
            padding: 6px 10px;
            font-size: 0.8rem;
            background: #f8fafc;
        }
        .demo-pill:hover {
            background: #eff6ff;
            border-color: #3b82f6;
        }
    </style>
</head>
<body>
<div class="login-box">
    <div class="card">
        <div class="card-header">
            <div class="logo-icon">
                <i class="fas fa-boxes-stacked"></i>
            </div>
            <h3 class="font-weight-bold text-dark mb-1">Warga<b>Pinjam</b></h3>
            <p class="text-muted text-sm mb-0">Sistem Peminjaman Inventaris & Fasilitas Warga</p>
        </div>

        <div class="card-body p-4">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="form-group mb-3">
                    <label for="email" class="font-weight-bold text-xs text-uppercase text-muted">Alamat Email</label>
                    <div class="input-group">
                        <input type="email" class="form-control" placeholder="nama@email.com" id="email" name="email" required autofocus value="{{ old('email', 'admin@example.com') }}">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        </div>
                    </div>
                </div>

                <div class="form-group mb-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <label for="password" class="font-weight-bold text-xs text-uppercase text-muted mb-0">Password</label>
                    </div>
                    <div class="input-group mt-1">
                        <input type="password" class="form-control" placeholder="Password akun" id="password" name="password" required value="password">
                        <div class="input-group-append">
                            <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        </div>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary btn-block mb-3">
                    <i class="fas fa-sign-in-alt mr-2"></i> Masuk Sekarang
                </button>
            </form>

            <!-- Quick Demo Login Presets -->
            <div class="mt-3 pt-3 border-top">
                <small class="text-muted font-weight-bold d-block mb-2">Akun Uji Coba Cepat (Klik untuk mengisi):</small>
                <div class="d-flex justify-content-between gap-2">
                    <div class="demo-pill flex-fill mr-1 text-center" onclick="fillLogin('admin@example.com', 'password')">
                        <strong class="text-primary d-block">Admin RT/RW</strong>
                        <span class="text-muted text-xs">admin@example.com</span>
                    </div>
                    <div class="demo-pill flex-fill ml-1 text-center" onclick="fillLogin('warga@example.com', 'password')">
                        <strong class="text-success d-block">Warga (Member)</strong>
                        <span class="text-muted text-xs">warga@example.com</span>
                    </div>
                </div>
            </div>

            <div class="text-center mt-3">
                <a href="{{ route('member.index') }}" class="text-sm font-weight-bold text-muted">
                    <i class="fas fa-arrow-left mr-1"></i> Kembali ke Katalog Warga
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    toastr.options = {
        "closeButton": true,
        "progressBar": true,
        "positionClass": "toast-top-right",
        "timeOut": "4000"
    };

    @if (Session::has('error'))
        toastr.error("{{ Session::get('error') }}");
    @endif
    @if (Session::has('success'))
        toastr.success("{{ Session::get('success') }}");
    @endif

    function fillLogin(email, password) {
        $('#email').val(email);
        $('#password').val(password);
        toastr.info('Email dan password otomatis diisikan untuk ' + email);
    }
</script>
</body>
</html>
