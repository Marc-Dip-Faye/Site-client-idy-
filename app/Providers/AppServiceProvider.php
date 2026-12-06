<?php

namespace App\Providers;

use App\Events\ReservationCreee;
use App\Listeners\NotifierAgenceDeLaReservation;
use App\Models\Excursion;
use App\Models\Reservation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (! $this->app->environment('production')) {
            Excursion::shouldBeStrict();
            Reservation::shouldBeStrict();
        }

        RateLimiter::for('reservations', function (Request $request) {
            return Limit::perMinute((int) config('teranga.reservation.limite_par_minute'))->by($request->ip());
        });

        Event::listen(ReservationCreee::class, NotifierAgenceDeLaReservation::class);
    }
}
