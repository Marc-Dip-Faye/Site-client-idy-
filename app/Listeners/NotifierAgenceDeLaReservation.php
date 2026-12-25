<?php

namespace App\Listeners;

use App\Events\ReservationCreee;
use App\Models\Parametre;
use App\Notifications\NouvelleReservation;
use App\Services\MailConfigService;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Log;
use Throwable;

class NotifierAgenceDeLaReservation implements ShouldHandleEventsAfterCommit
{
    public function __construct(private readonly MailConfigService $mailConfig) {}

    public function handle(ReservationCreee $event): void
    {
        $email = Parametre::agence()['email'];

        if (! $email) {
            return;
        }

        $this->mailConfig->appliquerSiConfigure();

        try {
            (new AnonymousNotifiable)
                ->route('mail', $email)
                ->notify(new NouvelleReservation($event->reservation));
        } catch (Throwable $exception) {
            Log::warning('Échec envoi notification nouvelle réservation à Idy.', [
                'reservation_id' => $event->reservation->id,
                'email' => $email,
                'error' => $exception->getMessage(),
            ]);
        }
    }
}
