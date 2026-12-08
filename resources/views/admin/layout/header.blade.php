<div class="container-fluid px-4 pt-3">
    <div class="row align-items-center mb-3">
        <div class="col-sm-6">
            <h1 class="m-0 text-dark" style="font-size: 1.6rem;">@yield('title')</h1>
        </div>
        <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right bg-transparent p-0 mb-0" style="font-size: 0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-muted"><i class="fas fa-home"></i> Home</a></li>
                @for ($i = 2; $i <= min(4, count(Request::segments())); $i++)
                    @php
                        $segment = Request::segment($i);
                        $map = [
                            'buku' => 'Barang',
                            'barang' => 'Barang',
                            'kategori' => 'Kategori',
                            'user' => 'Warga & User',
                            'peminjaman' => 'Peminjaman',
                            'pengembalian' => 'Pengembalian',
                            'booking' => 'Booking',
                            'create' => 'Tambah',
                            'edit' => 'Edit',
                        ];
                        $formattedSegment = $map[strtolower($segment)] ?? ucwords(str_replace('-', ' ', $segment));
                    @endphp
                    <li class="breadcrumb-item text-secondary {{ $i == count(Request::segments()) ? 'active font-weight-bold' : '' }}">
                        {{ $formattedSegment }}
                    </li>
                @endfor
            </ol>
        </div>
    </div>
</div>
