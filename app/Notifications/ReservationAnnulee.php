<?php

namespace App\Notifications;

use App\Models\Parametre;
use App\Models\Reservation;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReservationAnnulee extends Notification
{
    public function __construct(
        public Reservation $reservation,
        public ?string $motif = null,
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
            ->subject('Mise à jour de votre demande : '.$nomExcursion.' ('.$reservation->reference.')')
            ->greeting('Bonjour '.$reservation->nom.',')
            ->line('Votre demande de sortie pour '.$nomExcursion.' le '.$date.' (réf. '.$reservation->reference.') n’a pas pu être maintenue et a été annulée.');

        if (filled($this->motif)) {
            $mail->line('Précision d’Idrisse : '.$this->motif);
        }

        $mail->line('N’hésitez pas à contacter Idrisse pour convenir d’une autre date ou d’une autre excursion.');

        if ($whatsapp !== '') {
            $mail->action('Contacter Idrisse sur WhatsApp', 'https://wa.me/'.$whatsapp);
        }

        if (filled($agence['email'] ?? null)) {
            $mail->replyTo((string) $agence['email'], (string) ($agence['nom'] ?? 'Baobab Free Life Travel'));
        }

        return $mail->salutation('Bien cordialement, Idrisse — Baobab Free Life Travel');
    }
}
