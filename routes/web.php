<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaundryOrderController;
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

Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');
    Route::get('/admin/orders/notifications', [DashboardController::class, 'notifications'])
        ->name('admin.orders.notifications');
    Route::patch('/admin/orders/{order}/pickup-courier', [LaundryOrderController::class, 'assignPickupCourier'])
        ->name('admin.orders.assign-pickup-courier');
    Route::patch('/admin/orders/{order}/return-method', [LaundryOrderController::class, 'setReturnMethod'])
        ->name('admin.orders.set-return-method');
    Route::patch('/admin/orders/{order}/status', [LaundryOrderController::class, 'advanceStatus'])
        ->name('admin.orders.advance-status');
    Route::delete('/admin/orders/{order}', [LaundryOrderController::class, 'destroyByAdmin'])
        ->name('admin.orders.destroy');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/user/dashboard', [DashboardController::class, 'customer'])->name('user.dashboard');
    Route::get('/user/orders/tracking', [DashboardController::class, 'customerTracking'])
        ->name('user.orders.tracking');
    Route::post('/user/orders', [LaundryOrderController::class, 'store'])->name('user.orders.store');
    Route::delete('/user/orders/{order}', [LaundryOrderController::class, 'destroyByCustomer'])
        ->name('user.orders.destroy');
});

Route::middleware(['auth', 'role:courier'])->group(function () {
    Route::get('/courier/dashboard', [DashboardController::class, 'courier'])->name('courier.dashboard');
    Route::patch('/courier/orders/{order}/pickup/start', [LaundryOrderController::class, 'startPickup'])
        ->name('courier.orders.start-pickup');
    Route::patch('/courier/orders/{order}/pickup/complete', [LaundryOrderController::class, 'completePickup'])
        ->name('courier.orders.complete-pickup');
    Route::patch('/courier/orders/{order}/pickup/arrive', [LaundryOrderController::class, 'arriveAtLaundry'])
        ->name('courier.orders.arrive-at-laundry');
    Route::patch('/courier/orders/{order}/start', [LaundryOrderController::class, 'startDelivery'])
        ->name('courier.orders.start');
    Route::patch('/courier/orders/{order}/arrive', [LaundryOrderController::class, 'completeDelivery'])
        ->name('courier.orders.arrive');
});
