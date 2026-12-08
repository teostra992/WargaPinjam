<!-- Brand Logo -->
<a href="{{ route('admin.dashboard') }}" class="brand-link d-flex align-items-center">
    <div class="mr-2 d-flex align-items-center justify-content-center bg-primary rounded-circle" style="width: 36px; height: 36px;">
        <i class="fas fa-boxes-stacked text-white"></i>
    </div>
    <span class="brand-text">Warga<b>Pinjam</b></span>
</a>

<!-- Sidebar -->
<div class="sidebar px-3">
    <!-- Sidebar Menu -->
    <nav class="mt-3">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
            <li class="nav-item">
                <a href="{{ route('admin.dashboard') }}"
                   class="nav-link {{ request()->is('admin/dashboard') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-chart-pie"></i>
                    <p>Dashboard</p>
                </a>
            </li>

            <li class="nav-header text-uppercase text-xs font-weight-bold text-muted mt-3 mb-1">PENGELOLAAN DATA</li>

            <li class="nav-item has-treeview {{ request()->is('admin/master/*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link {{ request()->is('admin/master/*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-folder-open"></i>
                    <p>
                        Data Master
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview pl-2">
                    <li class="nav-item">
                        <a href="{{ route('admin.master.kategori.index') }}"
                           class="nav-link {{ request()->is('admin/master/kategori*') ? 'active' : '' }}">
                            <i class="fas fa-tags nav-icon"></i>
                            <p>Kategori Barang</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.master.buku.index') }}"
                           class="nav-link {{ request()->is('admin/master/buku*') || request()->is('admin/master/barang*') ? 'active' : '' }}">
                            <i class="fas fa-box nav-icon"></i>
                            <p>Inventaris Barang</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.master.user.index') }}"
                           class="nav-link {{ request()->is('admin/master/user*') ? 'active' : '' }}">
                            <i class="fas fa-users-gear nav-icon"></i>
                            <p>Data Warga & User</p>
                        </a>
                    </li>
                </ul>
            </li>

            <li class="nav-header text-uppercase text-xs font-weight-bold text-muted mt-3 mb-1">TRANSAKSI & LAYANAN</li>

            <li class="nav-item has-treeview {{ request()->is('admin/transaksi/*') ? 'menu-open' : '' }}">
                <a href="#" class="nav-link {{ request()->is('admin/transaksi/*') ? 'active' : '' }}">
                    <i class="nav-icon fas fa-hand-holding-box"></i>
                    <p>
                        Data Transaksi
                        <i class="right fas fa-angle-left"></i>
                    </p>
                </a>
                <ul class="nav nav-treeview pl-2">
                    <li class="nav-item">
                        <a href="{{ route('admin.transaksi.booking.index') }}"
                           class="nav-link {{ request()->is('admin/transaksi/booking*') ? 'active' : '' }}">
                            <i class="fas fa-receipt nav-icon"></i>
                            <p>Booking Pengambilan</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.transaksi.peminjaman.index') }}"
                           class="nav-link {{ request()->is('admin/transaksi/peminjaman*') ? 'active' : '' }}">
                            <i class="fas fa-arrow-right-arrow-left nav-icon"></i>
                            <p>Sedang Dipinjam</p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('admin.transaksi.peminjaman.pengembalian') }}"
                           class="nav-link {{ request()->is('admin/transaksi/pengembalian*') ? 'active' : '' }}">
                            <i class="fas fa-clock-rotate-left nav-icon"></i>
                            <p>Riwayat Kembali</p>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</div>
