<?php

namespace Database\Seeders;

use App\Models\Avis;
use App\Models\Excursion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AvisSeeder extends Seeder
{
    public function run(): void
    {
        if (Avis::query()->exists()) {
            return;
        }

        $excursionsParSlug = Excursion::query()->get()->keyBy('slug');

        foreach (config('teranga.avis', []) as $entree) {
            $slug = Str::slug((string) ($entree['lieu'] ?? ''));
            $excursion = $excursionsParSlug->get($slug);

            Avis::create([
                'excursion_id' => $excursion?->id,
                'nom' => $entree['nom'],
                'ville' => $entree['ville'] ?? null,
                'note' => (int) ($entree['note'] ?? 5),
                'commentaire' => $entree['texte'],
                'publie' => true,
            ]);
        }
    }
}
