<?php

namespace App\Providers;

use App\Events\ReservationCreee;
use App\Listeners\NotifierAgenceDeLaReservation;
use App\Models\Avis;
use App\Models\Destination;
use App\Models\Excursion;
use App\Models\GaleriePhoto;
use App\Models\Reservation;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if (! $this->app->environment('production')) {
            Excursion::shouldBeStrict();
            Reservation::shouldBeStrict();
            Destination::shouldBeStrict();
            Avis::shouldBeStrict();
            GaleriePhoto::shouldBeStrict();
        }

        RateLimiter::for('reservations', function (Request $request) {
            return Limit::perMinute((int) config('teranga.reservation.limite_par_minute'))->by($request->ip());
        });

        RateLimiter::for('avis', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('login', function (Request $request) {
            $email = Str::lower(trim((string) $request->input('email', '')));

            return Limit::perMinute(5)->by($email.'|'.$request->ip());
        });

        Event::listen(ReservationCreee::class, NotifierAgenceDeLaReservation::class);
    }
}
