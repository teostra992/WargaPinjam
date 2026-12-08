@extends('member.layout.main')
@section('title', 'Keranjang Booking Fasilitas')
@section('content')
<div class="container">
    <div class="card border-0 shadow-sm" style="border-radius: 18px;">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <div>
                <h4 class="font-weight-bold text-dark mb-0"><i class="fas fa-cart-shopping text-primary mr-2"></i> Keranjang Peminjaman Warga</h4>
                <small class="text-muted">Periksa daftar barang yang akan Anda booking sebelum konfirmasi selesai.</small>
            </div>
            <span class="badge badge-primary px-3 py-2 font-weight-bold" style="font-size: 0.9rem;">
                {{ count($data_keranjang) }} / 3 Item Maksimal
            </span>
        </div>

        <div class="card-body p-4">
            <!-- Buttons -->
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <a href="{{ route('member.index') }}" class="btn btn-outline-primary font-weight-bold">
                    <i class="fas fa-plus mr-1"></i> Lanjutkan Pilih Fasilitas
                </a>

                <form action="{{ route('member.simpanBooking') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="id" value="{{ auth()->id() }}">
                    <button type="submit" class="btn btn-success font-weight-bold shadow-sm px-4"
                            onclick="return confirm('Konfirmasi booking barang ini? Anda akan memiliki waktu 1x24 jam untuk mengambil barang di Pos RW.')">
                        <i class="fas fa-check-circle mr-1"></i> Selesaikan Booking Sekarang
                    </button>
                </form>
            </div>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-hover align-middle" id="data-keranjang">
                    <thead>
                        <tr class="bg-light">
                            <th style="width: 40px;">#</th>
                            <th style="width: 70px;" class="text-center">Foto</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Lokasi Simpan</th>
                            <th class="text-center">Stok</th>
                            <th class="text-center" style="width: 80px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data_keranjang as $item)
                        <tr class="{{ $item->buku->stok == 0 ? 'table-danger' : '' }}">
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-center">
                                <img src="{{ asset('storage/' . ($item->buku->image ?? 'cover-buku/book-default-cover.jpg')) }}"
                                     class="rounded border" style="width: 50px; height: 50px; object-fit: cover;" alt="Cover">
                            </td>
                            <td>
                                <strong class="text-dark d-block">{{ $item->buku->judul_buku }}</strong>
                                <small class="text-muted"><i class="fas fa-barcode mr-1"></i> {{ $item->buku->isbn ?? '-' }}</small>
                            </td>
                            <td>
                                <span class="badge badge-light border">{{ $item->buku->kategori->nama_kategori ?? '-' }}</span>
                            </td>
                            <td>{{ $item->buku->penerbit ?: '-' }}</td>
                            <td class="text-center">
                                @if ($item->buku->stok > 0)
                                    <span class="badge badge-success font-weight-bold">{{ $item->buku->stok }} Tersedia</span>
                                @else
                                    <span class="badge badge-danger font-weight-bold">Habis</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <form action="{{ route('member.hapusKeranjang', ['buku' => $item->buku->id, 'user' => Auth::id()]) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus dari keranjang"
                                            onclick="return confirm('Hapus barang ini dari keranjang?')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="alert alert-light border mt-4 text-muted" style="border-radius: 12px; font-size: 0.9rem;">
                <i class="fas fa-lightbulb text-warning mr-2"></i>
                <strong>Aturan Peminjaman:</strong> Setiap warga dapat meminjam / booking maksimal <b>3 barang</b> sekaligus. Setelah booking diselesaikan, harap ambil barang ke Posko RW dalam waktu <b>1x24 jam</b> sebelum otomatis dibatalkan.
            </div>
        </div>
    </div>
</div>
@endsection
