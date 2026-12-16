<?php

use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Halaman Publik (Sesuai Desain Figma)
Route::get('/', [PublicController::class, 'index'])->name('dashboard');
Route::get('/data-guru', [PublicController::class, 'guru'])->name('public.guru');
Route::get('/about', [PublicController::class, 'about'])->name('about');

// Autentikasi Admin
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

use App\Http\Controllers\Admin\AboutController;

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('guru', GuruController::class)->except(['create', 'show', 'edit']);
    Route::get('about', [AboutController::class, 'edit'])->name('about.edit');
    Route::put('about', [AboutController::class, 'update'])->name('about.update');
});