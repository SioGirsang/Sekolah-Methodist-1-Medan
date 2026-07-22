<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\SatgasController;
use App\Http\Controllers\PelaporController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;
use App\Http\Controllers\User\BeritaController as UserBeritaController;
use App\Http\Controllers\Admin\KeputusanController;
use App\Http\Controllers\Satgas\PenangananController;
use App\Http\Controllers\Admin\SatgasController as AdminSatgasController;
use App\Http\Controllers\SekolahController;

// === WEB SEKOLAH METHODIST ===
Route::get('/', [SekolahController::class, 'beranda'])->name('sekolah.beranda');
Route::get('/sekolah/berita', [SekolahController::class, 'index'])->name('sekolah.berita.index');
Route::get('/sekolah/berita/{slug}', [SekolahController::class, 'show'])->name('sekolah.berita.show');
Route::get('/sekolah/tentang', function () {
    return view('sekolah.tentang');
})->name('sekolah.tentang');

Route::get('/sekolah/program/{jenjang?}', function ($jenjang = 'sma') {
    $periode = request('periode', '2025-2026');
    return view('sekolah.program', compact('jenjang', 'periode'));
})->name('sekolah.program');

// === SATGAS PPK METHODIST ===
Route::get('/satgas-ppk', [UserBeritaController::class, 'beranda'])->name('satgas-ppk.beranda');

// === EXISTING ROUTES (tidak berubah) ===
Route::get('/berita', [UserBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [UserBeritaController::class, 'show'])->name('berita.show');
Route::get('/about', function () {
    return view('user.about');
})->name('about');
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');


Route::get('/satgas/register', [SatgasController::class, 'registerForm'])->name('satgas.register');
Route::post('/satgas/register', [SatgasController::class, 'registerStore'])->name('satgas.register.store');

require __DIR__ . '/auth.php';

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/lapor', function () {
        return view('user.lapor');
    })->name('user.lapor');
    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    Route::get('/pelapor/dashboard', [PelaporController::class, 'dashboard'])
        ->name('pelapor.dashboard');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    Route::get('/aduan', [PengaduanController::class, 'index'])->name('aduan');
    Route::get('/aduan/{id}', [PengaduanController::class, 'show'])->name('aduan.detail');
    Route::post('/aduan/{id}', [PengaduanController::class, 'update'])->name('aduan.update');
    Route::get('/aduan/{id}/pilih-satgas', [PengaduanController::class, 'pilihSatgas'])->name('aduan.pilihSatgas');
    Route::post('/aduan/{id}/pilih-satgas', [PengaduanController::class, 'assignSatgas'])->name('aduan.assignSatgas');

    Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [AdminBeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{berita}/edit', [AdminBeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{berita}', [AdminBeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{berita}', [AdminBeritaController::class, 'destroy'])->name('berita.destroy');

    Route::get('/keputusan', [KeputusanController::class, 'index'])->name('keputusan.index');
    Route::get('/keputusan/{id_pengaduan}/create', [KeputusanController::class, 'create'])->name('keputusan.create');
    Route::post('/keputusan/store', [KeputusanController::class, 'store'])->name('keputusan.store');

    Route::get('/laporan', [KeputusanController::class, 'index'])->name('laporan');

    Route::get('/pengajuan', [PengaduanController::class, 'pengajuanSatgas'])->name('pengajuan');
    Route::post('/pengajuan/{id}/approve', [PengaduanController::class, 'approveSatgas'])->name('pengajuan.approve');
    Route::post('/pengajuan/{id}/reject', [PengaduanController::class, 'rejectSatgas'])->name('pengajuan.reject');
    Route::resource('satgas', AdminSatgasController::class);
    Route::get('keputusan/{id_pengaduan}/show', [KeputusanController::class, 'show'])->name('keputusan.show');
    Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');
});

Route::prefix('satgas')->name('satgas.')->middleware(['auth', 'role:satgas'])->group(function () {
    Route::get('/daftar', [SatgasController::class, 'daftar'])->name('daftar');
    Route::get('/dashboard', [SatgasController::class, 'index'])->name('dashboard');
    Route::get('/terima/{id}', [SatgasController::class, 'terima'])->name('terima');
    Route::get('/tolak/{id}', [SatgasController::class, 'tolak'])->name('tolak');
    Route::get('/jadwal', [SatgasController::class, 'jadwal'])->name('jadwal');
    Route::get('/jadwal/{id}', [SatgasController::class, 'formJadwal'])->name('jadwal.form');
    Route::post('/jadwal/{id}', [SatgasController::class, 'simpanJadwal'])->name('jadwal.simpan');
    Route::get('/jadwal/{id}/edit', [SatgasController::class, 'editJadwal'])->name('jadwal.edit');
    Route::post('/jadwal/{id}/update', [SatgasController::class, 'updateJadwal'])->name('jadwal.update');


    Route::get('/penanganan', [PenangananController::class, 'index'])->name('penanganan.index');
    Route::get('/penanganan/{id_pengaduan}/create', [PenangananController::class, 'create'])->name('penanganan.create');
    Route::post('/penanganan/store', [PenangananController::class, 'store'])->name('penanganan.store');
    Route::get('penanganan/{id_pengaduan}/show', [PenangananController::class, 'show'])->name('penanganan.show');
    Route::get('/detail/{id}', [SatgasController::class, 'detail'])->name('detail');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'role:user'])->prefix('pelapor')->name('pelapor.')->group(function () {
    Route::get('/form', [PelaporController::class, 'formStep1'])->name('form');
    Route::post('/form/step1', [PelaporController::class, 'step1Post'])->name('form.step1.post');
    Route::get('/form/step2', [PelaporController::class, 'formStep2'])->name('form.step2');
    Route::post('/form/step2', [PelaporController::class, 'step2Post'])->name('form.step2.post');
    Route::get('/form/step3', [PelaporController::class, 'formStep3'])->name('form.step3');
    Route::post('/form/step3', [PelaporController::class, 'step3Post'])->name('form.step3.post');
    Route::get('/form/sukses/{id}', [PelaporController::class, 'formSukses'])->name('form.sukses');
    Route::get('/riwayat', [PelaporController::class, 'riwayat'])->name('riwayat');
    Route::get('/riwayat/{id}', [PelaporController::class, 'riwayatDetail'])->name('riwayat.detail');
    Route::post('/upload-image', [PelaporController::class, 'uploadImage'])->name('upload.image');
});
