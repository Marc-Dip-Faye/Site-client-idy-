<?php

namespace App\Repositories;

use App\Contracts\ReservationRepositoryInterface;
use App\Models\Reservation;

final class EloquentReservationRepository implements ReservationRepositoryInterface
{
    public function creer(array $attributes): Reservation
    {
        return Reservation::create($attributes);
    }

    public function referenceExiste(string $reference): bool
    {
        return Reservation::where('reference', $reference)->exists();
    }
}
