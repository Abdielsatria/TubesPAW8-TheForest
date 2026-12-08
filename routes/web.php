<?php

use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminWahanaController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', function () {
    return view('landing');
})->name('home');

Route::get('/wahana', [AdminWahanaController::class, 'publicIndex'])->name('wahana.public');
Route::get('/galeri', [GalleryController::class, 'publicIndex'])->name('galeri.index');

// Streaming video agar mendukung skip/seek saat pakai php artisan serve
Route::get('/stream-video/{filename}', function ($filename) {
    $path = public_path('videos/' . basename($filename));

    if (!file_exists($path)) {
        abort(404);
    }

    return response()->file($path, [
        'Content-Type' => 'video/mp4',
        'Accept-Ranges' => 'bytes',
    ]);
})->name('video.stream');

// Autentikasi Admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('logout');

// Area Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::resource('users', AdminUserController::class)->except(['show']);
    Route::resource('wahana', AdminWahanaController::class)->except(['show']);
    Route::resource('galleries', GalleryController::class)->except(['show']);
});