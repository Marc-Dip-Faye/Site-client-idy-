<?php

namespace App\Services;

use App\Contracts\ReferenceGeneratorInterface;
use App\Contracts\ReservationRepositoryInterface;
use RuntimeException;

final class ReservationReferenceGenerator implements ReferenceGeneratorInterface
{
    private const ALPHABET = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';

    public function __construct(private readonly ReservationRepositoryInterface $repository) {}

    public function generer(): string
    {
        $date = now()->format('ymd');

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $random = '';
            for ($i = 0; $i < 5; $i++) {
                $random .= self::ALPHABET[random_int(0, strlen(self::ALPHABET) - 1)];
            }

            $reference = "TE-{$date}-{$random}";

            if (! $this->repository->referenceExiste($reference)) {
                return $reference;
            }
        }

        throw new RuntimeException('Impossible de générer une référence unique pour la réservation.');
    }
}
