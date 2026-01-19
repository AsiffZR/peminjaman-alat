<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dashboard\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Petugas\PeminjamanController;
use App\Http\Controllers\Petugas\PengembalianController;
use App\Http\Controllers\Petugas\LaporanController;
use App\Http\Controllers\Peminjam\DaftarAlatController;
use App\Http\Controllers\Peminjam\AjukanPeminjamanController;
use Illuminate\Support\Facades\Route;

// Public Routes
Route::get('/', function () {
    if (Auth::check()) {
        // Redirect berdasarkan role
        if (Auth::user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif (Auth::user()->isPetugas()) {
            return redirect()->route('petugas.dashboard');
        } else {
            return redirect()->route('peminjam.dashboard');
        }
    }
    return redirect()->route('login');
})->name('home');

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login')->middleware('guest');
Route::post('/login', [LoginController::class, 'login'])->middleware('guest');
Route::get('/register', [LoginController::class, 'register'])->name('register')->middleware('guest');
Route::post('/register', [LoginController::class, 'storeRegister'])->middleware('guest');

// Authenticated Routes
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::prefix('admin')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');
    
    Route::resource('users', UserController::class, ['as' => 'admin']);
    Route::resource('kategoris', KategoriController::class, ['as' => 'admin']);
    Route::resource('alats', AlatController::class, ['as' => 'admin']);
});

// Petugas Routes
Route::prefix('petugas')->middleware(['auth', 'petugas'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'petugasDashboard'])->name('petugas.dashboard');
    
    Route::resource('peminjamans', PeminjamanController::class, ['as' => 'petugas']);
    Route::post('peminjamans/{peminjaman}/approve', [PeminjamanController::class, 'approve'])->name('petugas.peminjamans.approve');
    Route::post('peminjamans/{peminjaman}/reject', [PeminjamanController::class, 'reject'])->name('petugas.peminjamans.reject');
    
    Route::resource('pengembalians', PengembalianController::class, ['as' => 'petugas']);
    
    Route::get('/laporan', [LaporanController::class, 'index'])->name('petugas.laporan.index');
    Route::get('/laporan/peminjaman', [LaporanController::class, 'peminjaman'])->name('petugas.laporan.peminjaman');
    Route::get('/laporan/pengembalian', [LaporanController::class, 'pengembalian'])->name('petugas.laporan.pengembalian');
    Route::get('/laporan/cetak-peminjaman', [LaporanController::class, 'cetakPeminjaman'])->name('petugas.laporan.cetak-peminjaman');
    Route::get('/laporan/cetak-pengembalian', [LaporanController::class, 'cetakPengembalian'])->name('petugas.laporan.cetak-pengembalian');
});

// Peminjam Routes
Route::prefix('peminjam')->middleware(['auth', 'peminjam'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'peminjamDashboard'])->name('peminjam.dashboard');
    
    Route::get('/alats', [DaftarAlatController::class, 'index'])->name('peminjam.alats.index');
    Route::get('/alats/{alat}', [DaftarAlatController::class, 'show'])->name('peminjam.alats.show');
    
    Route::get('peminjamans/{alat}/create', [AjukanPeminjamanController::class, 'create'])->name('peminjam.peminjamans.create');
    Route::resource('peminjamans', AjukanPeminjamanController::class, ['as' => 'peminjam', 'only' => ['index', 'create', 'store', 'show', 'destroy']]);
});
