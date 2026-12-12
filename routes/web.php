<?php

use Illuminate\Support\Facades\Route;

// ==========================================
// 1. CONTROLLER UMUM
// ==========================================
use App\Http\Controllers\controllerUmum\HomeController;
use App\Http\Controllers\controllerUmum\AuthController;
use App\Http\Controllers\controllerUmum\ProfileController;
use App\Http\Controllers\controllerUmum\ContactController;


// ==========================================
// 2. CONTROLLER USER
// ==========================================
use App\Http\Controllers\controllerUser\LokasiController;
use App\Http\Controllers\controllerUser\ReservasiController;
use App\Http\Controllers\controllerUser\PembayaranController;
use App\Http\Controllers\controllerUser\PemesananController as UserPemesananController;
use App\Http\Controllers\controllerUser\CheckInController as UserCheckInController;
use App\Http\Controllers\controllerUser\CheckOutController as UserCheckOutController;


// ==========================================
// 3. CONTROLLER ADMIN
// ==========================================
use App\Http\Controllers\controllerAdmin\DashboardController;
use App\Http\Controllers\controllerAdmin\LokasiController as AdminLokasiController;
use App\Http\Controllers\controllerAdmin\KategoriController;
use App\Http\Controllers\controllerAdmin\PenggunaController;
use App\Http\Controllers\controllerAdmin\PemesananController as AdminPemesananController;
use App\Http\Controllers\controllerAdmin\TransaksiController;
use App\Http\Controllers\controllerAdmin\CheckInController as AdminCheckInController;
use App\Http\Controllers\controllerAdmin\CheckOutController as AdminCheckOutController;
use App\Http\Controllers\controllerAdmin\SlotController;
use App\Http\Controllers\controllerAdmin\ProfilController;


// ==================================================
// A. ROUTE PUBLIK
// ==================================================

// 1. BERANDA
Route::get('/', [HomeController::class, 'beranda'])
    ->name('user.beranda');

// 2. LOKASI CAMPSITE
Route::get('/lokasi', [LokasiController::class, 'index'])
    ->name('user.lokasi.index');

Route::get('/lokasi/cari', [LokasiController::class, 'cari'])
    ->name('user.lokasi.cari');

Route::get('/lokasi/{id}', [LokasiController::class, 'show'])
    ->name('user.lokasi.show');

// 3. KONTAK
Route::get('/kontak', [ContactController::class, 'index'])
    ->name('user.contact.index');

Route::post('/kontak/kirim', [ContactController::class, 'kirimPesan'])
    ->name('user.contact.kirim');


// ==================================================
// B. ROUTE AUTENTIKASI
// ==================================================

// LOGIN
Route::get('/login', [AuthController::class, 'login'])
    ->name('login');

Route::post('/login', [AuthController::class, 'prosesLogin'])
    ->name('login.proses');

// REGISTER
Route::get('/register', [AuthController::class, 'register'])
    ->name('register');

Route::post('/register', [AuthController::class, 'prosesRegister'])
    ->name('register.proses');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->name('logout');


// ==================================================
// C. ROUTE USER (WAJIB LOGIN)
// ==================================================

Route::middleware('auth')->group(function () {

    // 1. RESERVASI
    Route::get('/reservasi/konfirmasi/{id?}', [ReservasiController::class, 'konfirmasi'])
        ->name('user.reservasi.konfirmasi');

    Route::get('/reservasi/{id?}', [ReservasiController::class, 'create'])
        ->name('user.reservasi.create');

    Route::post('/reservasi', [ReservasiController::class, 'store'])
        ->name('user.reservasi.store');

    Route::post('/reservasi/{id}/batal', [ReservasiController::class, 'batal'])
        ->name('user.reservasi.batal');


    // 2. PEMBAYARAN
    Route::get('/pembayaran/status/{id?}', [PembayaranController::class, 'status'])
        ->name('user.pembayaran.status');

    Route::get('/pembayaran/{id?}', [PembayaranController::class, 'create'])
        ->name('user.pembayaran.create');

    Route::post('/pembayaran', [PembayaranController::class, 'store'])
        ->name('user.pembayaran.store');


    // 3. RIWAYAT PEMESANAN
    Route::get('/pemesanan', [UserPemesananController::class, 'index'])
        ->name('user.pemesanan.index');

    Route::get('/pemesanan/{id}', [UserPemesananController::class, 'show'])
        ->name('user.pemesanan.show');


    // 4. CHECK-IN
    Route::get('/checkin', [UserCheckInController::class, 'index'])
        ->name('user.checkin.index');

    Route::get('/checkin/{id}', [UserCheckInController::class, 'detail'])
        ->name('user.checkin.detail');

    Route::post('/checkin/{id}/konfirmasi', [UserCheckInController::class, 'konfirmasi'])
        ->name('user.checkin.konfirmasi');


    // 5. CHECK-OUT
    Route::get('/checkout', [UserCheckOutController::class, 'index'])
        ->name('user.checkout.index');

    Route::get('/checkout/{id}', [UserCheckOutController::class, 'detail'])
        ->name('user.checkout.detail');

    Route::post('/checkout/ajukan', [UserCheckOutController::class, 'ajukan'])
        ->name('user.checkout.ajukan');


    // 6. PROFIL
    Route::get('/profil', [ProfileController::class, 'index'])
        ->name('user.profil.index');

    Route::get('/profil/edit', [ProfileController::class, 'edit'])
        ->name('user.profil.edit');

    Route::put('/profil/update', [ProfileController::class, 'update'])
        ->name('user.profil.update');
});


// ==================================================
// D. ROUTE ADMIN (WAJIB LOGIN DAN ROLE ADMIN)
// ==================================================

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    // 1. DASHBOARD
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // 2. LOKASI CAMPSITE
    Route::get('/lokasi', [AdminLokasiController::class, 'index'])
        ->name('lokasi.index');

    Route::get('/lokasi/search', [AdminLokasiController::class, 'search'])
        ->name('lokasi.search');

    Route::get('/lokasi/create', [AdminLokasiController::class, 'create'])
        ->name('lokasi.create');

    Route::post('/lokasi', [AdminLokasiController::class, 'store'])
        ->name('lokasi.store');

    // DETAIL LOKASI
    Route::get('/lokasi/{id}', [AdminLokasiController::class, 'show'])
        ->name('lokasi.show');

    // EDIT LOKASI
    Route::get('/lokasi/{id}/edit', [AdminLokasiController::class, 'edit'])
        ->name('lokasi.edit');

    Route::put('/lokasi/{id}', [AdminLokasiController::class, 'update'])
        ->name('lokasi.update');

    Route::delete('/lokasi/{id}', [AdminLokasiController::class, 'destroy'])
        ->name('lokasi.destroy');


    // 3. KATEGORI
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->name('kategori.index');

    Route::get('/kategori/create', [KategoriController::class, 'create'])
        ->name('kategori.create');

    Route::post('/kategori', [KategoriController::class, 'store'])
        ->name('kategori.store');

    Route::get('/kategori/{id}/edit', [KategoriController::class, 'edit'])
        ->name('kategori.edit');

    Route::put('/kategori/{id}', [KategoriController::class, 'update'])
        ->name('kategori.update');

    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])
        ->name('kategori.destroy');


    // 4. PENGGUNA
    Route::get('/pengguna', [PenggunaController::class, 'index'])
        ->name('pengguna.index');

    Route::get('/pengguna/{id}', [PenggunaController::class, 'show'])
        ->name('pengguna.show');

    Route::get('/pengguna/{id}/edit', [PenggunaController::class, 'edit'])
        ->name('pengguna.edit');

    Route::put('/pengguna/{id}', [PenggunaController::class, 'update'])
        ->name('pengguna.update');

    Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])
        ->name('pengguna.destroy');


    // 5. PEMESANAN
    Route::get('/pemesanan', [AdminPemesananController::class, 'index'])
        ->name('pemesanan.index');

    Route::get('/pemesanan/{id}', [AdminPemesananController::class, 'show'])
        ->name('pemesanan.show');

    Route::post('/pemesanan/{id}/konfirmasi', [AdminPemesananController::class, 'konfirmasi'])
        ->name('pemesanan.konfirmasi');

    Route::post('/pemesanan/{id}/tolak', [AdminPemesananController::class, 'tolak'])
        ->name('pemesanan.tolak');


    // 6. TRANSAKSI
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');

    Route::get('/transaksi/{id}/bukti', [TransaksiController::class, 'bukti'])
        ->name('transaksi.bukti');

    Route::get('/transaksi/{id}', [TransaksiController::class, 'show'])
        ->name('transaksi.show');

    Route::post('/transaksi/{id}/verifikasi', [TransaksiController::class, 'verifikasi'])
        ->name('transaksi.verifikasi');

    Route::post('/transaksi/{id}/tolak', [TransaksiController::class, 'tolak'])
        ->name('transaksi.tolak');


    // 7. CHECK-IN
    Route::get('/checkin', [AdminCheckInController::class, 'index'])
        ->name('checkin.index');

    Route::get('/checkin/{id}', [AdminCheckInController::class, 'show'])
        ->name('checkin.show');

    Route::post('/checkin/{id}/konfirmasi', [AdminCheckInController::class, 'konfirmasi'])
        ->name('checkin.konfirmasi');


    // 8. CHECK-OUT
    Route::get('/checkout', [AdminCheckOutController::class, 'index'])
        ->name('checkout.index');

    Route::get('/checkout/{id}', [AdminCheckOutController::class, 'show'])
        ->name('checkout.show');

    Route::post('/checkout/{id}/konfirmasi', [AdminCheckOutController::class, 'konfirmasi'])
        ->name('checkout.konfirmasi');


    // 9. SLOT KETERSEDIAAN
    Route::get('/slot', [SlotController::class, 'index'])
        ->name('slot.index');

    Route::post('/slot', [SlotController::class, 'simpan'])
        ->name('slot.simpan');


    // 10. PROFIL ADMIN
    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil.index');

    Route::get('/profil/edit', [ProfilController::class, 'edit'])
        ->name('profil.edit');

    Route::put('/profil/update', [ProfilController::class, 'update'])
        ->name('profil.update');
});
