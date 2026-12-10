<?php

use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\AdminPromoController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminWahanaController;
use App\Http\Controllers\AuthController;
use App\Models\Promo;
use Illuminate\Support\Facades\Route;

// Halaman Publik
Route::get('/', function () {
    return view('landing');
})->name('home');

Route::get('/wahana', [AdminWahanaController::class, 'publicIndex'])->name('wahana.public');
Route::get('/galeri', [GalleryController::class, 'publicIndex'])->name('galeri.index');

$renderTiketPromo = function () {
    $promos = Promo::where('is_active', true)->latest()->get();
    return view('tiket-promo', compact('promos'));
};

Route::get('/tiket-promo', $renderTiketPromo)->name('tiket-promo');
Route::get('/promo', $renderTiketPromo)->name('promo');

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

// Autentikasi Admin (Login hanya untuk Guest, Logout hanya untuk yang sudah Login)
Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('login.post');
});

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Area Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    // Khusus Super Admin
    Route::middleware('super_admin')->group(function () {
        Route::resource('users', AdminUserController::class)->except(['show']);
    });

    // Bisa diakses Super Admin & Admin Konten
    Route::resource('wahana', AdminWahanaController::class)->except(['show']);
    Route::resource('galleries', GalleryController::class)->except(['show']);
    Route::resource('promo', AdminPromoController::class)->except(['show']);
});