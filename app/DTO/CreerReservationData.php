<?php

namespace App\DTO;

use App\Enums\StatutReservation;

final readonly class CreerReservationData
{
    public function __construct(
        public int $excursionId,
        public string $nom,
        public string $whatsapp,
        public ?string $email,
        public string $dateExcursion,
        public int $voyageurs,
        public ?string $lieuDepart,
        public ?string $message,
    ) {}

    public static function fromValidated(array $data): self
    {
        return new self(
            excursionId: (int) $data['excursion_id'],
            nom: $data['nom'],
            whatsapp: $data['whatsapp'],
            email: $data['email'] ?? null,
            dateExcursion: $data['date_excursion'],
            voyageurs: (int) $data['voyageurs'],
            lieuDepart: $data['lieu_depart'] ?? null,
            message: $data['message'] ?? null,
        );
    }

    public function toAttributes(): array
    {
        return [
            'excursion_id' => $this->excursionId,
            'nom' => $this->nom,
            'whatsapp' => $this->whatsapp,
            'email' => $this->email,
            'date_excursion' => $this->dateExcursion,
            'voyageurs' => $this->voyageurs,
            'lieu_depart' => $this->lieuDepart,
            'message' => $this->message,
            'statut' => StatutReservation::EnAttente,
        ];
    }
}
