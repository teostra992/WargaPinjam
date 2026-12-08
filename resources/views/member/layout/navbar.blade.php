<nav class="navbar navbar-expand-lg navbar-dark navbar-custom sticky-top">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center text-white" href="{{ url('/') }}">
            <div class="bg-primary text-white rounded-circle mr-2 d-flex align-items-center justify-content-center shadow-sm" style="width: 36px; height: 36px;">
                <i class="fas fa-boxes-stacked text-white" style="font-size: 1.1rem;"></i>
            </div>
            <span>Warga<b class="text-primary">Pinjam</b></span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-toggle="collapse" data-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav mr-auto ml-lg-3">
                <li class="nav-item {{ request()->routeIs('member.index') ? 'active' : '' }}">
                    <a class="nav-link text-white-50" href="{{ url('/') }}">
                        <i class="fas fa-store mr-1"></i> Katalog Fasilitas
                    </a>
                </li>

                @auth
                    <li class="nav-item {{ request()->is('member/data-keranjang*') ? 'active' : '' }}">
                        <a class="nav-link text-white-50 d-flex align-items-center" href="{{ route('member.dataKeranjang', auth()->id()) }}">
                            <i class="fas fa-cart-shopping mr-1"></i> Keranjang
                            <span class="badge badge-danger ml-2 font-weight-bold">
                                {{ Auth::user()->totalKeranjang() }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('member/data-booking*') ? 'active' : '' }}">
                        <a class="nav-link text-white-50 d-flex align-items-center" href="{{ route('member.dataBooking', auth()->id()) }}">
                            <i class="fas fa-ticket mr-1"></i> Booking
                            <span class="badge badge-warning text-dark ml-2 font-weight-bold">
                                {{ Auth::user()->totalBooking() }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('member/sedang-pinjam*') ? 'active' : '' }}">
                        <a class="nav-link text-white-50 d-flex align-items-center" href="{{ route('member.sedangPinjam', auth()->id()) }}">
                            <i class="fas fa-hand-holding-box mr-1"></i> Sedang Pinjam
                            <span class="badge badge-info ml-2 font-weight-bold">
                                {{ Auth::user()->totalSedangPinjam() }}
                            </span>
                        </a>
                    </li>
                    <li class="nav-item {{ request()->is('member/riwayat-pinjam*') ? 'active' : '' }}">
                        <a class="nav-link text-white-50 d-flex align-items-center" href="{{ route('member.riwayatPinjam', auth()->id()) }}">
                            <i class="fas fa-clock-rotate-left mr-1"></i> Riwayat
                            <span class="badge badge-success ml-2 font-weight-bold">
                                {{ Auth::user()->totalRiwayatPinjam() }}
                            </span>
                        </a>
                    </li>
                @endauth
            </ul>

            <ul class="navbar-nav ml-auto align-items-center">
                @auth
                    @if (Auth::user()->isAdmin())
                        <li class="nav-item mr-2">
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-warning font-weight-bold">
                                <i class="fas fa-shield-alt mr-1"></i> Panel Admin RT/RW
                            </a>
                        </li>
                    @endif

                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center text-white" href="#" id="memberDropdown" role="button" data-toggle="dropdown" aria-expanded="false">
                            <span class="mr-2 font-weight-bold d-none d-md-inline">{{ Auth::user()->nama }}</span>
                            <img src="{{ asset('storage/' . (Auth::user()->image ?? 'profil-pic/default.jpg')) }}"
                                 class="rounded-circle profil-img shadow-sm" alt="Avatar">
                        </a>
                        <div class="dropdown-menu dropdown-menu-right shadow-lg border-0" style="border-radius: 14px; min-width: 200px;">
                            <div class="dropdown-header text-muted text-xs text-uppercase font-weight-bold">
                                {{ Auth::user()->isAdmin() ? 'Administrator RT/RW' : 'Warga Terdaftar' }}
                            </div>
                            <a class="dropdown-item py-2" href="{{ route('member.profil') }}">
                                <i class="fas fa-user-circle text-primary mr-2"></i> Profil Saya
                            </a>
                            <a class="dropdown-item py-2" href="{{ route('member.ganti-password') }}">
                                <i class="fas fa-key text-warning mr-2"></i> Ganti Password
                            </a>
                            <div class="dropdown-divider"></div>
                            <a class="dropdown-item py-2 text-danger font-weight-bold" href="{{ route('logout') }}">
                                <i class="fas fa-sign-out-alt mr-2"></i> Logout
                            </a>
                        </div>
                    </li>
                @else
                    <li class="nav-item mr-2">
                        <button type="button" class="btn btn-outline-light btn-sm font-weight-bold px-3" data-toggle="modal" data-target="#loginModal">
                            <i class="fas fa-sign-in-alt mr-1"></i> Masuk (Login)
                        </button>
                    </li>
                    <li class="nav-item">
                        <button type="button" class="btn btn-primary btn-sm font-weight-bold px-3" onclick="daftarModal()">
                            <i class="fas fa-user-plus mr-1"></i> Daftar Warga
                        </button>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>
