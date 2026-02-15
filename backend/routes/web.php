<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicCarController;
use App\Http\Controllers\Admin\AdminCarController;
use App\Http\Controllers\Admin\AdminBookingController;

Route::get('/', [PublicCarController::class, 'index'])->name('public.index');
Route::get('/search', [PublicCarController::class, 'search'])->name('public.search');
Route::get('/cars/{car}/book', [PublicCarController::class, 'showBookingForm'])->name('public.book.form');
Route::post('/cars/{car}/book', [PublicCarController::class, 'storeBooking'])->name('public.book.store');

Route::middleware('admin.key')->prefix('admin')->group(function () {
    Route::resource('cars', AdminCarController::class)->names('admin.cars');
    Route::get('bookings', [AdminBookingController::class, 'index'])->name('admin.bookings.index');
    Route::delete('bookings/{booking}', [AdminBookingController::class, 'destroy'])->name('admin.bookings.destroy');
});