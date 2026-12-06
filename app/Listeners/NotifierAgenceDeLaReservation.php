<?php

namespace App\Listeners;

use App\Events\ReservationCreee;
use App\Notifications\NouvelleReservation;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Queue\InteractsWithQueue;

class NotifierAgenceDeLaReservation implements ShouldHandleEventsAfterCommit, ShouldQueue
{
    use InteractsWithQueue;

    public function handle(ReservationCreee $event): void
    {
        $email = config('teranga.agence.email');

        if (! $email) {
            return;
        }

        (new AnonymousNotifiable)
            ->route('mail', $email)
            ->notify(new NouvelleReservation($event->reservation));
    }
}
