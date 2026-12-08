<?php

use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\PromoApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Controllers\Api\WahanaApiController;
use Illuminate\Support\Facades\Route;

Route::get('/wahana', [WahanaApiController::class, 'index']);
Route::get('/wahana/{id}', [WahanaApiController::class, 'show']);

Route::get('/users', [UserApiController::class, 'index']);
Route::get('/users/{id}', [UserApiController::class, 'show']);

Route::get('/galeri', [GalleryApiController::class, 'index']);
Route::get('/galeri/{id}', [GalleryApiController::class, 'show']);

Route::get('/promos', [PromoApiController::class, 'index']);
Route::get('/promos/{id}', [PromoApiController::class, 'show']);