<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Kades\HomeController;
use App\Http\Controllers\Admin\PendudukController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KelahiranController;
use App\Http\Controllers\Admin\MeninggalController;
use App\Http\Controllers\Admin\KartuKeluargaController;
use App\Http\Controllers\Admin\PendudukDatangController;
use App\Http\Controllers\Admin\PendudukPindahController;


Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/home', [DashboardController::class, 'index'])->name('home');
    Route::get('penduduk', [PendudukController::class, 'index'])->name('penduduk.index');
    Route::get('penduduk/create', [PendudukController::class, 'create'])->name('penduduk.create');
    Route::post('penduduk', [PendudukController::class, 'store'])->name('penduduk.store');
    Route::get('penduduk/{id}/edit', [PendudukController::class, 'edit'])->name('penduduk.edit');
    Route::put('penduduk/{id}', [PendudukController::class, 'update'])->name('penduduk.update');
    Route::delete('penduduk/{id}', [PendudukController::class, 'destroy'])->name('penduduk.destroy');
    Route::get('kelahiran', [KelahiranController::class, 'index'])->name('kelahiran.index');
    Route::get('kelahiran/create', [KelahiranController::class, 'create'])->name('kelahiran.create');
    Route::post('kelahiran', [KelahiranController::class, 'store'])->name('kelahiran.store');
    Route::get('kelahiran/{id}/edit', [KelahiranController::class, 'edit'])->name('kelahiran.edit');
    Route::put('kelahiran/{id}', [KelahiranController::class, 'update'])->name('kelahiran.update');
    Route::delete('kelahiran/{id}', [KelahiranController::class, 'destroy'])->name('kelahiran.destroy');
    Route::get('penduduk-pindah', [PendudukPindahController::class, 'index'])->name('penduduk-pindah.index');
    Route::get('penduduk-pindah/create', [PendudukPindahController::class, 'create'])->name('penduduk-pindah.create');
    Route::post('penduduk-pindah', [PendudukPindahController::class, 'store'])->name('penduduk-pindah.store');
    Route::get('penduduk-pindah/{id}/edit', [PendudukPindahController::class, 'edit'])->name('penduduk-pindah.edit');
    Route::put('penduduk-pindah/{id}', [PendudukPindahController::class, 'update'])->name('penduduk-pindah.update');
    Route::delete('penduduk-pindah/{id}', [PendudukPindahController::class, 'destroy'])->name('penduduk-pindah.destroy');
    Route::get('penduduk-datang', [PendudukDatangController::class, 'index'])->name('penduduk-datang.index');
    Route::get('penduduk-datang/create', [PendudukDatangController::class, 'create'])->name('penduduk-datang.create');
    Route::post('penduduk-datang', [PendudukDatangController::class, 'store'])->name('penduduk-datang.store');
    Route::get('penduduk-datang/{id}/edit', [PendudukDatangController::class, 'edit'])->name('penduduk-datang.edit');
    Route::put('penduduk-datang/{id}', [PendudukDatangController::class, 'update'])->name('penduduk-datang.update');
    Route::delete('penduduk-datang/{id}', [PendudukDatangController::class, 'destroy'])->name('penduduk-datang.destroy');
    Route::get('kartu-keluarga', [KartuKeluargaController::class, 'index'])->name('kartu-keluarga.index');
    Route::get('kartu-keluarga/create', [KartuKeluargaController::class, 'create'])->name('kartu-keluarga.create');
    Route::post('kartu-keluarga', [KartuKeluargaController::class, 'store'])->name('kartu-keluarga.store');
    Route::get('kartu-keluarga/{id}/edit', [KartuKeluargaController::class, 'edit'])->name('kartu-keluarga.edit');
    Route::put('kartu-keluarga/{id}', [KartuKeluargaController::class, 'update'])->name('kartu-keluarga.update');
    Route::delete('kartu-keluarga/{id}', [KartuKeluargaController::class, 'destroy'])->name('kartu-keluarga.destroy');
    Route::get('meninggal', [MeninggalController::class, 'index'])->name('meninggal.index');
    Route::get('meninggal/create', [MeninggalController::class, 'create'])->name('meninggal.create');
    Route::post('meninggal', [MeninggalController::class, 'store'])->name('meninggal.store');
    Route::get('meninggal/{id}/edit', [MeninggalController::class, 'edit'])->name('meninggal.edit');
    Route::put('meninggal/{id}', [MeninggalController::class, 'update'])->name('meninggal.update');
    Route::delete('meninggal/{id}', [MeninggalController::class, 'destroy'])->name('meninggal.destroy');
    Route::get('admin/penduduk/export-excel', [PendudukController::class, 'exportExcel'])->name('penduduk.exportExcel');
    Route::post('admin/penduduk/import-excel', [PendudukController::class, 'importExcel'])->name('penduduk.importExcel');
    Route::get('admin/penduduk/export-pdf', [PendudukController::class, 'exportPDF'])->name('penduduk.exportPDF');
    Route::get('admin/penduduk/{id}', [PendudukController::class, 'show'])->name('penduduk.show');
    Route::get('profile',[DashboardController::class, 'profile'])->name('profile');
    Route::get('/profile/edit', [DashboardController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [DashboardController::class, 'updateProfile'])->name('profile.update');
    Route::get('penduduk/{id}/surat-keterangan', [PendudukController::class, 'printSuratKeterangan'])->name('penduduk.printSuratKeterangan');
});

Route::middleware(['auth', 'role:kepala desa'])->prefix('kades')->name('kades.')->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/penduduk', [HomeController::class, 'pendudukIndex'])->name('penduduk.index');
    Route::get('/penduduk/export-pdf', [HomeController::class, 'exportPendudukPdf'])->name('penduduk.export.pdf');
    Route::get('/penduduk/export-excel', [HomeController::class, 'exportPendudukExcel'])->name('penduduk.export.excel');
    Route::get('profile',[HomeController::class, 'profile'])->name('profile');
    Route::get('/penduduk/search', [HomeController::class, 'search'])->name('penduduk.search');
    Route::get('/profile/edit', [HomeController::class, 'editProfile'])->name('profile.edit');
    Route::put('/profile/update', [HomeController::class, 'updateProfile'])->name('profile.update');
    Route::get('penduduk/{id}', [HomeController::class, 'show'])->name('penduduk.show');

});



