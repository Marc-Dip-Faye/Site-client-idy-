<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ExcursionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'slug' => $this->slug,
            'nom' => $this->nom,
            'resume' => $this->resume,
            'scene' => $this->scene_symbol,
            'photo' => $this->photo,
            'photo_alt' => $this->texteAlternatifPhoto(),
            'galerie' => $this->galeriePhotos(),
            'badge' => $this->badge,
            'badge_couleur' => $this->badge_couleur,
            'note' => (float) $this->note,
            'avis' => (int) $this->avis_count,
            'groupe_max' => (int) $this->groupe_max,
            'niveau' => $this->niveau,
            'localisation' => $this->localisation,
            'region' => $this->region,
            'horaire_depart' => $this->horaire_depart,
            'inclus' => $this->inclus ?? [],
            'duree' => [
                'valeur' => $this->duree?->value,
                'libelle' => $this->duree?->label(),
            ],
            'categorie' => [
                'valeur' => $this->categorie?->value,
                'libelle' => $this->categorie?->nomCourt(),
                'couleur' => $this->categorie?->couleur(),
            ],
        ];
    }
}
