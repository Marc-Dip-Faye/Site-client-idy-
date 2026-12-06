<?php

namespace App\Contracts;

use App\Models\Reservation;

interface ReservationRequestLinkGenerator
{
    public function pourDemande(Reservation $reservation): string;
}
