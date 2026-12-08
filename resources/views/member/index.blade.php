@extends('member.layout.main')
@section('title', 'Katalog Peminjaman Fasilitas Warga')
@section('content')
<div class="container">
    <!-- Hero Banner -->
    <div class="hero-banner position-relative overflow-hidden">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <span class="badge badge-light text-primary font-weight-bold mb-3 px-3 py-1 text-uppercase" style="letter-spacing: 0.08em; font-size: 0.8rem;">
                    <i class="fas fa-hand-holding-heart mr-1"></i> Layanan Warga Mandiri
                </span>
                <h1 class="font-weight-bold mb-3" style="font-size: 2.3rem; letter-spacing: -0.03em;">Pinjam Fasilitas & Peralatan Warga dengan Mudah</h1>
                <p class="text-white-50 mb-4" style="font-size: 1.05rem;">
                    Tenda, kursi pesta, genset, sound system, mesin fogging, dan perkakas pertukangan RT/RW siap dipinjam untuk keperluan warga. Cek ketersediaan dan booking langsung secara online.
                </p>

                <!-- Search Form -->
                <form method="GET" action="{{ url('/') }}" class="d-flex flex-wrap gap-2">
                    <div class="input-group input-group-lg shadow-sm" style="max-width: 500px;">
                        <input type="text" name="cari" class="form-control border-0" placeholder="Cari tenda, genset, bor, kursi..." value="{{ request('cari') }}" style="border-radius: 12px 0 0 12px; font-size: 0.95rem;">
                        <div class="input-group-append">
                            <button type="submit" class="btn btn-warning font-weight-bold px-4" style="border-radius: 0 12px 12px 0;">
                                <i class="fas fa-search mr-1"></i> Cari
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            <div class="col-lg-4 d-none d-lg-block text-center">
                <div class="p-3" style="background: rgba(255, 255, 255, 0.08); border-radius: 20px; backdrop-filter: blur(10px); border: 1px solid rgba(255, 255, 255, 0.15);">
                    <i class="fas fa-boxes-packing fa-5x mb-3 text-warning"></i>
                    <h5 class="font-weight-bold mb-1">Pengambilan Cepat</h5>
                    <p class="text-white-50 text-xs mb-0">Booking online &bull; Ambil di Pos RW &bull; Konfirmasi 1x24 Jam</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Category Filter Pills -->
    <div class="mb-4 d-flex align-items-center flex-wrap">
        <span class="font-weight-bold mr-3 text-muted text-xs text-uppercase"><i class="fas fa-tags mr-1"></i> Kategori:</span>
        <a href="{{ url('/') }}" class="badge mr-2 mb-2 px-3 py-2 {{ !request('kategori') ? 'badge-primary text-white' : 'badge-light border text-dark' }}" style="font-size: 0.85rem;">
            Semua ({{ \App\Models\Buku::count() }})
        </a>
        @foreach ($kategori as $kat)
            <a href="{{ url('/?kategori=' . $kat->id) }}" class="badge mr-2 mb-2 px-3 py-2 {{ request('kategori') == $kat->id ? 'badge-primary text-white' : 'badge-light border text-dark' }}" style="font-size: 0.85rem;">
                {{ $kat->nama_kategori }} ({{ $kat->buku_count }})
            </a>
        @endforeach
    </div>

    <!-- Barang Grid -->
    <div class="row">
        @forelse ($buku as $item)
            <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 mb-4 d-flex align-items-stretch">
                <div class="card w-100 border-0 shadow-sm" style="border-radius: 18px;">
                    <!-- Stock Badge / Ribbon -->
                    <div class="position-absolute" style="top: 12px; right: 12px; z-index: 10;">
                        @if ($item->stok > 0)
                            <span class="badge badge-success shadow-sm px-3 py-1 font-weight-bold">
                                <i class="fas fa-check-circle mr-1"></i> Stok: {{ $item->stok }}
                            </span>
                        @else
                            <span class="badge badge-danger shadow-sm px-3 py-1 font-weight-bold">
                                <i class="fas fa-times-circle mr-1"></i> Habis Dipinjam
                            </span>
                        @endif
                    </div>

                    <!-- Image Header -->
                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center p-3" style="height: 180px; overflow: hidden; background: #f1f5f9;">
                        <img src="{{ asset('storage/' . ($item->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                             alt="{{ $item->judul_buku }}"
                             style="max-height: 150px; max-width: 100%; object-fit: contain; transition: transform 0.3s;"
                             class="hover-zoom"
                             onerror="this.onerror=null; this.src='{{ asset('storage/cover-buku/book-default-cover.jpg') }}';">
                    </div>

                    <div class="card-body p-3 d-flex flex-column text-center">
                        <span class="badge badge-light border text-primary align-self-center mb-2 px-2 py-1 text-xs font-weight-bold">
                            {{ $item->kategori->nama_kategori ?? 'Umum' }}
                        </span>
                        
                        <h6 class="card-title font-weight-bold text-dark mb-1 text-truncate" title="{{ $item->judul_buku }}" style="font-size: 1rem;">
                            {{ $item->judul_buku }}
                        </h6>
                        
                        <p class="text-muted text-xs mb-3 text-truncate" title="{{ $item->penerbit }}">
                            <i class="fas fa-location-dot mr-1 text-danger"></i> {{ $item->penerbit ?: 'Balai RW' }}
                        </p>

                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center">
                            <button type="button" class="btn btn-sm btn-outline-primary font-weight-bold flex-fill mr-1" onclick="detailBuku('{{ $item->id }}')">
                                <i class="fas fa-eye mr-1"></i> Detail
                            </button>

                            @if ($item->stok > 0)
                                @auth
                                    <form action="{{ route('member.tambahKeranjang') }}" method="POST" class="d-inline flex-fill ml-1">
                                        @csrf
                                        <input type="hidden" name="id" value="{{ $item->id }}">
                                        <button type="submit" class="btn btn-sm btn-success font-weight-bold btn-block">
                                            <i class="fas fa-cart-plus mr-1"></i> Pinjam
                                        </button>
                                    </form>
                                @else
                                    <button type="button" class="btn btn-sm btn-success font-weight-bold flex-fill ml-1" onclick="tamuBookingNotice()">
                                        <i class="fas fa-cart-plus mr-1"></i> Pinjam
                                    </button>
                                @endauth
                            @else
                                <button type="button" class="btn btn-sm btn-secondary flex-fill ml-1 disabled" disabled>
                                    Habis
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 py-5 text-center text-muted">
                <i class="fas fa-box-open fa-3x mb-3 d-block text-secondary"></i>
                <h5 class="font-weight-bold">Tidak ada barang fasilitas ditemukan</h5>
                <p>Coba gunakan kata kunci pencarian lain atau pilih kategori yang berbeda.</p>
                <a href="{{ url('/') }}" class="btn btn-primary btn-sm font-weight-bold">Lihat Semua Fasilitas</a>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $buku->links() }}
    </div>
</div>

<!-- Modal Detail Barang -->
<div class="modal fade" id="detailBukuModal" tabindex="-1" role="dialog" aria-labelledby="detailBukuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
            <div class="modal-header bg-light border-bottom">
                <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-box mr-2 text-primary"></i> Detail Informasi Fasilitas</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-4">
                <div class="row align-items-center">
                    <div class="col-lg-5 text-center mb-3 mb-lg-0">
                        <div class="p-3 bg-light rounded border shadow-sm">
                            <img src="{{ asset('storage/cover-buku/book-default-cover.jpg') }}" class="img-fluid rounded" alt="Cover Barang" id="modalGambar" style="max-height: 220px; object-fit: contain;" onerror="this.onerror=null; this.src='{{ asset('storage/cover-buku/book-default-cover.jpg') }}';">
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <span class="badge badge-primary px-3 py-1 mb-2" id="modalKategori"></span>
                        <h4 class="font-weight-bold text-dark mb-3" id="modalJudul"></h4>
                        
                        <dl class="row mb-0" style="font-size: 0.95rem;">
                            <dt class="col-sm-5 text-muted">Lokasi Penyimpanan</dt>
                            <dd class="col-sm-7 font-weight-semibold text-dark" id="modalPenerbit"></dd>

                            <dt class="col-sm-5 text-muted">Tahun Pengadaan</dt>
                            <dd class="col-sm-7 font-weight-semibold text-dark" id="modalTahun"></dd>

                            <dt class="col-sm-5 text-muted">Kode Inventaris</dt>
                            <dd class="col-sm-7 text-monospace font-weight-bold text-primary" id="modalIsbn"></dd>

                            <dt class="col-sm-5 text-muted">Stok Tersedia</dt>
                            <dd class="col-sm-7 font-weight-bold text-success" id="modalStok"></dd>
                        </dl>
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top d-flex justify-content-between">
                <button type="button" class="btn btn-secondary font-weight-bold" data-dismiss="modal">Tutup</button>
                @auth
                    <form action="{{ route('member.tambahKeranjang') }}" method="POST" id="modalFormTambah" class="d-inline">
                        @csrf
                        <input type="hidden" name="id" id="modalInputId" value="">
                        <button type="submit" class="btn btn-success font-weight-bold shadow-sm" id="modalBtnTambah">
                            <i class="fas fa-cart-plus mr-1"></i> Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <button type="button" class="btn btn-success font-weight-bold" onclick="tamuBookingNotice()">
                        <i class="fas fa-cart-plus mr-1"></i> Tambah ke Keranjang
                    </button>
                @endauth
            </div>
        </div>
    </div>
</div>

<!-- Modal Login Member -->
<div class="modal fade" id="loginModal" tabindex="-1" role="dialog" aria-labelledby="loginModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-sign-in-alt text-primary mr-2"></i> Masuk Sebagai Warga</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="{{ route('loginMember') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    <div class="form-group">
                        <label class="font-weight-bold text-muted text-xs text-uppercase">Email Warga</label>
                        <div class="input-group">
                            <input type="email" class="form-control" name="email" placeholder="nama@email.com" required value="warga@example.com">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                            </div>
                        </div>
                    </div>
                    <div class="form-group mb-0">
                        <label class="font-weight-bold text-muted text-xs text-uppercase">Password</label>
                        <div class="input-group">
                            <input type="password" class="form-control" name="password" placeholder="Password" required value="password">
                            <div class="input-group-append">
                                <span class="input-group-text"><i class="fas fa-lock"></i></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top d-flex justify-content-between align-items-center">
                    <span class="text-sm">Belum punya akun? <a href="#" class="font-weight-bold text-primary" onclick="daftarModal()">Daftar di sini</a></span>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4">Masuk</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Daftar Member (AJAX Sesuai Modul) -->
<div class="modal fade" id="daftarMemberModal" tabindex="-1" role="dialog" aria-labelledby="daftarMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 20px;">
            <div class="modal-header border-bottom bg-light">
                <h5 class="modal-title font-weight-bold text-dark"><i class="fas fa-user-plus text-primary mr-2"></i> Pendaftaran Akun Warga Baru</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form id="daftarMemberForm">
                @csrf
                <div class="modal-body p-4">
                    <div class="row">
                        <div class="col-12">
                            <div class="form-group">
                                <label for="reg_nama" class="font-weight-bold text-sm">Nama Lengkap Warga <span class="text-danger">*</span></label>
                                <input type="text" name="nama" class="form-control" id="reg_nama" required>
                                <span class="invalid-feedback d-block" id="err_nama"></span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="reg_email" class="font-weight-bold text-sm">Alamat Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" id="reg_email" required>
                                <span class="invalid-feedback d-block" id="err_email"></span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="reg_alamat" class="font-weight-bold text-sm">Alamat Rumah (RT/RW/No. Rumah) <span class="text-danger">*</span></label>
                                <input type="text" name="alamat" class="form-control" id="reg_alamat" required>
                                <span class="invalid-feedback d-block" id="err_alamat"></span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="reg_password" class="font-weight-bold text-sm">Password (Min. 8 Karakter) <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" id="reg_password" required>
                                <span class="invalid-feedback d-block" id="err_password"></span>
                            </div>
                        </div>
                        <div class="col-md-6 col-12">
                            <div class="form-group">
                                <label for="reg_konfirmasi_password" class="font-weight-bold text-sm">Ulangi Password <span class="text-danger">*</span></label>
                                <input type="password" name="konfirmasi_password" class="form-control" id="reg_konfirmasi_password" required>
                                <span class="invalid-feedback d-block" id="err_konfirmasi_password"></span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top d-flex justify-content-between align-items-center">
                    <span class="text-sm">Sudah punya akun? <a href="#" class="font-weight-bold text-primary" onclick="loginModal()">Login di sini</a></span>
                    <button type="submit" class="btn btn-primary font-weight-bold px-4" id="btnDaftarSubmit">Daftar Akun</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function detailBuku(id) {
    $.ajax({
        url: '{{ url('/detail-buku') }}/' + id,
        dataType: 'json',
        type: 'GET',
        success: function(data) {
            let baseStorage = '{{ asset('storage') }}';
            let imgFile = data.image ? data.image.replace(/^storage\//, '') : 'cover-buku/book-default-cover.jpg';
            let imgSrc = baseStorage + '/' + imgFile;

            $('#modalGambar').attr('src', imgSrc);
            $('#modalJudul').html(data.judul_buku);
            $('#modalKategori').html(data.kategori ? data.kategori.nama_kategori : 'Umum');
            $('#modalPenerbit').html(data.penerbit || '-');
            $('#modalTahun').html(data.tahun_terbit);
            $('#modalIsbn').html(data.isbn || '-');
            $('#modalStok').html(data.stok + ' Unit Tersedia');
            $('#modalInputId').val(data.id);

            if (data.stok > 0) {
                $('#modalBtnTambah').removeClass('d-none');
            } else {
                $('#modalBtnTambah').addClass('d-none');
            }

            $('#detailBukuModal').modal('show');
        },
        error: function() {
            toastr.error('Gagal mengambil data detail barang.');
        }
    });
}

function tamuBookingNotice() {
    toastr.warning('Akses diblokir. Silakan login atau registrasi akun warga terlebih dahulu untuk meminjam fasilitas.');
    loginModal();
}

function daftarModal() {
    $('#loginModal').modal('hide');
    $('#daftarMemberModal').modal('show');
}

function loginModal() {
    $('#daftarMemberModal').modal('hide');
    $('#loginModal').modal('show');
}

$('#daftarMemberForm').on('submit', function(e) {
    e.preventDefault();
    $('.invalid-feedback').empty();
    $('#btnDaftarSubmit').prop('disabled', true).text('Memproses...');

    $.ajax({
        url: "{{ route('registerMember') }}",
        method: "POST",
        data: $(this).serialize(),
        success: function(response) {
            $('#btnDaftarSubmit').prop('disabled', false).text('Daftar Akun');
            if (response.success) {
                toastr.success(response.success);
                $('#daftarMemberModal').modal('hide');
                $('#daftarMemberForm')[0].reset();
                $('#loginModal').modal('show');
            }
        },
        error: function(xhr) {
            $('#btnDaftarSubmit').prop('disabled', false).text('Daftar Akun');
            if (xhr.status === 422) {
                var errors = xhr.responseJSON.errors;
                $.each(errors, function(key, val) {
                    $('#err_' + key).html(val[0]);
                });
            } else {
                toastr.error('Terjadi kesalahan saat mendaftar. Silakan coba lagi.');
            }
        }
    });
});
</script>
@endpush
