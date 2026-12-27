<?php

namespace App\Notifications;

use App\Models\Parametre;
use App\Models\Reservation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationConfirmee extends Notification
{
    public function __construct(
        public Reservation $reservation,
        public ?string $messageGuide = null,
    ) {}

    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $reservation = $this->reservation;
        $reservation->loadMissing('excursion');

        $agence = Parametre::agence();
        $nomExcursion = $reservation->excursion?->nom ?? 'Votre excursion au Sénégal';
        $date = $reservation->date_excursion->format('d/m/Y');
        $whatsapp = preg_replace('/\D/', '', (string) ($agence['whatsapp'] ?? ''));

        $mail = (new MailMessage)
            ->subject('Excursion confirmée : '.$nomExcursion.' ('.$reservation->reference.')')
            ->greeting('Bonjour '.$reservation->nom.',')
            ->line('Bonne nouvelle ! Idrisse (Baobab Free Life Travel) a confirmé votre sortie au Sénégal.')
            ->line('Excursion : '.$nomExcursion)
            ->line('Date : '.$date)
            ->line('Voyageurs : '.$reservation->voyageurs.' personne'.($reservation->voyageurs > 1 ? 's' : ''))
            ->line('Référence : '.$reservation->reference);

        if (filled($reservation->lieu_depart)) {
            $mail->line('Lieu de prise en charge : '.$reservation->lieu_depart);
        }

        if (filled($this->messageGuide)) {
            $mail->line('Message d’Idrisse : '.$this->messageGuide);
        }

        if ($whatsapp !== '') {
            $mail->action('Écrire à Idrisse sur WhatsApp', 'https://wa.me/'.$whatsapp.'?text='.rawurlencode('Bonjour Idrisse, merci pour la confirmation de ma sortie ('.$reservation->reference.').'));
        }

        if (filled($agence['email'] ?? null)) {
            $mail->replyTo((string) $agence['email'], (string) ($agence['nom'] ?? 'Baobab Free Life Travel'));
        }

        return $mail->salutation('À très vite au Sénégal, Idrisse — Baobab Free Life Travel');
    }
}
