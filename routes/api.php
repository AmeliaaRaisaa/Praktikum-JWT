<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;

Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/auth/login', [AuthController::class, 'login']);
Route::get('/home', [HomeController::class, 'home'])
    ->middleware('jwt.auth');
