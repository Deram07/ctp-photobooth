<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PhotoboothController;
use App\Http\Controllers\TemplateController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| Rute Autentikasi & Halaman Utama
|--------------------------------------------------------------------------
*/

Auth::routes(['register' => false]);
Route::get('/home', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| Rute Publik (Untuk Pengunjung Photobooth)
|--------------------------------------------------------------------------
*/

Route::get('/', [PhotoboothController::class, 'index'])->name('landing');
Route::get('/start', [PhotoboothController::class, 'showForm'])->name('form');
Route::post('/start', [PhotoboothController::class, 'storeData'])->name('store.data');
Route::get('/templates', [PhotoboothController::class, 'showTemplates'])->name('templates');
Route::get('/capture/{template_id}', [PhotoboothController::class, 'showCapture'])->name('capture');
Route::post('/upload-photo', [PhotoboothController::class, 'uploadPhoto'])->name('upload.photo');
Route::get('/success', [PhotoboothController::class, 'success'])->name('success');

// Tambahan opsional: user photobooth bisa lihat kategori template
Route::get('/templates/categories', [TemplateController::class, 'showCategories'])->name('templates.categories');

/*
|--------------------------------------------------------------------------
| Rute Admin (Dilindungi Middleware Auth & IsAdmin)
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->middleware(['auth', 'is.admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/export', [DashboardController::class, 'export'])->name('dashboard.export');

    // CRUD Template Admin
    Route::get('/templates', [TemplateController::class, 'index'])->name('templates.index');
    Route::post('/templates', [TemplateController::class, 'store'])->name('templates.store');
    Route::delete('/templates/{template}', [TemplateController::class, 'destroy'])->name('templates.destroy');
});
