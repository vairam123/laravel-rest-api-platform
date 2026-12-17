<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])
    ->name('api.register');

Route::post('/login', [AuthController::class, 'login'])
    ->name('api.login');

Route::post('/forgot-password', [PasswordController::class, 'forgot'])
    ->name('api.password.forgot');

Route::post('/reset-password', [PasswordController::class, 'reset'])
    ->name('api.password.reset');
    
Route::middleware('auth:sanctum')->group(function () {

    Route::get('/user', function (Request $request) {
        return $request->user();
    })->name('api.user');

    Route::post('/change-password', [PasswordController::class, 'change'])
        ->name('api.password.change');

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('api.logout');

    Route::post('/logout-all', [AuthController::class, 'logoutAll'])
        ->name('api.logout-all');

    Route::get('/profile', [ProfileController::class, 'show'])
        ->name('api.profile.show');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('api.profile.update');

});