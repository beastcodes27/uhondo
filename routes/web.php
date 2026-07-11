<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\UploaderController;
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

        Route::get('/uploaders', [AdminController::class, 'uploaders'])->name('uploaders');
        Route::get('/uploaders/create', [AdminController::class, 'createUploaderForm'])->name('uploaders.create');
        Route::post('/uploaders', [AdminController::class, 'createUploader'])->name('uploaders.store');
        Route::delete('/uploaders/{user}', [AdminController::class, 'deleteUploader'])->name('uploaders.destroy');

        Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
        Route::post('/categories', [AdminController::class, 'createCategory'])->name('categories.store');
        Route::delete('/categories/{category}', [AdminController::class, 'deleteCategory'])->name('categories.destroy');

        Route::get('/upload', [AdminController::class, 'uploadForm'])->name('upload');
        Route::post('/upload', [AdminController::class, 'upload']);
        Route::get('/videos/{video}/edit', [AdminController::class, 'editVideo'])->name('videos.edit');
        Route::post('/videos/{video}', [AdminController::class, 'updateVideo'])->name('videos.update');
        Route::delete('/videos/{video}', [AdminController::class, 'deleteVideo'])->name('videos.destroy');
    });
});

Route::prefix('uploader')->name('uploader.')->group(function () {
    Route::get('/login', [UploaderController::class, 'loginForm'])->name('login');
    Route::post('/login', [UploaderController::class, 'login']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [UploaderController::class, 'dashboard'])->name('dashboard');
        Route::get('/upload', [UploaderController::class, 'uploadForm'])->name('upload');
        Route::post('/upload', [UploaderController::class, 'upload']);
        Route::get('/videos/{video}/edit', [UploaderController::class, 'editVideo'])->name('videos.edit');
        Route::post('/videos/{video}', [UploaderController::class, 'updateVideo'])->name('videos.update');
        Route::delete('/videos/{video}', [UploaderController::class, 'deleteVideo'])->name('videos.destroy');
        Route::post('/logout', [UploaderController::class, 'logout'])->name('logout');
    });
});
