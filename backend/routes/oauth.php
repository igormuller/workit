<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\ForgotController;
use App\Http\Controllers\Auth\RegisterController;
use Illuminate\Support\Facades\Route;

Route::controller(ForgotController::class)->group(function() {
    Route::post('forgot', 'forgot');
    Route::post('reset', 'reset');
    Route::post('reset/first_access', 'resetPasswordByFisrtAccess');
});
Route::controller(RegisterController::class)->group(function() {
    Route::post('register', 'register');
});

Route::get('me', [AuthController::class, 'me']);