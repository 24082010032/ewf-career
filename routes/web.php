
<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\FotoProfilController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\HrdController;
use App\Http\Controllers\PelamarController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProfilController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// ---------- Halaman yang bisa dibuka siapa saja ----------
Route::get('/', [BerandaController::class, 'publik'])->name('beranda');
Route::get('/tentang', [HalamanController::class, 'tentang'])->name('tentang');
Route::get('/lowongan', [HalamanController::class, 'lowongan'])->name('lowongan');
Route::get('/program-magang', [HalamanController::class, 'magang'])->name('magang');
Route::get('/legalitas', [HalamanController::class, 'legalitas'])->name('legalitas');

// ---------- Halaman yang WAJIB login (semua role) ----------
Route::middleware('auth')->group(function () {
    Route::get('/memuat', fn () => view('splash'))->name('splash');
    Route::get('/beranda', [BerandaController::class, 'utama'])->name('home');

    // Alamat lama bawaan Breeze: diarahkan ke dasbor sesuai role
    Route::get('/dashboard', fn (Request $request) => redirect($request->user()->dashboardUrl()))->name('dashboard');

    // Profil pengguna
    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Foto profil
    Route::post('/profil/foto', [FotoProfilController::class, 'simpan'])->name('profil.foto.simpan');
    Route::delete('/profil/foto', [FotoProfilController::class, 'hapus'])->name('profil.foto.hapus');

    // Bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ---------- Dasbor Pelamar ----------
Route::middleware(['auth', EnsureRole::class . ':pelamar'])->group(function () {
    Route::get('/dasbor', [PelamarController::class, 'dasbor'])->name('pelamar.dasbor');

    Route::get('/lamaran-saya', [PelamarController::class, 'lamaranTerbaru'])->name('pelamar.lamaran');
    Route::get('/lamaran-saya/semua', [PelamarController::class, 'lamaranSemua'])->name('pelamar.lamaran.semua');
    Route::get('/lamaran-saya/{id}', [PelamarController::class, 'lamaranDetail'])
        ->whereNumber('id')
        ->name('pelamar.lamaran.detail');
});

// ---------- Dasbor HRD ----------
Route::middleware(['auth', EnsureRole::class . ':hrd'])->group(function () {
    Route::get('/hrd', [HrdController::class, 'dasbor'])->name('hrd.dasbor');
});

// ---------- Dasbor dan Kelola Admin ----------
Route::middleware(['auth', EnsureRole::class . ':admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dasbor'])->name('admin.dasbor');

    // Kelola seluruh akun
    Route::get('/admin/kelola-akun', [AdminController::class, 'kelolaAkun'])->name('admin.akun');

    // Kelola HRD
    Route::get('/admin/kelola-hrd', [AdminController::class, 'kelolaHrd'])->name('admin.hrd');

    Route::get('/admin/kelola-hrd/tambah', [AdminController::class, 'tambahHrd'])
        ->name('admin.hrd.create');

    Route::post('/admin/kelola-hrd', [AdminController::class, 'simpanHrd'])
        ->name('admin.hrd.store');

    Route::get('/admin/kelola-hrd/{user}/edit', [AdminController::class, 'editHrd'])
        ->whereNumber('user')
        ->name('admin.hrd.edit');

    Route::put('/admin/kelola-hrd/{user}', [AdminController::class, 'updateHrd'])
        ->whereNumber('user')
        ->name('admin.hrd.update');

    Route::patch('/admin/kelola-hrd/{user}/status', [AdminController::class, 'ubahStatusHrd'])
        ->whereNumber('user')
        ->name('admin.hrd.toggle');

    Route::delete('/admin/kelola-hrd/{user}', [AdminController::class, 'hapusHrd'])
        ->whereNumber('user')
        ->name('admin.hrd.destroy');
});

require __DIR__.'/auth.php';
