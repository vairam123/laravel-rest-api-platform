<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ProfileController;
use App\Http\Controllers\Api\PasswordController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register'])
    ->middleware('throttle:register')
    ->name('api.register');

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:login')
    ->name('api.login');

Route::post('/forgot-password', [PasswordController::class, 'forgot'])
    ->middleware('throttle:forgot-password')
    ->name('api.password.forgot');

Route::post('/reset-password', [PasswordController::class, 'reset'])
    ->middleware('throttle:reset-password')
    ->name('api.password.reset');
    
Route::middleware('auth:sanctum','throttle:60,1')->group(function () {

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

    Route::get('/admin/dashboard', function () {
        return response()->json([
            'message' => 'Welcome to Admin Dashboard',
        ]);
    })->middleware('role:admin')
      ->name('api.admin.dashboard');

    Route::get('/editor/dashboard', function () {
        return response()->json([
            'message' => 'Welcome to Editor Dashboard',
        ]);
    })->middleware('role:admin,editor')
      ->name('api.editor.dashboard');

    Route::get('/users', function () {
        return response()->json([
            'message' => 'User list accessed successfully.',
        ]);
    })->middleware('permission:view-users');

    Route::post('/users', function () {
        return response()->json([
            'message' => 'User created successfully.',
        ]);
    })->middleware('permission:create-users');

    Route::put('/users/{id}', function ($id) {
        return response()->json([
            'message' => "User {$id} updated successfully.",
        ]);
    })->middleware('permission:edit-users');

});