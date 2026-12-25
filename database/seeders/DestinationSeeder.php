<?php

namespace Database\Seeders;

use App\Models\Destination;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DestinationSeeder extends Seeder
{
    public function run(): void
    {
        $ordre = 0;

        foreach (config('teranga.regions', []) as $nom => $meta) {
            Destination::updateOrCreate(
                ['slug' => Str::slug($nom)],
                [
                    'nom' => $nom,
                    'accroche' => $meta['accroche'] ?? 'Excursions au départ de '.$nom,
                    'photo_url' => $meta['photo'] ?? null,
                    'photo_alt' => $meta['photo_alt'] ?? $nom,
                    'scene' => $meta['scene'] ?? 'scene-hero',
                    'couleur' => $meta['couleur'] ?? '#1F5C60',
                    'ordre' => $ordre++,
                    'actif' => true,
                ],
            );
        }
    }
}
