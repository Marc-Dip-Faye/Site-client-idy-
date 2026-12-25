<?php

namespace App\Services;

use App\Contracts\ReservationRequestLinkGenerator;
use App\Models\Parametre;
use App\Models\Reservation;

final class WhatsAppReservationRequestLink implements ReservationRequestLinkGenerator
{
    public function pourDemande(Reservation $reservation): string
    {
        $numero = preg_replace('/\D/', '', (string) (Parametre::agence()['whatsapp'] ?? ''));

        if ($numero === '') {
            return '';
        }

        $reservation->loadMissing('excursion');
        $excursion = $reservation->excursion;
        $date = $reservation->date_excursion->format('d/m/Y');
        $message = implode("\n", array_filter([
            'Bonjour Idy, je souhaite faire une demande de réservation.',
            'Excursion : '.$excursion?->nom,
            'Date souhaitée : '.$date,
            'Voyageurs : '.$reservation->voyageurs,
            filled($reservation->lieu_depart) ? 'Lieu de prise en charge souhaité : '.$reservation->lieu_depart : null,
            'Nom : '.$reservation->nom,
            'WhatsApp : '.$reservation->whatsapp,
            $reservation->email ? 'Email : '.$reservation->email : null,
            filled($reservation->message) ? 'Message : '.$reservation->message : null,
            'Référence : '.$reservation->reference,
            'Merci de me confirmer la disponibilité et les modalités.',
        ]));

        return 'https://wa.me/'.$numero.'?text='.rawurlencode($message);
    }
}
