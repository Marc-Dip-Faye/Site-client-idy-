<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouvelleReservation extends Notification implements ShouldQueue
{
    use Queueable;

    public function __construct(public Reservation $reservation) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $reservation = $this->reservation;

        $mail = (new MailMessage)
            ->subject('Nouvelle demande de réservation : '.$reservation->reference)
            ->line('Idy, une nouvelle demande de réservation est arrivée.')
            ->line('Excursion : '.$reservation->excursion?->nom)
            ->line('Date : '.$reservation->date_excursion->format('d/m/Y'))
            ->line('Voyageurs : '.$reservation->voyageurs)
            ->line('Nom : '.$reservation->nom)
            ->line('WhatsApp : '.$reservation->whatsapp);

        if ($reservation->lieu_depart) {
            $mail->line('Lieu de prise en charge souhaité : '.$reservation->lieu_depart);
        }

        if ($reservation->email) {
            $mail->line('Email : '.$reservation->email);
        }

        if ($reservation->message) {
            $mail->line('Message : '.$reservation->message);
        }

        return $mail->line('Référence : '.$reservation->reference);
    }
}
