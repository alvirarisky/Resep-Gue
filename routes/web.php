<?php

use App\Http\Controllers\RecipeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public/Galeri Routes (index.html)
|--------------------------------------------------------------------------
*/
// Route Galeri Utama, sekarang juga menangani logic pencarian
Route::get('/', [RecipeController::class, 'index'])->name('galeri');

/*
|--------------------------------------------------------------------------
| Authentication Routes (Login, Daftar, Logout)
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php'; 

/*
|--------------------------------------------------------------------------
| Admin Routes (Membutuhkan Login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // READ: Dashboard Admin (admin.html)
    Route::get('/admin', [RecipeController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::get('/resep/{recipe}', [RecipeController::class, 'show'])->name('resep.show');

    // CREATE: Form dan Proses Simpan
    Route::get('/admin/resep/tambah', [RecipeController::class, 'create'])->name('resep.create');
    Route::post('/admin/resep', [RecipeController::class, 'store'])->name('resep.store');

    // UPDATE: Form Edit dan Proses Update
    Route::get('/admin/resep/{recipe}/edit', [RecipeController::class, 'edit'])->name('resep.edit');
    Route::put('/admin/resep/{recipe}', [RecipeController::class, 'update'])->name('resep.update');

    // DELETE: Proses Hapus
    Route::delete('/admin/resep/{recipe}', [RecipeController::class, 'destroy'])->name('resep.destroy');
});