<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\SatgasController;
use App\Http\Controllers\PelaporController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\Admin\BeritaController as AdminBeritaController;

use App\Http\Controllers\User\BeritaController as UserBeritaController;

/*
|--------------------------------------------------------------------------
| Dashboard Utama (Default Laravel)
|--------------------------------------------------------------------------
*/
Route::get('/berita', [UserBeritaController::class, 'index'])->name('berita.index');
Route::get('/berita/{slug}', [UserBeritaController::class, 'show'])->name('berita.show');
Route::get('/about', function () {
    return view('user.about');
})->name('about');
Route::get('/dashboard', function () {
    return view('dashboard');
})
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| Profile Routes
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});
Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
/*
|--------------------------------------------------------------------------
| Auth (Laravel auth.php)
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:user'])->group(function () {
    // Hapus route beranda dari sini, karena sekarang di luar middleware

    Route::get('/lapor', function () {
        return view('user.lapor');
    })->name('user.lapor');

    // Route::get('/profil', function () {
    //     return view('user.profil');
    // })->name('user.profil');



    Route::get('/user/dashboard', function () {
        return view('user.dashboard');
    })->name('user.dashboard');

    Route::get('/pelapor/dashboard', [PelaporController::class, 'dashboard'])
        ->name('pelapor.dashboard');
});

Route::get('/', [UserBeritaController::class, 'beranda'])->name('user.beranda');

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
 */

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/dashboard', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        Route::get('/aduan', [PengaduanController::class, 'index'])->name('aduan');
        Route::get('/aduan/{id}', [PengaduanController::class, 'show'])->name('aduan.detail');


        Route::post('/aduan/{id}', [PengaduanController::class, 'update'])->name('aduan.update');


        Route::get('/laporan', function () {

            return view('admin.laporan');  // Atau return redirect()->route('admin.aduan');
        })->name('laporan');


        Route::get('/aduan/{id}/pilih-satgas', [PengaduanController::class, 'pilihSatgas'])->name('aduan.pilihSatgas');
        Route::post('/aduan/{id}/pilih-satgas', [PengaduanController::class, 'assignSatgas'])->name('aduan.assignSatgas');
               // TAMBAHKAN: Route berita admin di sini
        Route::get('/berita', [AdminBeritaController::class, 'index'])->name('berita.index');
    Route::get('/berita/create', [AdminBeritaController::class, 'create'])->name('berita.create');
    Route::post('/berita', [AdminBeritaController::class, 'store'])->name('berita.store');
    Route::get('/berita/{berita}/edit', [AdminBeritaController::class, 'edit'])->name('berita.edit');
    Route::put('/berita/{berita}', [AdminBeritaController::class, 'update'])->name('berita.update');
    Route::delete('/berita/{berita}', [AdminBeritaController::class, 'destroy'])->name('berita.destroy');
   });







/*
|--------------------------------------------------------------------------
| SATGAS ROUTES
|--------------------------------------------------------------------------
*/


Route::prefix('satgas')
    ->name('satgas.')
    ->middleware(['auth', 'role:satgas'])
    ->group(function () {

        Route::get('/daftar', [SatgasController::class, 'daftar'])->name('daftar');
        Route::get('/dashboard', [SatgasController::class, 'index'])->name('dashboard');

        Route::get('/terima/{id}', [SatgasController::class, 'terima'])->name('terima');
        Route::get('/tolak/{id}', [SatgasController::class, 'tolak'])->name('tolak');


        Route::get('/jadwal/{id}', [SatgasController::class, 'formJadwal'])->name('jadwal.form');
        Route::post('/jadwal/{id}', [SatgasController::class, 'simpanJadwal'])->name('jadwal.simpan');

        Route::get('/jadwal', [SatgasController::class, 'jadwal'])->name('jadwal');

        Route::get('/jadwal/{id}/edit', [SatgasController::class, 'editJadwal'])->name('jadwal.edit');
        Route::post('/jadwal/{id}/update', [SatgasController::class, 'updateJadwal'])->name('jadwal.update');

        Route::get('/satgas/jadwal/{id}', [SatgasController::class, 'formJadwal'])
            ->name('satgas.jadwal.form');


        Route::post('/satgas/jadwal/{id}', [SatgasController::class, 'simpanJadwal'])
            ->name('satgas.jadwal.simpan');

            Route::get('/jadwal', [SatgasController::class, 'jadwal'])->name('jadwal');
    });
Route::middleware(['auth'])->group(function () {

    Route::get('/satgas/jadwal',
        [SatgasController::class, 'jadwal']
    )->name('satgas.jadwal');

    Route::get('/satgas/jadwal/{id}/edit',
        [SatgasController::class, 'editJadwal']
    )->name('satgas.jadwal.edit');

    Route::post('/satgas/jadwal/{id}/update',
        [SatgasController::class, 'updateJadwal']
    )->name('satgas.jadwal.update');

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Login & Logout)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Pelapor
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
});

