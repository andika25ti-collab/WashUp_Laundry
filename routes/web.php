<?php

<<<<<<< HEAD
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'washup')->name('landing');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])
        ->middleware('throttle:login')
        ->name('login.store');
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store'])->name('register.store');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::view('/admin/dashboard', 'admin.dashboard')
    ->middleware(['auth', 'role:admin'])
    ->name('admin.dashboard');

Route::view('/user/dashboard', 'user.dashboard')
    ->middleware(['auth', 'role:user'])
    ->name('user.dashboard');

Route::view('/courier/dashboard', 'courier.dashboard')
    ->middleware(['auth', 'role:courier'])
    ->name('courier.dashboard');
=======
use Illuminate\Support\Facades\Route;

Route::view('/', 'washup')->name('landing');
Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');
>>>>>>> origin/main
