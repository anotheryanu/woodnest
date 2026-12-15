<?php

use App\Http\Controllers\CabinController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MidtransNotificationController;
use App\Http\Controllers\PaymentController;
use App\Livewire\CabinCatalog;
use App\Livewire\MyBookings;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/cabins', CabinCatalog::class)->name('cabins.index');
Route::get('/cabins/{slug}', [CabinController::class, 'show'])->name('cabins.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/bookings', MyBookings::class)->name('bookings.index');

    Route::get('/bookings/{booking:booking_code}/payment', [PaymentController::class, 'show'])->name('payments.show');
    Route::get('/bookings/{booking:booking_code}/payment/status', [PaymentController::class, 'status'])->name('payments.status');
    Route::post('/bookings/{booking:booking_code}/payment/sync', [PaymentController::class, 'sync'])->name('payments.sync');
});

// Midtrans webhook: public, CSRF-exempt, authenticated by its signature only.
Route::post('/payments/midtrans/notification', MidtransNotificationController::class)
    ->middleware('throttle:120,1')
    ->name('payments.notification');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('dashboard', DashboardController::class)->name('dashboard');
});

require __DIR__.'/settings.php';
