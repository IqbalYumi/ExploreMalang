<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinasiController as AdminDestinasiController;


Route::get('/', function () {
    return view('home');
});

Route::get('/destinasi', [DestinasiController::class, 'index'])
    ->name('destinasi.index');

Route::get('/profile', function () {
    return view('profile');
})->name('profile');

Route::get('/kontak', function () {
    return view('kontak');
})->name('kontak');

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'store']);

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    Route::get('/', function () {
        return redirect()->route('admin.dashboard');
    });

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('admin.dashboard');

    Route::get('/destinasi', [AdminDestinasiController::class, 'index'])
        ->name('admin.destinasi.index');

    Route::get('/destinasi/create', [AdminDestinasiController::class, 'create'])
        ->name('admin.destinasi.create');

    Route::post('/destinasi', [AdminDestinasiController::class, 'store'])
        ->name('admin.destinasi.store');
});