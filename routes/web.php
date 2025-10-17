<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    // ===== Profile Management =====
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ===== Post Management (CRUD) =====
    Route::get('/posts', [PostController::class, 'index'])->name('posts.index'); // Tampilkan semua postingan
    Route::get('/posts/create', [PostController::class, 'create'])->name('posts.create'); // Form tambah postingan
    Route::post('/posts', [PostController::class, 'store'])->name('posts.store'); // Simpan postingan baru
    Route::get('/posts/{id}/edit', [PostController::class, 'edit'])->name('posts.edit'); // Form edit postingan
    Route::put('/posts/{id}', [PostController::class, 'update'])->name('posts.update'); // Update postingan
    Route::delete('/posts/{id}', [PostController::class, 'destroy'])->name('posts.destroy'); // Hapus postingan
});

require __DIR__.'/auth.php';