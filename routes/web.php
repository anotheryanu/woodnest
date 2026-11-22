<?php

use App\Http\Controllers\CabinController;
use App\Livewire\CabinCatalog;
use App\Livewire\MyBookings;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::get('/cabins', CabinCatalog::class)->name('cabins.index');
Route::get('/cabins/{slug}', [CabinController::class, 'show'])->name('cabins.show');

Route::middleware(['auth'])->group(function () {
    Route::get('/bookings', MyBookings::class)->name('bookings.index');
});

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
