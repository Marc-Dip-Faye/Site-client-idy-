<?php

namespace Database\Seeders;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Destination;
use App\Models\Excursion;
use App\Support\CatalogueCache;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExcursionSeeder extends Seeder
{
    public function run(): void
    {
        $photos = $this->photos();
        $slugs = [];

        foreach ($this->catalogue() as $ordre => $donnees) {
            $slug = Str::slug($donnees['nom']);
            $slugs[] = $slug;
            $fichiers = $photos[$slug] ?? [];

            $couverture = $fichiers[0] ?? null;
            $photoCredit = $couverture !== null ? [
                'auteur' => $couverture[2],
                'licence' => $couverture[3],
                'licence_url' => $couverture[4],
                'source' => $this->source($couverture[0]),
            ] : null;

            // La première photo sert de couverture, les suivantes de galerie.
            $galerie = [];
            foreach (array_slice($fichiers, 1) as [$fichier, $legende, $auteur, $licence, $licenceUrl]) {
                $galerie[] = [
                    'url' => $this->url($fichier),
                    'legende' => $legende,
                    'auteur' => $auteur,
                    'licence' => $licence,
                    'licence_url' => $licenceUrl,
                    'source' => $this->source($fichier),
                ];
            }

            Excursion::updateOrCreate(
                ['slug' => $slug],
                array_merge($donnees, [
                    'photo_url' => $couverture !== null ? $this->url($couverture[0]) : null,
                    'photo_alt' => $couverture[1] ?? $donnees['nom'],
                    'photo_credit' => $photoCredit,
                    'galerie' => $galerie,
                    'note' => null,      // pas de fausse note
                    'avis_count' => 0,   // pas de faux avis
                    'ordre' => $ordre,
                    'actif' => true,
                    'image' => null,
                ]),
            );
        }

        // Les anciens lieux sont masqués, pas supprimés (réservations liées).
        Excursion::whereNotIn('slug', $slugs)->update(['actif' => false]);

        $this->synchroniserDestinations($photos);
        CatalogueCache::oublier();
    }

    /**
     * Crée ou met à jour uniquement les 4 régions utilisées par ces 9 excursions,
     * en réutilisant leurs photos Wikimedia Commons vérifiées (aucune image inventée).
     *
     * @param  array<string, array<int, array{0: string, 1: string, 2: string, 3: string, 4: ?string}>>  $photos
     */
    private function synchroniserDestinations(array $photos): void
    {
        $regions = [
            [
                'nom' => 'Dakar',
                'accroche' => 'Île de Gorée, Monument de la Renaissance, Parc de Hann et Lac Rose',
                'photo' => $photos['ile-de-goree'][0] ?? null,
                'scene' => 'scene-goree',
                'couleur' => '#1F5C60',
            ],
            [
                'nom' => 'Thiès',
                'accroche' => 'Joal-Fadiouth et Réserve de Bandia',
                'photo' => $photos['joal-fadiouth-lile-aux-coquillages'][0] ?? null,
                'scene' => 'scene-safari',
                'couleur' => '#A9553B',
            ],
            [
                'nom' => 'Fatick',
                'accroche' => 'Mangroves, bolongs et îles du delta du Saloum',
                'photo' => $photos['iles-du-saloum'][0] ?? null,
                'scene' => 'scene-saloum',
                'couleur' => '#16494C',
            ],
            [
                'nom' => 'Saint-Louis',
                'accroche' => 'Pont Faidherbe, île historique et patrimoine UNESCO',
                'photo' => $photos['saint-louis'][0] ?? null,
                'scene' => 'scene-saintlouis',
                'couleur' => '#17262F',
            ],
        ];

        $slugsRegions = [];

        foreach ($regions as $ordre => $region) {
            $slug = Str::slug($region['nom']);
            $slugsRegions[] = $slug;
            $photo = $region['photo'];

            Destination::updateOrCreate(
                ['slug' => $slug],
                [
                    'nom' => $region['nom'],
                    'accroche' => $region['accroche'],
                    'photo_url' => $photo !== null ? $this->url($photo[0]) : null,
                    'photo_alt' => $photo[1] ?? $region['nom'],
                    'scene' => $region['scene'],
                    'couleur' => $region['couleur'],
                    'ordre' => $ordre,
                    'actif' => true,
                ],
            );
        }

        Destination::whereNotIn('slug', $slugsRegions)->update(['actif' => false]);
    }

    private function url(string $fichier): string
    {
        return 'https://commons.wikimedia.org/wiki/Special:FilePath/'.rawurlencode($fichier).'?width=1600';
    }

    private function source(string $fichier): string
    {
        return 'https://commons.wikimedia.org/wiki/File:'.rawurlencode(str_replace(' ', '_', $fichier));
    }

    /**
     * Fichiers Wikimedia Commons vérifiés : [nom exact du fichier, légende, auteur, licence, URL de licence].
     *
     * @return array<string, array<int, array{0: string, 1: string, 2: string, 3: string, 4: ?string}>>
     */
    private function photos(): array
    {
        return [
            'ile-de-goree' => [
                ['Couleur de Gorée.jpg', 'Couleurs de l’île de Gorée', 'Issiaga0', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Dakar - Vue de Gorée (1).JPG', 'Vue de Gorée', 'Remi Jouan', 'CC BY 3.0', 'https://creativecommons.org/licenses/by/3.0'],
                ['Côtes de l\'île de Gorée au Sénégal 01.jpg', 'Côte de Gorée', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Coucher de soleil sur l\'île de Gorée 2.JPG', 'Coucher de soleil sur Gorée', 'Fawaz.tairou', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
            ],
            'iles-du-saloum' => [
                ['Pirogue au delta du Saloum 03.jpg', 'Pirogue dans le delta du Saloum', 'Mouhamadoulmansour', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Mangroves.Delta du Saloum.jpg', 'Mangroves du delta', 'Fatimetouu', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
                ['Parc national du delta du Saloum.jpg', 'Parc national du delta du Saloum', 'Fatimetouu', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
            ],
            'monument-de-la-renaissance-africaine' => [
                ['African_Renaissance_Monument_Dakar_2025.jpg', 'Monument de la Renaissance africaine à Dakar', 'Gromane', 'CC0', 'https://creativecommons.org/publicdomain/zero/1.0/'],
                ['The_African_Renaissance_Monument.jpg', 'La statue du Monument de la Renaissance africaine', 'Richard N Horne', 'CC BY 4.0', 'https://creativecommons.org/licenses/by/4.0'],
            ],
            'parc-de-hann' => [
                ['HannParc10.JPG', 'Parc forestier de Hann', 'Ji-Elle', 'Domaine public', null],
                ['Cormoran du Parc Forestier et Zoologique de Hann Sénégal 01.jpg', 'Cormoran au parc de Hann', 'Pacocreat', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
            ],
            'saint-louis' => [
                ['Pont Faidherbe à Saint-Louis au Sénégal 01.jpg', 'Le pont Faidherbe à Saint-Louis', 'Fawaz.tairou', 'CC BY 4.0', 'https://creativecommons.org/licenses/by/4.0'],
                ['Saintlouis pont Faidherbe.jpg', 'Travées du pont Faidherbe', 'Manu25', 'CC BY-SA 4.0', 'https://creativecommons.org/licenses/by-sa/4.0'],
            ],
            'joal-fadiouth-lile-aux-coquillages' => [
                ['Fadiout.jpg', 'Fadiouth, l’île aux coquillages', 'PIerre.Lescanne', 'CC BY-SA 1.0', 'https://creativecommons.org/licenses/by-sa/1.0'],
                ['Pont joal 1.png', 'Pont de Joal-Fadiouth', 'Tafsir207', 'CC0', 'https://creativecommons.org/publicdomain/zero/1.0/'],
                ['CoquillagesFadiouth.jpg', 'Coquillages de Fadiouth', 'seriocomico', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0'],
                ['Pirogue joal.jpg', 'Pirogue à Joal', 'Tafsir207', 'CC0', 'https://creativecommons.org/publicdomain/zero/1.0/'],
            ],
            'lac-rose' => [
                ['Salt collector in Lake Retba.jpg', 'Récolte du sel au Lac Rose', 'Ferdinand Reus', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0'],
            ],
            'reserve-de-bandia' => [
                ['BandiaLandscape.jpg', 'Paysage de la réserve de Bandia', 'kumar303', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0'],
                ['Taurotragus oryx (Bovidae) (49333539167).jpg', 'Élan du Cap à Bandia', 'Dr. Alexey Yakovlev', 'CC BY-SA 2.0', 'https://creativecommons.org/licenses/by-sa/2.0'],
            ],
        ];
    }

    /**
     * Horaires de départ, inclusions, tailles de groupe et niveaux :
     * à faire valider par le guide avant la mise en ligne.
     *
     * @return array<int, array<string, mixed>>
     */
    private function catalogue(): array
    {
        return [
            [
                'nom' => 'Île de Gorée',
                'region' => 'Dakar',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'Traversée en chaloupe vers une île classée à l’UNESCO et visite de la Maison des Esclaves.',
                'description' => "À une vingtaine de minutes de Dakar en chaloupe, Gorée est un haut lieu de mémoire de la traite négrière, inscrit au patrimoine mondial de l’UNESCO.\n\nOn y parcourt les ruelles à pied et on visite la Maison des Esclaves, fermée le lundi et à la mi-journée. Prévoyez une pièce d’identité pour l’embarquement.",
                'localisation' => 'Île de Gorée, au large de Dakar',
                'inclus' => ['Guide accompagnateur', 'Traversée en chaloupe', 'Entrée de la Maison des Esclaves'],
                'badge' => 'Patrimoine UNESCO',
                'badge_color' => 'linear-gradient(120deg,#0E7BA6,#0A4A66)',
                'groupe_max' => 12,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-goree',
            ],
            [
                'nom' => 'Îles du Saloum',
                'region' => 'Fatick',
                'categorie' => CategorieExcursion::Nature,
                'duree' => DureeExcursion::PlusieursJours,
                'horaire_depart' => 'Environ 7 h',
                'resume' => 'Mangroves, bolongs et villages de pêcheurs dans un delta classé à l’UNESCO.',
                'description' => "Le delta du Saloum est un dédale de bras de mer, d’îles et de mangroves, inscrit au patrimoine mondial de l’UNESCO depuis 2011.\n\nLa découverte se fait en pirogue, entre villages de pêcheurs, amas coquilliers et oiseaux du parc national.",
                'localisation' => 'Delta du Saloum, région de Fatick',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Balade en pirogue', 'Hébergement en campement'],
                'badge' => 'Coup de cœur',
                'badge_color' => 'linear-gradient(120deg,#F5A83C,#EE7A3D)',
                'groupe_max' => 10,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-saloum',
            ],
            [
                'nom' => 'Monument de la Renaissance africaine',
                'region' => 'Dakar',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::DemiJournee,
                'horaire_depart' => 'Environ 15 h',
                'resume' => 'La grande statue de bronze des Mamelles et sa vue sur Dakar et l’océan.',
                'description' => "Inauguré en 2010, ce monument de bronze d’une cinquantaine de mètres domine Dakar depuis l’une des collines des Mamelles.\n\nLa visite permet de découvrir son histoire et de profiter du panorama sur la ville et l’Atlantique.",
                'localisation' => 'Ouakam, Dakar',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Entrée du monument'],
                'badge' => null,
                'badge_color' => null,
                'groupe_max' => 12,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-cap',
            ],
            [
                'nom' => 'Parc de Hann',
                'region' => 'Dakar',
                'categorie' => CategorieExcursion::Nature,
                'duree' => DureeExcursion::DemiJournee,
                'horaire_depart' => 'Environ 9 h',
                'resume' => 'Balade ombragée dans le grand poumon vert de Dakar.',
                'description' => "Créé en 1903, le parc forestier et zoologique de Hann s’étend sur une soixantaine d’hectares au cœur de Dakar.\n\nLa promenade passe par la forêt, les allées arborées et le lac, avec ses oiseaux.",
                'localisation' => 'Hann Bel-Air, Dakar',
                'inclus' => ['Transport', 'Guide accompagnateur'],
                'badge' => null,
                'badge_color' => null,
                'groupe_max' => 12,
                'niveau' => 'Facile',
                'scene' => 'scene-safari',
            ],
            [
                'nom' => 'Saint-Louis',
                'region' => 'Saint-Louis',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::PlusieursJours,
                'horaire_depart' => 'Environ 7 h',
                'resume' => 'L’ancienne capitale, son pont Faidherbe et son île classée à l’UNESCO.',
                'description' => "Bâtie sur une île du fleuve Sénégal, Saint-Louis est inscrite au patrimoine mondial de l’UNESCO depuis 2000.\n\nOn y entre par le pont Faidherbe avant de flâner entre les quais et les maisons d’architecture coloniale.",
                'localisation' => 'Saint-Louis',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Visite guidée', 'Hébergement'],
                'badge' => 'Patrimoine UNESCO',
                'badge_color' => 'linear-gradient(120deg,#0E7BA6,#0A4A66)',
                'groupe_max' => 12,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-saintlouis',
            ],
            [
                'nom' => 'Joal-Fadiouth, l’île aux coquillages',
                'region' => 'Thiès',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'Une île de coquillages reliée à Joal par un pont de bois.',
                'description' => "Fadiouth est une île faite d’amas de coquillages, reliée à Joal par une passerelle en bois.\n\nOn y découvre ses ruelles, son cimetière de coquillages et ses greniers sur pilotis.",
                'localisation' => 'Joal-Fadiouth, région de Thiès',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Visite guidée de l’île'],
                'badge' => null,
                'badge_color' => null,
                'groupe_max' => 12,
                'niveau' => 'Facile',
                'scene' => 'scene-saloum',
            ],
            [
                'nom' => 'Lac Rose',
                'region' => 'Dakar',
                'categorie' => CategorieExcursion::Aventure,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'Le lac Retba, ses récolteurs de sel et les dunes voisines.',
                'description' => "À une trentaine de kilomètres de Dakar, le lac Retba doit sa teinte à une algue microscopique qui se développe dans une eau très salée.\n\nAprès les inondations de 2022, la couleur est revenue et la récolte du sel a repris. L’intensité du rose varie selon la saison et la météo.",
                'localisation' => 'Niaga, près de Dakar',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Balade sur les dunes'],
                'badge' => null,
                'badge_color' => null,
                'groupe_max' => 12,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-lacrose',
            ],
            [
                'nom' => 'Réserve de Bandia',
                'region' => 'Thiès',
                'categorie' => CategorieExcursion::Nature,
                'duree' => DureeExcursion::DemiJournee,
                'horaire_depart' => 'Environ 9 h',
                'resume' => 'Safari en véhicule parmi les girafes, rhinocéros, zèbres et antilopes.',
                'description' => "La réserve de Bandia couvre environ 3 500 hectares de savane et de baobabs, où les animaux vivent en semi-liberté.\n\nLa visite se fait en véhicule avec un guide, à la rencontre des girafes, rhinocéros blancs, zèbres, antilopes et singes.",
                'localisation' => 'Réserve de Bandia, région de Thiès',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Safari 4x4', 'Entrée de la réserve'],
                'badge' => 'Safari',
                'badge_color' => 'linear-gradient(120deg,#0F8A7A,#0A6285)',
                'groupe_max' => 8,
                'niveau' => 'Facile',
                'scene' => 'scene-safari',
            ],
        ];
    }
}
