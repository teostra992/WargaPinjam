<!-- Right navbar links -->
<ul class="navbar-nav ml-auto align-items-center">
    <!-- User Dropdown Menu -->
    <li class="nav-item dropdown">
        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdownMenuLink" role="button" data-toggle="dropdown" aria-expanded="false">
            <span class="mr-2 d-none d-md-inline font-weight-bold text-dark">{{ Auth::user()->nama }}</span>
            <img src="{{ asset('storage/' . (Auth::user()->image ?? 'profil-pic/default.jpg')) }}"
                 class="rounded-circle shadow-sm" height="38" width="38" alt="Avatar" style="object-fit: cover;">
        </a>
        <div class="dropdown-menu dropdown-menu-right shadow-sm border-0" style="min-width: 200px; border-radius: 12px; margin-top: 10px;">
            <div class="dropdown-header font-weight-bold text-muted text-uppercase" style="font-size: 0.75rem;">
                Administrator RT/RW
            </div>
            <a class="dropdown-item py-2" href="{{ route('admin.profil') }}">
                <i class="fas fa-user-circle text-primary mr-2"></i> Profil Saya
            </a>
            <a class="dropdown-item py-2" href="{{ route('admin.ganti-password') }}">
                <i class="fas fa-key text-warning mr-2"></i> Ganti Password
            </a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item py-2 text-danger font-weight-bold" href="{{ route('logout') }}">
                <i class="fas fa-sign-out-alt mr-2"></i> Logout
            </a>
        </div>
    </li>
</ul>
