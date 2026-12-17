<?php

use App\Http\Controllers\BookingController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/search', [SiteController::class, 'search'])->name('search');
Route::get('/fleet/{vehicle}', [SiteController::class, 'vehicle'])->name('vehicle');
Route::get('/fleet/{vehicle}/showroom', [SiteController::class, 'showroom'])->name('vehicle.showroom');
// The showroom of each car is at /fleet/{car}/showroom. /showroom was a demonstration room and now leads to the list.
Route::redirect('/showroom/{any?}', '/#showroom')->name('showroom');
Route::view('/photo-credits', 'credits')->name('credits');

// Booking. throttle:10,1 means ten tries a minute from one address.
Route::get('/fleet/{vehicle}/book', [BookingController::class, 'create'])->name('book');
Route::post('/fleet/{vehicle}/book', [BookingController::class, 'store'])->middleware('throttle:10,1')->name('book.send');
Route::view('/your-booking', 'find-booking')->name('booking.find');
Route::post('/your-booking', [BookingController::class, 'find'])->middleware('throttle:10,1');
Route::get('/booking/{booking:token}', [BookingController::class, 'show'])->name('booking');
Route::post('/booking/{booking:token}/cancel', [BookingController::class, 'cancel'])->name('booking.cancel');
Route::get('/booking/{booking:token}/calendar', [BookingController::class, 'calendar'])->name('booking.calendar');

// AFRICAR staff. "php artisan staff:add" makes an account.
Route::view('/staff/login', 'staff.login')->name('staff.login');
Route::post('/staff/login', [StaffController::class, 'login'])->middleware('throttle:10,1');
Route::middleware('auth')->prefix('staff')->group(function () {
    Route::post('/logout', [StaffController::class, 'logout'])->name('staff.logout');
    Route::get('/', [StaffController::class, 'bookings'])->name('staff');
    Route::post('/bookings/{booking}', [StaffController::class, 'answer'])->name('staff.answer');
    Route::post('/bookings/{booking}/cancel', [StaffController::class, 'cancel'])->name('staff.cancel');
    Route::get('/calendar', [StaffController::class, 'calendar'])->name('staff.calendar');
    Route::get('/fleet', [StaffController::class, 'fleet'])->name('staff.fleet');
    Route::post('/fleet/{vehicle}', [StaffController::class, 'updateVehicle'])->name('staff.vehicle');
});
