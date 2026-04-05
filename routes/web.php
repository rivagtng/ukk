<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengaduanController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});


/*
|--------------------------------------------------------------------------
| DASHBOARD USER
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


/*
|--------------------------------------------------------------------------
| USER (SISWA)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // =====================
    // PROFILE
    // =====================
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // =====================
    // PENGADUAN
    // =====================
    Route::get('/pengaduan', [PengaduanController::class,'create'])
        ->name('pengaduan.create');

    Route::post('/pengaduan', [PengaduanController::class,'store'])
        ->name('pengaduan.store');

    Route::get('/pengaduan/list', [PengaduanController::class,'index'])
        ->name('pengaduan.index');

});


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/

Route::middleware(['auth','admin'])->group(function () {

    // Dashboard Admin
    Route::get('/admin', [AdminController::class,'index'])
        ->name('admin.dashboard');

    // Update Status Pengaduan
    Route::post('/admin/status/{id}', [AdminController::class,'updateStatus'])
        ->name('admin.status');

});


/*
|--------------------------------------------------------------------------
| AUTH ROUTES (Laravel Breeze)
|--------------------------------------------------------------------------
*/

require __DIR__.'/auth.php';
