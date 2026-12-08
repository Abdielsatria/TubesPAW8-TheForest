<?php

use App\Http\Controllers\Api\UserApiController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\WahanaApiController;

Route::get('/wahana', [WahanaApiController::class, 'index']);
Route::get('/wahana/{id}', [WahanaApiController::class, 'show']);
Route::get('/users', [UserApiController::class, 'index']);
Route::get('/users/{id}', [UserApiController::class, 'show']);