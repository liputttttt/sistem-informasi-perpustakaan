<?php

use App\Http\Controllers\BukuController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PenerbitController;
use App\Http\Controllers\PengarangController;
use App\Http\Controllers\RakController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PengembalianController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// LOGIN ROUTES
Route::get('login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('login', [LoginController::class, 'login'])->name('login.submit');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
Route::get('/', function () {
    return redirect()->route('login');
});

// ==========================
// AKSES UNTUK SEMUA YANG LOGIN
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/petugas/dashboard', [DashboardController::class, 'petugas'])->name('petugas.dashboard');

    // Laporan
    Route::get('/laporan/buku', [LaporanController::class, 'laporanBuku'])->name('laporan.buku');
    Route::get('/laporan/peminjaman', [LaporanController::class, 'laporanPeminjaman'])->name('laporan.peminjaman');
    Route::get('/laporan/pengembalian', [LaporanController::class, 'laporanPengembalian'])->name('laporan.pengembalian');

    // === AKSES SISWA (untuk admin dan petugas) ===
    Route::get('/siswa', [SiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/tambah', [SiswaController::class, 'create'])->name('siswa.create');
    Route::post('/siswa', [SiswaController::class, 'store'])->name('siswa.store');
    Route::get('/siswa/{id}/cetak', [SiswaController::class, 'cetak'])->name('siswa.print');
    Route::get('/siswa/{nisn}/edit', [SiswaController::class, 'edit'])->name('siswa.edit');
    Route::put('/siswa/{nisn}', [SiswaController::class, 'update'])->name('siswa.update');
    Route::delete('/siswa/{nisn}', [SiswaController::class, 'destroy'])->name('siswa.destroy');

    // === AKSES BUKU (untuk admin dan petugas) ===
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/tambah', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');
});

// ==========================
// KHUSUS ADMIN
// ==========================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/petugas', [UserController::class, 'index'])->name('petugas.index');
    Route::get('/petugas/tambah', [UserController::class, 'create'])->name('petugas.create');
    Route::post('/petugas', [UserController::class, 'store'])->name('petugas.store');
    Route::get('/petugas/{id}/edit', [UserController::class, 'edit'])->name('petugas.edit');
    Route::put('/petugas/{id}', [UserController::class, 'update'])->name('petugas.update');
    Route::delete('/petugas/{id}', [UserController::class, 'destroy'])->name('petugas.destroy');
});

// ==========================
// KHUSUS PETUGAS
// ==========================
Route::middleware(['auth', 'petugas'])->group(function () {

    // Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('/kategori/tambah', [KategoriController::class, 'create'])->name('kategori.create');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('/kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // Pengarang
    Route::get('/pengarang', [PengarangController::class, 'index'])->name('pengarang.index');
    Route::get('/pengarang/tambah', [PengarangController::class, 'create'])->name('pengarang.create');
    Route::post('/pengarang', [PengarangController::class, 'store'])->name('pengarang.store');
    Route::get('/pengarang/edit/{id}', [PengarangController::class, 'edit'])->name('pengarang.edit');
    Route::put('/pengarang/{id}', [PengarangController::class, 'update'])->name('pengarang.update');
    Route::delete('/pengarang/{id}', [PengarangController::class, 'destroy'])->name('pengarang.destroy');

    // Penerbit
    Route::get('/penerbit', [PenerbitController::class, 'index'])->name('penerbit.index');
    Route::get('/penerbit/tambah', [PenerbitController::class, 'create'])->name('penerbit.create');
    Route::post('/penerbit', [PenerbitController::class, 'store'])->name('penerbit.store');
    Route::get('/penerbit/edit/{id}', [PenerbitController::class, 'edit'])->name('penerbit.edit');
    Route::put('/penerbit/{id}', [PenerbitController::class, 'update'])->name('penerbit.update');
    Route::delete('/penerbit/{id}', [PenerbitController::class, 'destroy'])->name('penerbit.destroy');

    // Rak
    Route::get('/rak', [RakController::class, 'index']);
    Route::get('/rak/tambah', [RakController::class, 'create'])->name('rak.create');
    Route::post('/rak', [RakController::class, 'store']);
    Route::get('/rak/edit/{id}', [RakController::class, 'edit']);
    Route::put('/rak/{id}', [RakController::class, 'update']);
    Route::delete('/rak/{id}', [RakController::class, 'destroy']);

    // Peminjaman
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::post('/peminjaman/select-siswa/{nisn}', [PeminjamanController::class, 'selectSiswa'])->name('peminjaman.selectSiswa');
    Route::get('/peminjaman/{kd_peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
    Route::get('/peminjaman/data', [PeminjamanController::class, 'data'])->name('peminjaman.data');
    Route::put('/peminjaman/{kd_peminjaman}', [PeminjamanController::class, 'update'])->name('peminjaman.update');
    Route::delete('/peminjaman/{kd_peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    Route::post('/peminjaman/perpanjang/{kd_peminjaman}', [PeminjamanController::class, 'perpanjang'])->name('peminjaman.perpanjang');

    // Pengembalian
    Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
    Route::get('/pengembalian/create', [PengembalianController::class, 'create'])->name('pengembalian.create');
    Route::post('/pengembalian', [PengembalianController::class, 'store'])->name('pengembalian.store');
    Route::delete('/pengembalian/{kd_pengembalian}', [PengembalianController::class, 'destroy'])->name('pengembalian.destroy');
});

// ==========================
// Reset Password Manual
// ==========================
Route::get('/reset-password', function () {
    $user = \App\Models\User::where('username', 'admin')->first(); // Ganti username jika perlu
    if (!$user) return 'User tidak ditemukan';

    $user->password = Hash::make('admin123'); // Ganti password sesuai kebutuhan
    $user->save();
    return 'Password berhasil direset!';
});
