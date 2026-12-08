<?php

use App\Http\Controllers\Api\GalleryApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

Route::get('/users', [UserApiController::class, 'index']);
Route::get('/users/{id}', [UserApiController::class, 'show']);

Route::get('/galeri', [GalleryApiController::class, 'index']);
Route::get('/galeri/{id}', [GalleryApiController::class, 'show']);