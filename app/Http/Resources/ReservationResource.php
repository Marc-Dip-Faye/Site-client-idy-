<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReservationResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'reference' => $this->reference,
            'statut' => [
                'valeur' => $this->statut->value,
                'libelle' => $this->statut->label(),
            ],
            'excursion' => $this->whenLoaded('excursion', fn () => [
                'nom' => $this->excursion->nom,
                'slug' => $this->excursion->slug,
            ]),
            'photo' => $this->photo,
            'photo_alt' => $this->texteAlternatifPhoto(),
            'date_excursion' => $this->date_excursion->format('Y-m-d'),
            'voyageurs' => $this->voyageurs,
            'lieu_depart' => $this->lieu_depart,
        ];
    }
}
