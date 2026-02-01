<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'login'])->name('login');
    Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    Route::post('/services', [App\Http\Controllers\ServiceController::class, 'store'])->name('services.store');
    Route::put('/services/{service}', [App\Http\Controllers\ServiceController::class, 'update'])->name('services.update');
    Route::delete('/services/{service}', [App\Http\Controllers\ServiceController::class, 'destroy'])->name('services.destroy');

    Route::post('/credentials', [App\Http\Controllers\CredentialController::class, 'store'])->name('credentials.store');
    Route::put('/credentials/{credential}', [App\Http\Controllers\CredentialController::class, 'update'])->name('credentials.update');
    Route::delete('/credentials/{credential}', [App\Http\Controllers\CredentialController::class, 'destroy'])->name('credentials.destroy');

    Route::post('/endpoints', [App\Http\Controllers\EndpointController::class, 'store'])->name('endpoints.store');
    Route::delete('/endpoints/{endpoint}', [App\Http\Controllers\EndpointController::class, 'destroy'])->name('endpoints.destroy');
});
