<?php

namespace App\Contracts;

use App\Models\Reservation;

interface ReservationRepositoryInterface
{
    public function creer(array $attributes): Reservation;

    public function referenceExiste(string $reference): bool;
}
