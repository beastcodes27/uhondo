<?php

use App\Http\Controllers\VideoController;
use Illuminate\Support\Facades\Route;

Route::get('/', [VideoController::class, 'index'])->name('home');
Route::get('/video/{video:slug}', [VideoController::class, 'show'])->name('videos.show');
Route::get('/category/{category:slug}', [VideoController::class, 'category'])->name('category.show');
Route::get('/search', [VideoController::class, 'search'])->name('search');
