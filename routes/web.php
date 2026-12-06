<?php

use App\Http\Controllers\ExcursionController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ExcursionController::class, 'index'])->name('home');
Route::get('/excursions', [ExcursionController::class, 'catalogue'])->name('excursions.index');
Route::get('/organisation', [ExcursionController::class, 'organisation'])->name('organisation');
Route::get('/avis', [ExcursionController::class, 'avis'])->name('avis');
Route::get('/contact', [ExcursionController::class, 'contact'])->name('contact');
Route::get('/reserver', [ReservationController::class, 'create'])->name('reservations.create');
Route::get('/excursions/{slug}', [ExcursionController::class, 'show'])->name('excursions.show')->where('slug', '[a-z0-9\-]+');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store')->middleware('throttle:reservations');
