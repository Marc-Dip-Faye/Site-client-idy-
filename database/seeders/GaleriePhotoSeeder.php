<?php

namespace Database\Seeders;

use App\Models\GaleriePhoto;
use Illuminate\Database\Seeder;

class GaleriePhotoSeeder extends Seeder
{
    public function run(): void
    {
        $photos = [
            [
                'titre' => 'Pause déjeuner les pieds dans le sable',
                'legende' => 'Déjeuner convivial sous les parasols au bord de l’océan.',
                'categorie' => 'Moments',
                'lieu' => 'Bord de mer',
                'photo_url' => '/photo/galerie/idy-dejeuner-parasols-plage.jpg',
            ],
            [
                'titre' => 'Souvenir de sortie en bord de mer',
                'legende' => 'Idrisse avec un groupe de voyageuses sur la plage face aux pirogues.',
                'categorie' => 'Moments',
                'lieu' => 'Sénégal',
                'photo_url' => '/photo/galerie/idy-groupe-plage-pirogues.jpg',
            ],
            [
                'titre' => 'Rencontre sur la côte sénégalaise',
                'legende' => 'Halte chaleureuse sur la plage au rythme des échanges locaux.',
                'categorie' => 'Moments',
                'lieu' => 'Littoral sénégalais',
                'photo_url' => '/photo/galerie/idy-rencontre-plage-senegal.jpg',
            ],
            [
                'titre' => 'Partage et sourires sur la plage',
                'legende' => 'Moment de convivialité en groupe au bord de l’océan.',
                'categorie' => 'Moments',
                'lieu' => 'Sénégal',
                'photo_url' => '/photo/galerie/idy-equipe-voyageurs-plage.jpg',
            ],
            [
                'titre' => 'Découverte de l’artisanat local',
                'legende' => 'Rencontre autour des étals d’artisanat et tissus traditionnels.',
                'categorie' => 'Artisanat',
                'lieu' => 'Marché artisanal',
                'photo_url' => '/photo/galerie/idy-marche-artisanal-rencontre.jpg',
            ],
            [
                'titre' => 'Sortie en famille dans le sable',
                'legende' => 'Souvenir d’excursion en famille aux côtés d’un dromadaire.',
                'categorie' => 'Aventure',
                'lieu' => 'Sénégal',
                'photo_url' => '/photo/galerie/famille-dromadaire-sable.jpg',
            ],
            [
                'titre' => 'Ambiance conviviale au bord de l’eau',
                'legende' => 'Table partagée au soleil face à la mer.',
                'categorie' => 'Moments',
                'lieu' => 'Bord de mer',
                'photo_url' => '/photo/galerie/dejeuner-bord-eau-soleil.jpg',
            ],
            [
                'titre' => 'Traversée en bateau',
                'legende' => 'Départ sur l’eau en direction de l’île.',
                'categorie' => 'Culture',
                'lieu' => 'En mer',
                'photo_url' => '/photo/galerie/traversee-bateau-excursion.jpg',
            ],
            [
                'titre' => 'Pause détente sur le littoral',
                'legende' => 'Instant d’échange et de détente sur la plage.',
                'categorie' => 'Nature',
                'lieu' => 'Littoral sénégalais',
                'photo_url' => '/photo/galerie/echange-plage-littoral.jpg',
            ],
            [
                'titre' => 'Idrisse, votre guide officiel sur le terrain',
                'legende' => 'Toujours le sourire pour vous faire découvrir le Sénégal.',
                'categorie' => 'Moments',
                'lieu' => 'Sénégal',
                'photo_url' => '/photo/galerie/idy-guide-marche-sourire.jpg',
            ],
        ];

        $urls = [];

        foreach ($photos as $ordre => $photo) {
            $urls[] = $photo['photo_url'];

            GaleriePhoto::updateOrCreate(
                ['photo_url' => $photo['photo_url']],
                array_merge($photo, [
                    'ordre' => $ordre,
                    'actif' => true,
                ]),
            );
        }

        // Masque d'éventuelles anciennes photos externes de démonstration sans supprimer les uploads d'Idy.
        GaleriePhoto::whereNotIn('photo_url', $urls)
            ->where('photo_url', 'not like', '/storage/%')
            ->update(['actif' => false]);
    }
}
