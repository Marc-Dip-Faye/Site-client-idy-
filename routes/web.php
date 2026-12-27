<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\AvisAdminController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DestinationAdminController;
use App\Http\Controllers\Admin\ExcursionAdminController;
use App\Http\Controllers\Admin\GalerieAdminController;
use App\Http\Controllers\Admin\ParametreAdminController;
use App\Http\Controllers\Admin\ReservationAdminController;
use App\Http\Controllers\AvisController;
use App\Http\Controllers\ExcursionController;
use App\Http\Controllers\GalerieController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\ReservationController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Routes publiques
|--------------------------------------------------------------------------
*/
Route::get('/', [ExcursionController::class, 'index'])->name('home');
Route::get('/excursions', [ExcursionController::class, 'catalogue'])->name('excursions.index');
Route::get('/galerie', [GalerieController::class, 'index'])->name('galerie');
Route::get('/organisation', [ExcursionController::class, 'organisation'])->name('organisation');
Route::get('/avis', [ExcursionController::class, 'avis'])->name('avis');
Route::post('/avis', [AvisController::class, 'store'])->name('avis.store')->middleware('throttle:avis');
Route::get('/contact', [ExcursionController::class, 'contact'])->name('contact');
Route::get('/reserver', [ReservationController::class, 'create'])->name('reservations.create');
Route::get('/excursions/{slug}', [ExcursionController::class, 'show'])->name('excursions.show')->where('slug', '[a-z0-9\-]+');
Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store')->middleware('throttle:reservations');
Route::get('/langue/{locale}', [LocaleController::class, 'switch'])->name('locale.switch')->where('locale', 'auto|[a-z]{2}');
Route::post('/langue', [LocaleController::class, 'update'])->name('locale.update');

/*
|--------------------------------------------------------------------------
| Espace administrateur d'Idy
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->group(function (): void {
    Route::middleware('guest')->group(function (): void {
        Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])->name('login.store')->middleware('throttle:login');
    });

    Route::middleware('auth')->group(function (): void {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('excursions', ExcursionAdminController::class)->except(['show']);
        Route::patch('/excursions/{excursion}/toggle', [ExcursionAdminController::class, 'toggleActif'])->name('excursions.toggle');

        Route::resource('destinations', DestinationAdminController::class)->except(['show']);

        Route::get('/galerie', [GalerieAdminController::class, 'index'])->name('galerie.index');
        Route::post('/galerie', [GalerieAdminController::class, 'store'])->name('galerie.store');
        Route::get('/galerie/{photo}/edit', [GalerieAdminController::class, 'edit'])->name('galerie.edit');
        Route::put('/galerie/{photo}', [GalerieAdminController::class, 'update'])->name('galerie.update');
        Route::patch('/galerie/{photo}/toggle', [GalerieAdminController::class, 'toggleActif'])->name('galerie.toggle');
        Route::delete('/galerie/{photo}', [GalerieAdminController::class, 'destroy'])->name('galerie.destroy');

        Route::get('/reservations', [ReservationAdminController::class, 'index'])->name('reservations.index');
        Route::get('/reservations/non-lues', [ReservationAdminController::class, 'nonLues'])->name('reservations.non-lues');
        Route::post('/reservations/marquer-lues', [ReservationAdminController::class, 'toutMarquerVu'])->name('reservations.marquer-lues');
        Route::get('/reservations/{reservation}', [ReservationAdminController::class, 'show'])->name('reservations.show');
        Route::patch('/reservations/{reservation}/statut', [ReservationAdminController::class, 'updateStatut'])->name('reservations.statut');
        Route::patch('/reservations/{reservation}/note', [ReservationAdminController::class, 'updateNote'])->name('reservations.note');
        Route::delete('/reservations/{reservation}', [ReservationAdminController::class, 'destroy'])->name('reservations.destroy');

        Route::get('/avis', [AvisAdminController::class, 'index'])->name('avis.index');
        Route::patch('/avis/{avis}/toggle', [AvisAdminController::class, 'togglePublie'])->name('avis.toggle');
        Route::delete('/avis/{avis}', [AvisAdminController::class, 'destroy'])->name('avis.destroy');

        Route::get('/parametres', [ParametreAdminController::class, 'edit'])->name('parametres.edit');
        Route::put('/parametres', [ParametreAdminController::class, 'update'])->name('parametres.update');
        Route::put('/parametres/mail', [ParametreAdminController::class, 'updateMail'])->name('parametres.mail');
        Route::post('/parametres/mail/test', [ParametreAdminController::class, 'testMail'])->name('parametres.mail.test');
        Route::put('/parametres/compte', [ParametreAdminController::class, 'updateAccount'])->name('parametres.compte');
        Route::put('/parametres/password', [ParametreAdminController::class, 'updatePassword'])->name('parametres.password');
    });
});
