<?php

use App\Http\Controllers\Api\PromoApiController;
use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;

Route::get('/users', [UserApiController::class, 'index']);
Route::get('/users/{id}', [UserApiController::class, 'show']);

Route::get('/promos', [PromoApiController::class, 'index']);
Route::get('/promos/{id}', [PromoApiController::class, 'show']);
