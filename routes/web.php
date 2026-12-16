<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\FotoProfilController;
use App\Http\Controllers\HalamanController;
use App\Http\Controllers\HrdController;
use App\Http\Controllers\PelamarController;
use App\Http\Controllers\PengajuanLamaranController;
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

    Route::get('/dashboard', fn (Request $request) => redirect($request->user()->dashboardUrl()))->name('dashboard');

    Route::get('/profil', [ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    Route::post('/profil/foto', [FotoProfilController::class, 'simpan'])->name('profil.foto.simpan');
    Route::delete('/profil/foto', [FotoProfilController::class, 'hapus'])->name('profil.foto.hapus');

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

    // Pengajuan Lamaran
    Route::get('/lowongan/{id}/lamar', [PengajuanLamaranController::class, 'create'])
        ->whereNumber('id')
        ->name('pelamar.lamaran.create');

    Route::post('/lowongan/{id}/lamar', [PengajuanLamaranController::class, 'store'])
        ->whereNumber('id')
        ->name('pelamar.lamaran.store');
});

// ---------- Dasbor HRD ----------
Route::middleware(['auth', EnsureRole::class . ':hrd'])->group(function () {
    Route::get('/hrd', [HrdController::class, 'dasbor'])
        ->name('hrd.dasbor');

    // Data Pelamar
    Route::get('/hrd/data-pelamar', [HrdController::class, 'dataPelamar'])
        ->name('hrd.pelamar');

    // Detail Pelamar
    Route::get('/hrd/data-pelamar/{id}', [HrdController::class, 'detailPelamar'])
        ->whereNumber('id')
        ->name('hrd.pelamar.detail');

    // Simpan Evaluasi HRD
    Route::put('/hrd/data-pelamar/{id}/evaluasi', [HrdController::class, 'simpanEvaluasi'])
        ->whereNumber('id')
        ->name('hrd.pelamar.evaluasi');

    // Seleksi & Status
    Route::get('/hrd/seleksi', [HrdController::class, 'seleksi'])
        ->name('hrd.seleksi');

    Route::put('/hrd/seleksi/{id}', [HrdController::class, 'ubahStatus'])
        ->whereNumber('id')
        ->name('hrd.seleksi.ubah');

    Route::post('/hrd/seleksi/{id}/jadwal', [HrdController::class, 'jadwalWawancara'])
        ->whereNumber('id')
        ->name('hrd.seleksi.jadwal');

    // Pengumuman
    Route::get('/hrd/pengumuman', [HrdController::class, 'pengumuman'])
        ->name('hrd.pengumuman');

    Route::post('/hrd/pengumuman', [HrdController::class, 'kirimPengumuman'])
        ->name('hrd.pengumuman.kirim');

    // Daftar Dokumen Pelamar
    Route::get('/hrd/dokumen', [HrdController::class, 'dataDokumen'])
        ->name('hrd.dokumen');

    // Lihat Dokumen Pelamar
    Route::get('/hrd/dokumen/{id}', [HrdController::class, 'lihatDokumen'])
        ->whereNumber('id')
        ->name('hrd.dokumen.lihat');

    // Monitoring Lowongan Kerja
    Route::get('/hrd/lowongan-kerja', [HrdController::class, 'lowonganKerja'])
        ->name('hrd.lowongan');

    // Monitoring Program Magang
    Route::get('/hrd/program-magang', [HrdController::class, 'programMagang'])
        ->name('hrd.magang');
});

// ---------- Dasbor dan Kelola Admin ----------
Route::middleware(['auth', EnsureRole::class . ':admin'])->group(function () {
    Route::get('/admin', [AdminController::class, 'dasbor'])->name('admin.dasbor');

    // Kelola seluruh akun
    Route::get('/admin/kelola-akun', [AdminController::class, 'kelolaAkun'])
        ->name('admin.akun');

    Route::get('/admin/kelola-akun/{user}/edit', [AdminController::class, 'editAkun'])
        ->whereNumber('user')
        ->name('admin.akun.edit');

    Route::put('/admin/kelola-akun/{user}', [AdminController::class, 'updateAkun'])
        ->name('admin.akun.update');

    Route::patch('/admin/kelola-akun/{user}/status', [AdminController::class, 'ubahStatusAkun'])
        ->name('admin.akun.toggle');

    Route::delete('/admin/kelola-akun/{user}', [AdminController::class, 'hapusAkun'])
        ->name('admin.akun.destroy');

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
        ->name('admin.hrd.update');

    Route::patch('/admin/kelola-hrd/{user}/status', [AdminController::class, 'ubahStatusHrd'])
        ->name('admin.hrd.toggle');

    Route::delete('/admin/kelola-hrd/{user}', [AdminController::class, 'hapusHrd'])
        ->name('admin.hrd.destroy');

    // Monitoring Pekerjaan
    Route::get('/admin/monitoring-pekerjaan', [AdminController::class, 'monitoringPekerjaan'])
        ->name('admin.pekerjaan');

    Route::get('/admin/monitoring-pekerjaan/tambah', [AdminController::class, 'tambahPekerjaan'])
        ->name('admin.pekerjaan.create');

    Route::post('/admin/monitoring-pekerjaan', [AdminController::class, 'simpanPekerjaan'])
        ->name('admin.pekerjaan.store');

    Route::get('/admin/monitoring-pekerjaan/{lowongan}/edit', [AdminController::class, 'editPekerjaan'])
        ->whereNumber('lowongan')
        ->name('admin.pekerjaan.edit');

    Route::put('/admin/monitoring-pekerjaan/{lowongan}', [AdminController::class, 'updatePekerjaan'])
        ->name('admin.pekerjaan.update');

    Route::patch('/admin/monitoring-pekerjaan/{lowongan}/status', [AdminController::class, 'ubahStatusPekerjaan'])
        ->name('admin.pekerjaan.toggle');

    Route::delete('/admin/monitoring-pekerjaan/{lowongan}', [AdminController::class, 'hapusPekerjaan'])
        ->name('admin.pekerjaan.destroy');

    Route::get('/admin/monitoring-pekerjaan/{lowongan}', [AdminController::class, 'detailPekerjaan'])
        ->whereNumber('lowongan')
        ->name('admin.pekerjaan.detail');

    // PROGRAM MAGANG
    Route::get('/admin/program-magang', [AdminController::class, 'monitoringMagang'])
        ->name('admin.magang');

    Route::get('/admin/program-magang/tambah', [AdminController::class, 'tambahMagang'])
        ->name('admin.magang.create');

    Route::post('/admin/program-magang', [AdminController::class, 'simpanMagang'])
        ->name('admin.magang.store');

    Route::get('/admin/program-magang/{lowongan}/edit', [AdminController::class, 'editMagang'])
        ->whereNumber('lowongan')
        ->name('admin.magang.edit');

    Route::put('/admin/program-magang/{lowongan}', [AdminController::class, 'updateMagang'])
        ->name('admin.magang.update');

    Route::patch('/admin/program-magang/{lowongan}/status', [AdminController::class, 'ubahStatusMagang'])
        ->name('admin.magang.toggle');

    Route::delete('/admin/program-magang/{lowongan}', [AdminController::class, 'hapusMagang'])
        ->name('admin.magang.destroy');

    // MONITORING PELAMAR
    Route::get('/admin/monitoring-pelamar', [AdminController::class, 'monitoringPelamar'])
        ->name('admin.pelamar');

    // LAPORAN TAHUNAN
    Route::get('/admin/laporan', [AdminController::class, 'laporan'])
        ->name('admin.laporan');

    Route::get('/admin/laporan/export', [AdminController::class, 'exportLaporan'])
        ->name('admin.laporan.export');
});

require __DIR__.'/auth.php';

// Template surat lamaran & surat penerimaan
Route::view('/template-surat-lamaran', 'surat.lamaran')->name('surat.lamaran');

Route::get('/surat-penerimaan/{id}', function (int $id) {
    $lamaran = \App\Models\Lamaran::with(['user', 'lowongan'])
        ->where('user_id', auth()->id())
        ->where('status', 'diterima')
        ->findOrFail($id);

    return view('surat.penerimaan', compact('lamaran'));
})->middleware('auth')->whereNumber('id')->name('surat.penerimaan');

// Notifikasi (pelamar & HRD)
Route::get('/notifikasi', function () {
    $daftar = auth()->user()->notifikasi()->latest()->paginate(15);
    auth()->user()->notifikasi()->whereIn('id', $daftar->pluck('id'))->update(['sudah_baca' => true]);

    return view('notifikasi', compact('daftar'));
})->middleware('auth')->name('notifikasi');

// Info dari admin ke HRD
Route::middleware(['auth', \App\Http\Middleware\EnsureRole::class . ':admin'])->group(function () {
    Route::view('/admin/info-hrd', 'dasbor.admin.info')->name('admin.info');

    Route::post('/admin/info-hrd', function (\Illuminate\Http\Request $request) {
        $data = $request->validate(['judul' => 'required|string|max:150', 'isi' => 'required|string|max:2000']);

        foreach (\App\Models\User::where('role', 'hrd')->pluck('id') as $id) {
            \App\Models\Notifikasi::create($data + ['user_id' => $id]);
        }

        return back()->with('success', 'Info terkirim ke HRD.');
    })->name('admin.info.kirim');
});
