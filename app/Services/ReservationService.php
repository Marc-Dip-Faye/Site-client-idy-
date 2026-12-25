<?php

namespace App\Services;

use App\Contracts\ReferenceGeneratorInterface;
use App\Contracts\ReservationRepositoryInterface;
use App\DTO\CreerReservationData;
use App\Events\ReservationCreee;
use App\Models\Excursion;
use App\Models\Reservation;
use Illuminate\Support\Facades\DB;

final class ReservationService
{
    public function __construct(
        private readonly ReservationRepositoryInterface $repository,
        private readonly ReferenceGeneratorInterface $referenceGenerator,
    ) {}

    public function creer(CreerReservationData $data): Reservation
    {
        return DB::transaction(function () use ($data): Reservation {
            $attributes = $data->toAttributes();
            $attributes['reference'] = $this->referenceGenerator->generer();

            $excursion = Excursion::actif()->find($data->excursionId);

            if ($excursion !== null) {
                $attributes['photo_url'] = $excursion->photo;
                $attributes['photo_alt'] = $excursion->texteAlternatifPhoto();
            }

            $reservation = $this->repository->creer($attributes);
            $reservation->load('excursion');

            event(new ReservationCreee($reservation));

            return $reservation;
        });
    }
}
