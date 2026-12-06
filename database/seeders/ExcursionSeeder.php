<?php

namespace Database\Seeders;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Excursion;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ExcursionSeeder extends Seeder
{
    public function run(): void
    {
        $photos = $this->photos();

        foreach ($this->catalogue() as $ordre => $donnees) {
            $slug = Str::slug($donnees['nom']);

            Excursion::updateOrCreate(
                ['slug' => $slug],
                array_merge($donnees, $photos[$slug] ?? [], ['ordre' => $ordre, 'actif' => true, 'image' => null]),
            );
        }
    }

    /**
     * Liens photographiques de démonstration, remplacés par Mounio en production.
     *
     * @return array<string, array<string, mixed>>
     */
    private function photos(): array
    {
        $pexels = 'https://images.pexels.com/photos/%s/pexels-photo-%s.jpeg?auto=compress&cs=tinysrgb&w=1800';
        $unsplash = 'https://images.unsplash.com/%s?auto=format&fit=crop&w=1800&q=80';

        return [
            'dakar' => [
                'photo_url' => sprintf($pexels, '10949164', '10949164'),
                'photo_alt' => 'Monument de la Renaissance africaine et corniche de Dakar',
                'galerie' => [
                    ['url' => sprintf($pexels, '18189731', '18189731'), 'legende' => 'Retour de pêche sur la corniche'],
                    ['url' => sprintf($pexels, '18189706', '18189706'), 'legende' => 'Front de mer de Dakar'],
                    ['url' => sprintf($pexels, '18189720', '18189720'), 'legende' => 'Marché de la médina'],
                ],
            ],
            'ile-de-goree' => [
                'photo_url' => sprintf($unsplash, 'photo-1758061290777-33c64d1e8369'),
                'photo_alt' => 'Ruelle de l’île de Gorée et ses façades colorées',
                'galerie' => [
                    ['url' => sprintf($unsplash, 'photo-1554234524-2269ac1bc322'), 'legende' => 'Maison coloniale, île de Gorée'],
                    ['url' => sprintf($unsplash, 'photo-1528047705243-ebb19baf436f'), 'legende' => 'Façades de la rue principale'],
                    ['url' => sprintf($unsplash, 'photo-1773771795720-6c7b6626c4a5'), 'legende' => 'Débarcadère et baie de Gorée'],
                ],
            ],
            'lac-rose' => [
                'photo_url' => sprintf($pexels, '33802372', '33802372'),
                'photo_alt' => 'Berges du lac Retba et récolte du sel',
                'galerie' => [
                    ['url' => sprintf($pexels, '33802362', '33802362'), 'legende' => 'Eaux du lac Retba'],
                    ['url' => sprintf($pexels, '8766122', '8766122'), 'legende' => 'Piquets des salines'],
                ],
            ],
            'reserve-de-bandia' => [
                'photo_url' => sprintf($pexels, '13242022', '13242022'),
                'photo_alt' => 'Éléphants dans la savane, réserve de Bandia',
                'galerie' => [
                    ['url' => sprintf($pexels, '39332308', '39332308'), 'legende' => 'Troupeau dans la brousse'],
                    ['url' => sprintf($pexels, '11760799', '11760799'), 'legende' => 'Safari en véhicule découvert'],
                ],
            ],
            'marche-de-ngueniene' => [
                'photo_url' => sprintf($pexels, '18189720', '18189720'),
                'photo_alt' => 'Étal coloré d’un marché sénégalais',
                'galerie' => [
                    ['url' => sprintf($pexels, '33337889', '33337889'), 'legende' => 'Artisan au travail'],
                    ['url' => sprintf($pexels, '18189700', '18189700'), 'legende' => 'Échanges au marché'],
                ],
            ],
            'joal-fadiouth-lile-aux-coquillages' => [
                'photo_url' => sprintf($pexels, '18189694', '18189694'),
                'photo_alt' => 'Plage et pirogues de pêcheurs près de Joal-Fadiouth',
                'galerie' => [
                    ['url' => sprintf($pexels, '11385115', '11385115'), 'legende' => 'Pirogue colorée sur la plage'],
                    ['url' => sprintf($pexels, '18189731', '18189731'), 'legende' => 'Retour des pêcheurs'],
                ],
            ],
            'delta-du-saloum' => [
                'photo_url' => sprintf($unsplash, 'photo-1528046652967-217fde4a4529'),
                'photo_alt' => 'Pirogue dans les chenaux de mangrove du delta du Saloum',
                'galerie' => [
                    ['url' => sprintf($pexels, '3217969', '3217969'), 'legende' => 'Mangrove vue du ciel'],
                    ['url' => sprintf($pexels, '40772617', '40772617'), 'legende' => 'Chenal et village de pêcheurs'],
                ],
            ],
            'desert-de-lompoul' => [
                'photo_url' => sprintf($pexels, '3880383', '3880383'),
                'photo_alt' => 'Dune de sable du désert de Lompoul',
                'galerie' => [
                    ['url' => sprintf($pexels, '2245436', '2245436'), 'legende' => 'Crête de dune au couchant'],
                    ['url' => sprintf($pexels, '16044765', '16044765'), 'legende' => 'Sable et lumière du matin'],
                ],
            ],
            'reserve-de-fathala' => [
                'photo_url' => sprintf($pexels, '39332308', '39332308'),
                'photo_alt' => 'Troupeau d’éléphants dans la réserve de Fathala',
                'galerie' => [
                    ['url' => sprintf($pexels, '13242022', '13242022'), 'legende' => 'Safari dans la réserve'],
                    ['url' => sprintf($pexels, '11760799', '11760799'), 'legende' => 'Observation en 4x4'],
                ],
            ],
            'saint-louis' => [
                'photo_url' => sprintf($unsplash, 'photo-1758061324477-a152aa3a7b0e'),
                'photo_alt' => 'Rue de Saint-Louis et son architecture coloniale',
                'galerie' => [
                    ['url' => sprintf($unsplash, 'photo-1758061398870-a86a0fa1a6c3'), 'legende' => 'Rue animée de Saint-Louis'],
                    ['url' => sprintf($pexels, '18189701', '18189701'), 'legende' => 'Maisons coloniales du fleuve'],
                ],
            ],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private function catalogue(): array
    {
        return [
            [
                'nom' => 'Dakar',
                'region' => 'Dakar',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 9 h',
                'resume' => 'Découvrez la capitale sénégalaise, entre marchés animés, musées et corniche atlantique.',
                'description' => "Dakar est une ville de contrastes où l'énergie urbaine rencontre l'océan Atlantique. On y découvre des marchés colorés, des musées et une corniche animée.\n\nUne journée pour sentir le pouls de la capitale, entre patrimoine historique et vie quotidienne sénégalaise.",
                'localisation' => 'Dakar, capitale du Sénégal',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Entrées des musées'],
                'badge' => null,
                'badge_color' => null,
                'note' => 4.6,
                'avis_count' => 128,
                'groupe_max' => 12,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-cap',
            ],
            [
                'nom' => 'Île de Gorée',
                'region' => 'Dakar',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'Traversée en chaloupe vers l\'île classée UNESCO, ruelles colorées et Maison des Esclaves.',
                'description' => "Gorée est une petite île chargée d'histoire, classée au patrimoine mondial de l'UNESCO. Ses ruelles colorées et sa Maison des Esclaves racontent un passé essentiel.\n\nLa traversée en chaloupe et la visite guidée offrent un moment de recueillement et de découverte.",
                'localisation' => 'Île de Gorée, au large de Dakar',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Traversée en chaloupe', 'Entrée de la Maison des Esclaves'],
                'badge' => 'Patrimoine UNESCO',
                'badge_color' => 'linear-gradient(120deg,#0E7BA6,#0A4A66)',
                'note' => 4.9,
                'avis_count' => 324,
                'groupe_max' => 12,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-goree',
            ],
            [
                'nom' => 'Lac Rose',
                'region' => 'Dakar',
                'categorie' => CategorieExcursion::Aventure,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'Le lac aux reflets roses, les dunes de Niaga et les salines où le sel se récolte à la main.',
                'description' => "Le Lac Rose doit sa couleur à des micro-organismes et aux salines qui l'entourent. Les dunes de Niaga offrent un paysage désertique saisissant.\n\nOn y observe la récolte du sel à la main et on profite d'une balade sur les dunes.",
                'localisation' => 'Niaga, à environ 35 km de Dakar',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Balade sur les dunes'],
                'badge' => null,
                'badge_color' => null,
                'note' => 4.7,
                'avis_count' => 186,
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
                'resume' => 'Safari au cœur de la brousse : girafes, rhinocéros, zèbres et antilopes dans la réserve.',
                'description' => "La réserve de Bandia abrite une faune variée dans un cadre de brousse préservée. En véhicule de safari, on observe girafes, rhinocéros et zèbres.\n\nUne demi-journée pour une rencontre encadrée avec la nature sénégalaise.",
                'localisation' => 'Réserve de Bandia, région de Thiès',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Safari 4x4', 'Entrée de la réserve'],
                'badge' => 'Safari',
                'badge_color' => 'linear-gradient(120deg,#0F8A7A,#0A6285)',
                'note' => 4.8,
                'avis_count' => 212,
                'groupe_max' => 8,
                'niveau' => 'Facile',
                'scene' => 'scene-safari',
            ],
            [
                'nom' => 'Marché de Ngueniène',
                'region' => 'Thiès',
                'categorie' => CategorieExcursion::Artisanat,
                'duree' => DureeExcursion::DemiJournee,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'Ambiance d\'un marché local : produits de la mer, artisanat et vie quotidienne près de Mbour.',
                'description' => "Ce marché local près de Mbour réunit pêcheurs et artisans dans une atmosphère vivante. On y trouve produits de la mer et artisanat du quotidien.\n\nUne immersion dans la vie locale et les échanges chaleureux de la région.",
                'localisation' => 'Ngueniène, près de Mbour',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Dégustation sur le marché'],
                'badge' => null,
                'badge_color' => null,
                'note' => 4.4,
                'avis_count' => 64,
                'groupe_max' => 10,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-cap',
            ],
            [
                'nom' => 'Joal-Fadiouth, l\'île aux coquillages',
                'region' => 'Thiès',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'L\'île aux coquillages reliée par un pont de bois, ses greniers sur pilotis et son cimetière.',
                'description' => "Joal-Fadiouth est une île unique, construite sur des coquillages et reliée au continent par un pont de bois. Ses greniers sur pilotis et son cimetière étonnent.\n\nUne journée pour découvrir ce lieu singulier et son histoire maritime.",
                'localisation' => 'Joal-Fadiouth, région de Thiès',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Visite guidée de l\'île'],
                'badge' => null,
                'badge_color' => null,
                'note' => 4.7,
                'avis_count' => 143,
                'groupe_max' => 12,
                'niveau' => 'Facile',
                'scene' => 'scene-saloum',
            ],
            [
                'nom' => 'Delta du Saloum',
                'region' => 'Fatick',
                'categorie' => CategorieExcursion::Nature,
                'duree' => DureeExcursion::PlusieursJours,
                'horaire_depart' => 'Environ 7 h',
                'resume' => 'Mangrove, îles et villages de pêcheurs dans un delta classé au patrimoine mondial.',
                'description' => "Le delta du Saloum est un labyrinthe de mangrove et d'îles, classé au patrimoine mondial de l'UNESCO. On y navigue entre villages de pêcheurs.\n\nUn séjour pour observer la faune et la vie locale au fil de l'eau.",
                'localisation' => 'Delta du Saloum, région de Fatick',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Pirogue privée', 'Hébergement en campement', 'Pension complète'],
                'badge' => 'Coup de cœur',
                'badge_color' => 'linear-gradient(120deg,#F5A83C,#EE7A3D)',
                'note' => 4.9,
                'avis_count' => 268,
                'groupe_max' => 10,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-saloum',
            ],
            [
                'nom' => 'Désert de Lompoul',
                'region' => 'Louga',
                'categorie' => CategorieExcursion::Aventure,
                'duree' => DureeExcursion::PlusieursJours,
                'horaire_depart' => 'Environ 8 h',
                'resume' => 'Dunes de sable et bivouac sous les étoiles dans le désert de Lompoul.',
                'description' => "Le désert de Lompoul offre des dunes de sable et des nuits sous les étoiles. On y vit l'expérience d'un bivouac saharien.\n\nUn séjour pour découvrir le désert et la sérénité des grands espaces.",
                'localisation' => 'Désert de Lompoul, région de Louga',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Nuit en bivouac', 'Dîner aux lanternes'],
                'badge' => 'Bivouac',
                'badge_color' => 'linear-gradient(120deg,#0A5E80,#06334A)',
                'note' => 4.8,
                'avis_count' => 197,
                'groupe_max' => 12,
                'niveau' => 'Modéré',
                'scene' => 'scene-lompoul',
            ],
            [
                'nom' => 'Réserve de Fathala',
                'region' => 'Fatick',
                'categorie' => CategorieExcursion::Nature,
                'duree' => DureeExcursion::Journee,
                'horaire_depart' => 'Environ 7 h',
                'resume' => 'Safari dans la réserve de Fathala : girafes, rhinocéros et faune sauvage.',
                'description' => "La réserve de Fathala propose un safari à la journée pour observer la faune sauvage. Girafes et rhinocéros font partie du paysage.\n\nUne expérience nature encadrée au cœur de la brousse sénégalaise.",
                'localisation' => 'Réserve de Fathala, région de Fatick',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Safari 4x4', 'Déjeuner au lodge'],
                'badge' => null,
                'badge_color' => null,
                'note' => 4.7,
                'avis_count' => 155,
                'groupe_max' => 8,
                'niveau' => 'Facile',
                'scene' => 'scene-safari',
            ],
            [
                'nom' => 'Saint-Louis',
                'region' => 'Saint-Louis',
                'categorie' => CategorieExcursion::Culture,
                'duree' => DureeExcursion::PlusieursJours,
                'horaire_depart' => 'Environ 7 h',
                'resume' => 'Ville coloniale classée UNESCO, pont Faidherbe et ambiance créole au bord du fleuve.',
                'description' => "Saint-Louis est une ville historique classée au patrimoine mondial de l'UNESCO. Son pont Faidherbe et ses maisons coloniales racontent le passé.\n\nUn séjour pour flâner dans les ruelles et profiter de l'ambiance créole.",
                'localisation' => 'Saint-Louis, ville historique',
                'inclus' => ['Transport', 'Guide accompagnateur', 'Visite guidée', 'Hébergement en hôtel'],
                'badge' => 'Patrimoine UNESCO',
                'badge_color' => 'linear-gradient(120deg,#0E7BA6,#0A4A66)',
                'note' => 4.8,
                'avis_count' => 174,
                'groupe_max' => 12,
                'niveau' => 'Tous niveaux',
                'scene' => 'scene-saintlouis',
            ],
        ];
    }
}
