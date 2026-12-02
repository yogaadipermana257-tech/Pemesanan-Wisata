<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PemesananController;
use App\Http\Controllers\AdminTampilanController;
use App\Http\Controllers\AdminPaketController;
use App\Http\Controllers\AdminDestinasiController;

// ---------- Halaman publik ----------
Route::get('/', [WisataController::class, 'beranda'])->name('beranda');
Route::get('/paket-wisata', [WisataController::class, 'paket'])->name('paket.index');
Route::get('/paket-wisata/{id}', [WisataController::class, 'detail'])->name('paket.detail');

// ---------- Autentikasi ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ---------- Pelanggan (harus login) ----------
Route::middleware('login')->group(function () {
    Route::get('/pemesanan/{id_paket}', [PemesananController::class, 'form'])->name('pemesanan');
    Route::post('/pemesanan', [PemesananController::class, 'simpan'])->name('pemesanan.simpan');
    Route::get('/pembayaran/{id}', [PemesananController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran/{id}', [PemesananController::class, 'simpanPembayaran'])->name('pembayaran.simpan');
    Route::get('/riwayat-pemesanan', [PemesananController::class, 'riwayat'])->name('riwayat');
    Route::get('/status-pemesanan/{id?}', [PemesananController::class, 'status'])->name('status');
});

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware('login:admin')->group(function () {
    Route::get('/dashboard', [AdminTampilanController::class, 'dashboard'])->name('dashboard');

    // Paket wisata (CRUD)
    Route::get('/paket-wisata', [AdminPaketController::class, 'index'])->name('paket');
    Route::get('/paket-wisata/tambah', [AdminPaketController::class, 'create'])->name('paket.create');
    Route::post('/paket-wisata', [AdminPaketController::class, 'store'])->name('paket.store');
    Route::get('/paket-wisata/{id}/edit', [AdminPaketController::class, 'edit'])->name('paket.edit');
    Route::put('/paket-wisata/{id}', [AdminPaketController::class, 'update'])->name('paket.update');
    Route::delete('/paket-wisata/{id}', [AdminPaketController::class, 'destroy'])->name('paket.destroy');

    // Destinasi (CRUD)
    Route::get('/destinasi', [AdminDestinasiController::class, 'index'])->name('destinasi');
    Route::get('/destinasi/tambah', [AdminDestinasiController::class, 'create'])->name('destinasi.create');
    Route::post('/destinasi', [AdminDestinasiController::class, 'store'])->name('destinasi.store');
    Route::get('/destinasi/{id}/edit', [AdminDestinasiController::class, 'edit'])->name('destinasi.edit');
    Route::put('/destinasi/{id}', [AdminDestinasiController::class, 'update'])->name('destinasi.update');
    Route::delete('/destinasi/{id}', [AdminDestinasiController::class, 'destroy'])->name('destinasi.destroy');

    Route::get('/pelanggan', [AdminTampilanController::class, 'pelanggan'])->name('pelanggan');

    Route::get('/pemesanan', [AdminTampilanController::class, 'pemesanan'])->name('pemesanan');
    Route::put('/pemesanan/{id}/status', [AdminTampilanController::class, 'ubahStatus'])->name('pemesanan.status');

    Route::get('/pembayaran', [AdminTampilanController::class, 'pembayaran'])->name('pembayaran');
    Route::post('/pembayaran/{id}/konfirmasi', [AdminTampilanController::class, 'konfirmasi'])->name('pembayaran.konfirmasi');
    Route::post('/pembayaran/{id}/tolak', [AdminTampilanController::class, 'tolak'])->name('pembayaran.tolak');

    Route::get('/laporan', [AdminTampilanController::class, 'laporan'])->name('laporan');
});
