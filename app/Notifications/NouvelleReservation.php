<?php

namespace App\Notifications;

use App\Models\Reservation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class NouvelleReservation extends Notification
{
    public function __construct(public Reservation $reservation) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $reservation = $this->reservation;
        $reservation->loadMissing('excursion');

        $mail = (new MailMessage)
            ->subject('Nouvelle demande de réservation : '.$reservation->reference)
            ->line('Idrisse, une nouvelle demande de réservation Baobab Free Life Travel est arrivée.')
            ->line('Excursion : '.$reservation->excursion?->nom)
            ->line('Date : '.$reservation->date_excursion->format('d/m/Y'))
            ->line('Voyageurs : '.$reservation->voyageurs)
            ->line('Nom : '.$reservation->nom)
            ->line('WhatsApp : '.$reservation->whatsapp);

        if ($reservation->lieu_depart) {
            $mail->line('Lieu de prise en charge souhaité : '.$reservation->lieu_depart);
        }

        if ($reservation->email) {
            $mail->replyTo($reservation->email, $reservation->nom)
                ->line('Email : '.$reservation->email);
        }

        if ($reservation->message) {
            $mail->line('Message : '.$reservation->message);
        }

        return $mail
            ->line('Référence : '.$reservation->reference)
            ->action('Voir tous les détails dans l’espace admin', route('admin.reservations.show', $reservation));
    }
}
