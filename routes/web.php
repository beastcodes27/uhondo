<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;

Route::get('/', [\App\Http\Controllers\VideoController::class, 'index'])->name('home');
Route::get('/video/{video:slug}', [\App\Http\Controllers\VideoController::class, 'show'])->name('videos.show');
Route::get('/category/{category:slug}', [\App\Http\Controllers\VideoController::class, 'category'])->name('category.show');
Route::get('/search', [\App\Http\Controllers\VideoController::class, 'search'])->name('search');

Route::prefix('acer')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'loginForm'])->name('login');
    Route::post('/', [AdminController::class, 'login']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/password', [AdminController::class, 'passwordForm'])->name('password');
        Route::post('/password', [AdminController::class, 'updatePassword']);
        Route::post('/logout', [AdminController::class, 'logout'])->name('logout');
    });
});
