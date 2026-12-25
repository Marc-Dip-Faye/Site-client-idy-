<?php

namespace Database\Seeders;

use App\Models\GaleriePhoto;
use Illuminate\Database\Seeder;

class GaleriePhotoSeeder extends Seeder
{
    public function run(): void
    {
        if (GaleriePhoto::query()->exists()) {
            return;
        }

        $photos = [
            [
                'titre' => 'Ruelles colorées de Gorée',
                'legende' => 'Balade matinale au cœur des façades ocres et bougainvilliers de l’île de Gorée.',
                'categorie' => 'Culture',
                'lieu' => 'Île de Gorée',
                'photo_url' => 'https://images.unsplash.com/photo-1758061290777-33c64d1e8369?auto=format&fit=crop&w=1440&q=80',
            ],
            [
                'titre' => 'Pirogue dans la mangrove',
                'legende' => 'Navigation tranquille entre les bolongs du delta du Saloum.',
                'categorie' => 'Nature',
                'lieu' => 'Delta du Saloum',
                'photo_url' => 'https://images.unsplash.com/photo-1528046652967-217fde4a4529?auto=format&fit=crop&w=1440&q=80',
            ],
            [
                'titre' => 'Dunes dorées de Lompoul',
                'legende' => 'Lumière de fin d’après-midi avant le bivouac sous les étoiles.',
                'categorie' => 'Aventure',
                'lieu' => 'Désert de Lompoul',
                'photo_url' => 'https://images.pexels.com/photos/3880383/pexels-photo-3880383.jpeg?auto=compress&cs=tinysrgb&w=1440',
            ],
            [
                'titre' => 'Retour des pêcheurs sur la côte',
                'legende' => 'Pirogues traditionnelles sur la plage et ambiance chaleureuse du littoral.',
                'categorie' => 'Moments',
                'lieu' => 'Petite Côte',
                'photo_url' => 'https://images.pexels.com/photos/18189694/pexels-photo-18189694.jpeg?auto=compress&cs=tinysrgb&w=1440',
            ],
            [
                'titre' => 'Eaux roses du lac Retba',
                'legende' => 'Récolte artisanale du sel sur les berges du célèbre Lac Rose.',
                'categorie' => 'Aventure',
                'lieu' => 'Lac Rose',
                'photo_url' => 'https://images.pexels.com/photos/33802372/pexels-photo-33802372.jpeg?auto=compress&cs=tinysrgb&w=1440',
            ],
            [
                'titre' => 'Architecture de Saint-Louis',
                'legende' => 'Balcons coloniaux et rues historiques de l’ancienne capitale.',
                'categorie' => 'Culture',
                'lieu' => 'Saint-Louis',
                'photo_url' => 'https://images.unsplash.com/photo-1758061324477-a152aa3a7b0e?auto=format&fit=crop&w=1440&q=80',
            ],
            [
                'titre' => 'Couleurs et saveurs des marchés',
                'legende' => 'Rencontres avec les artisans et commerçants locaux.',
                'categorie' => 'Artisanat',
                'lieu' => 'Ngueniène & Dakar',
                'photo_url' => 'https://images.pexels.com/photos/18189720/pexels-photo-18189720.jpeg?auto=compress&cs=tinysrgb&w=1440',
            ],
            [
                'titre' => 'Safari au cœur de la brousse',
                'legende' => 'Observation de la faune sauvage en véhicule tout-terrain.',
                'categorie' => 'Nature',
                'lieu' => 'Réserve de Fathala',
                'photo_url' => 'https://images.pexels.com/photos/11760799/pexels-photo-11760799.jpeg?auto=compress&cs=tinysrgb&w=1440',
            ],
            [
                'titre' => 'Débarcadère et baie de Gorée',
                'legende' => 'Arrivée en chaloupe face aux eaux claires de la baie.',
                'categorie' => 'Moments',
                'lieu' => 'Île de Gorée',
                'photo_url' => 'https://images.unsplash.com/photo-1773771795720-6c7b6626c4a5?auto=format&fit=crop&w=1440&q=80',
            ],
        ];

        foreach ($photos as $ordre => $photo) {
            GaleriePhoto::create(array_merge($photo, [
                'ordre' => $ordre,
                'actif' => true,
            ]));
        }
    }
}
