<?php

use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\SoalController;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\SiswaLoginController;
use App\Http\Controllers\Auth\SiswaRegisterController;
use App\Http\Controllers\Dashboard\AdminController;
use App\Http\Controllers\Dashboard\SiswaController;
use App\Http\Controllers\Ujian\UjianController;
use App\Http\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(RedirectIfAuthenticated::class)->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/siswa/register', [SiswaRegisterController::class, 'showRegisterForm'])->name('siswa.register');
    Route::post('/siswa/register', [SiswaRegisterController::class, 'register']);
});

Route::middleware('auth.siswa')->group(function () {
    Route::post('/siswa/logout', [SiswaLoginController::class, 'logout'])->name('siswa.logout');
    Route::get('/siswa/dashboard', [SiswaController::class, 'index'])->name('siswa.dashboard');

    Route::get('/siswa/pendaftaran', [SiswaController::class, 'pendaftaran'])->name('siswa.pendaftaran');
    Route::post('/siswa/pendaftaran', [SiswaController::class, 'storePendaftaran']);

    Route::middleware('siswa.approved')->group(function () {
        Route::get('/siswa/ujian', [UjianController::class, 'index'])->name('siswa.ujian');
        Route::post('/siswa/ujian/mulai', [UjianController::class, 'mulai'])->name('siswa.ujian.mulai');
        Route::post('/siswa/ujian/navigasi', [UjianController::class, 'navigasi'])->name('siswa.ujian.navigasi');
        Route::post('/siswa/ujian/jawab', [UjianController::class, 'jawab'])->name('siswa.ujian.jawab');
        Route::post('/siswa/ujian/selesai', [UjianController::class, 'selesai'])->name('siswa.ujian.selesai');
    });
});

Route::middleware('auth.admin')->group(function () {
    Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/verifikasi', [AdminController::class, 'verifikasi'])->name('admin.verifikasi');
    Route::post('/admin/verifikasi/{id}/terima', [AdminController::class, 'terima'])->name('admin.verifikasi.terima');
    Route::post('/admin/verifikasi/{id}/tolak', [AdminController::class, 'tolak'])->name('admin.verifikasi.tolak');

    Route::get('/admin/ranking', [AdminController::class, 'ranking'])->name('admin.ranking');
    Route::post('/admin/ranking/{id}/luluskan', [AdminController::class, 'luluskan'])->name('admin.ranking.luluskan');
    Route::post('/admin/ranking/{id}/tidak-luluskan', [AdminController::class, 'tidakLuluskan'])->name('admin.ranking.tidak-luluskan');

    Route::get('/admin/pengaturan', [PengaturanController::class, 'index'])->name('admin.pengaturan');
    Route::post('/admin/pengaturan', [PengaturanController::class, 'update'])->name('admin.pengaturan.update');

    Route::get('/admin/siswa', [AdminController::class, 'siswaIndex'])->name('admin.siswa.index');
    Route::get('/admin/siswa/{id}', [AdminController::class, 'siswaShow'])->name('admin.siswa.show');
    Route::get('/admin/siswa/{id}/edit', [AdminController::class, 'siswaEdit'])->name('admin.siswa.edit');
    Route::put('/admin/siswa/{id}', [AdminController::class, 'siswaUpdate'])->name('admin.siswa.update');
    Route::post('/admin/siswa/{id}/delete', [AdminController::class, 'siswaDestroy'])->name('admin.siswa.destroy');

    Route::get('/admin/soal', [SoalController::class, 'index'])->name('admin.soal.index');
    Route::get('/admin/soal/create', [SoalController::class, 'create'])->name('admin.soal.create');
    Route::post('/admin/soal', [SoalController::class, 'store'])->name('admin.soal.store');
    Route::get('/admin/soal/{soal}/edit', [SoalController::class, 'edit'])->name('admin.soal.edit');
    Route::put('/admin/soal/{soal}', [SoalController::class, 'update'])->name('admin.soal.update');
    Route::delete('/admin/soal/{soal}', [SoalController::class, 'destroy'])->name('admin.soal.destroy');
});
