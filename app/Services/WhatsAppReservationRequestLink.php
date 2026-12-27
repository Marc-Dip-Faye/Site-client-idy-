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
            __('Bonjour Idrisse (Baobab Free Life Travel), je souhaite faire une demande de réservation.'),
            __('Excursion').' : '.__((string) $excursion?->nom),
            __('Date souhaitée').' : '.$date,
            __('Voyageurs').' : '.$reservation->voyageurs,
            filled($reservation->lieu_depart) ? __('Lieu de prise en charge souhaité').' : '.$reservation->lieu_depart : null,
            __('Nom complet').' : '.$reservation->nom,
            'WhatsApp : '.$reservation->whatsapp,
            $reservation->email ? __('Email').' : '.$reservation->email : null,
            filled($reservation->message) ? __('Message').' : '.$reservation->message : null,
            __('Référence').' : '.$reservation->reference,
            __('Merci de me confirmer la disponibilité et les modalités.'),
        ]));

        return 'https://wa.me/'.$numero.'?text='.rawurlencode($message);
    }
}
