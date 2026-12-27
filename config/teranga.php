<?php

return [
    'agence' => [
        'nom' => env('AGENCE_NOM', 'Baobab Free Life Travel'),
        'email' => env('AGENCE_EMAIL', 'iddrissaguide@gmail.com'),
        'whatsapp' => env('AGENCE_WHATSAPP', '+221 77 934 10 41'),
    ],
    'reservation' => [
        'voyageurs_max' => (int) env('RESERVATION_VOYAGEURS_MAX', 10),
        'delai_min_jours' => (int) env('RESERVATION_DELAI_MIN_JOURS', 1),
        'horizon_jours' => (int) env('RESERVATION_HORIZON_JOURS', 365),
        'limite_par_minute' => (int) env('RESERVATION_LIMITE_PAR_MINUTE', 5),
    ],
    /*
    |--------------------------------------------------------------------------
    | Habillage éditorial des régions du catalogue
    |--------------------------------------------------------------------------
    |
    | Les régions affichées dans la section « Destinations » proviennent de la
    | base ; seules la scène SVG, l'accroche et la couleur sont éditoriales.
    |
    */

    'regions' => [
        'Dakar' => [
            'scene' => 'scene-goree',
            'accroche' => 'Capitale, Gorée et Lac Rose',
            'couleur' => '#1F5C60',
            'photo' => 'https://images.unsplash.com/photo-1758061290777-33c64d1e8369?auto=format&fit=crop&w=1200&q=75',
            'photo_alt' => 'Rue de l’île de Gorée, façades colorées et lumière naturelle',
        ],
        'Thiès' => [
            'scene' => 'scene-safari',
            'accroche' => 'Bandia, Petite Côte et Joal',
            'couleur' => '#3E6B4F',
            'photo' => 'https://images.pexels.com/photos/18189694/pexels-photo-18189694.jpeg?auto=compress&cs=tinysrgb&w=1800',
            'photo_alt' => 'Plage de pêcheurs sur la Petite Côte, pirogues et sable',
        ],
        'Fatick' => [
            'scene' => 'scene-saloum',
            'accroche' => 'Delta du Saloum et Fathala',
            'couleur' => '#2F6D63',
            'photo' => 'https://images.unsplash.com/photo-1528046652967-217fde4a4529?auto=format&fit=crop&w=1200&q=75',
            'photo_alt' => 'Pirogue dans un chenal de mangrove du delta du Saloum',
        ],
        'Louga' => [
            'scene' => 'scene-lompoul',
            'accroche' => 'Dunes et bivouac de Lompoul',
            'couleur' => '#A9553B',
            'photo' => 'https://images.pexels.com/photos/3880383/pexels-photo-3880383.jpeg?auto=compress&cs=tinysrgb&w=1800',
            'photo_alt' => 'Dune de sable du désert de Lompoul au couchant',
        ],
        'Saint-Louis' => [
            'scene' => 'scene-saintlouis',
            'accroche' => 'Ville coloniale classée UNESCO',
            'couleur' => '#8C6A3F',
            'photo' => 'https://images.unsplash.com/photo-1758061324477-a152aa3a7b0e?auto=format&fit=crop&w=1200&q=75',
            'photo_alt' => 'Rue de Saint-Louis du Sénégal et son architecture coloniale',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Photographies de secours par catégorie
    |--------------------------------------------------------------------------
    |
    | Utilisées si l'excursion n'a pas encore de lien photo et que sa région
    | n'est pas déclarée dans la section « regions » ci-dessus.
    |
    */

    'photos' => [
        'categories' => [
            'culture' => 'https://images.unsplash.com/photo-1528047705243-ebb19baf436f?auto=format&fit=crop&w=1200&q=75',
            'nature' => 'https://images.pexels.com/photos/39332308/pexels-photo-39332308.jpeg?auto=compress&cs=tinysrgb&w=1200',
            'aventure' => 'https://images.pexels.com/photos/3880383/pexels-photo-3880383.jpeg?auto=compress&cs=tinysrgb&w=1200',
            'artisanat' => 'https://images.pexels.com/photos/18189720/pexels-photo-18189720.jpeg?auto=compress&cs=tinysrgb&w=1200',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Témoignages affichés sur l'accueil et la page Avis
    |--------------------------------------------------------------------------
    */

    'avis' => [
        [
            'nom' => 'Awa Diop',
            'ville' => 'Dakar',
            'lieu' => 'Île de Gorée',
            'note' => 5,
            'couleur' => '#1F5C60',
            'texte' => 'Gorée avec Idy : trois heures d’histoire, du ferry au dernier café. Une belle journée et un guide remarquable.',
        ],
        [
            'nom' => 'Jean-Marc Lefèvre',
            'ville' => 'Lyon',
            'lieu' => 'Delta du Saloum',
            'note' => 5,
            'couleur' => '#16494C',
            'texte' => 'Le Saloum au couchant, en pirogue privée. Guide aux petits soins et campement très propre. Nous avons réservé Lompoul dans la foulée.',
        ],
        [
            'nom' => 'Sarah Mitchell',
            'ville' => 'Londres',
            'lieu' => 'Lac Rose',
            'note' => 5,
            'couleur' => '#A9553B',
            'texte' => 'Demande envoyée depuis Londres, réponse en moins de deux heures. Le Lac Rose et les dunes de Niaga valent la journée.',
        ],
        [
            'nom' => 'Moussa Ndiaye',
            'ville' => 'Saint-Louis',
            'lieu' => 'Saint-Louis',
            'note' => 4,
            'couleur' => '#8C6A3F',
            'texte' => 'Calèche dans Saint-Louis avec mes parents : le guide a adapté le rythme et le parcours. Très bonne journée.',
        ],
        [
            'nom' => 'Elena Rossi',
            'ville' => 'Milan',
            'lieu' => 'Désert de Lompoul',
            'note' => 5,
            'couleur' => '#3E8C8A',
            'texte' => 'Lompoul sous les étoiles et dîner aux lanternes. Tout était conforme au programme annoncé.',
        ],
        [
            'nom' => 'Cheikh Fall',
            'ville' => 'Thiès',
            'lieu' => 'Réserve de Bandia',
            'note' => 5,
            'couleur' => '#2F6D63',
            'texte' => 'Safari à Bandia avec mes enfants : éléphants et girafes à trente mètres. Guide ponctuel, véhicule confortable.',
        ],
    ],

    'catalogue' => [
        'par_page' => (int) env('CATALOGUE_PAR_PAGE', 6),
    ],
];
