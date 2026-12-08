<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\Member\MemberController;
use App\Http\Controllers\Member\TempController;
use App\Http\Controllers\Member\BookingController as MemberBookingController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\PinjamController;

/*
|--------------------------------------------------------------------------
| Web Routes - WargaPinjam (Sesuai Modul Praktikum Web Programming)
|--------------------------------------------------------------------------
*/

// Halaman Utama & Katalog Barang (Bisa diakses Pengunjung, diarahkan ke Dashboard jika Admin)
Route::get('/', [MemberController::class, 'index'])->name('member.index')->middleware('isMember');
Route::get('/detail-buku/{buku}', [MemberController::class, 'detailBuku'])->name('member.detailBuku');

// Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/register-member', [AuthController::class, 'registerMember'])->name('registerMember');
    Route::post('/login-member', [AuthController::class, 'loginMember'])->name('loginMember');
});

// Autentikasi Universal (Logout)
Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');
});

// Area Warga / Member
Route::middleware(['auth', 'isMember'])->prefix('member')->name('member.')->group(function () {
    // Profil & Password
    Route::get('/profil', [MemberController::class, 'tampilProfil'])->name('profil');
    Route::put('/profil', [MemberController::class, 'updateProfil']);
    Route::get('/ganti-password', [MemberController::class, 'tampilGantiPassword'])->name('ganti-password');
    Route::put('/ganti-password', [MemberController::class, 'updateGantiPassword']);

    // Keranjang Booking (Temp)
    Route::post('/tambah-ke-keranjang', [TempController::class, 'tambahKeranjang'])->name('tambahKeranjang');
    Route::get('/data-keranjang/{user}', [TempController::class, 'dataKeranjang'])->name('dataKeranjang');
    Route::delete('/hapus-keranjang/{buku}/{user}', [TempController::class, 'hapusKeranjang'])->name('hapusKeranjang');
    Route::post('/simpan-booking', [TempController::class, 'simpanBooking'])->name('simpanBooking');

    // Transaksi Booking & Cetak PDF
    Route::get('/data-booking/{user}', [MemberBookingController::class, 'dataBooking'])->name('dataBooking');
    Route::get('/booking-pdf/{user}', [MemberBookingController::class, 'bookingPdf'])->name('bookingPdf');

    // Status & Riwayat Peminjaman Warga
    Route::get('/sedang-pinjam/{user}', [PinjamController::class, 'sedangPinjam'])->name('sedangPinjam');
    Route::get('/riwayat-pinjam/{user}', [PinjamController::class, 'riwayatPinjam'])->name('riwayatPinjam');
});

// Area Administrator / Petugas RT/RW
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    // Dashboard & Profil Admin
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profil', [DashboardController::class, 'tampilProfil'])->name('profil');
    Route::put('/profil', [DashboardController::class, 'updateProfil']);
    Route::get('/ganti-password', [DashboardController::class, 'tampilGantiPassword'])->name('ganti-password');
    Route::match(['post', 'put'], '/ganti-password', [DashboardController::class, 'updateGantiPassword']);

    // Master Data
    Route::prefix('master')->name('master.')->group(function () {
        Route::resource('user', UserController::class);
        Route::put('user/reset-password/{user}', [UserController::class, 'resetPassword'])->name('user.resetPassword');
        Route::resource('kategori', KategoriController::class);
        Route::get('barang-generate-kode', [BukuController::class, 'generateKodeAjax'])->name('barang.generateKode');
        Route::resource('barang', BukuController::class)->parameters(['barang' => 'buku'])->names('buku');
        Route::resource('buku', BukuController::class);
    });

    // Transaksi
    Route::prefix('transaksi')->name('transaksi.')->group(function () {
        Route::resource('booking', BookingController::class);
        Route::resource('peminjaman', PinjamController::class);
        Route::get('pengembalian', [PinjamController::class, 'pengembalian_index'])->name('peminjaman.pengembalian');

        // Data AJAX, Export & Aksi Pengembalian
        Route::get('transaksi/peminjaman/data', [PinjamController::class, 'getData'])->name('peminjaman.data');
        Route::get('export-pdf-pinjam', [PinjamController::class, 'exportPdfPinjam'])->name('pinjam.exportPdfPinjam');
        Route::get('export-excel-pinjam', [PinjamController::class, 'exportExcelPinjam'])->name('pinjam.exportExcelPinjam');
        Route::match(['put', 'post'], 'pinjam/kembalikanBuku/{no_pinjam}/{id_buku}', [PinjamController::class, 'kembalikanBuku'])->name('pinjam.kembalikanBuku');
    });
});
