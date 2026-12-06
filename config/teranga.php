<?php

return [
    'agence' => [
        'nom' => env('AGENCE_NOM', 'Idy — Guide au Sénégal'),
        'email' => env('AGENCE_EMAIL'),
        'whatsapp' => env('AGENCE_WHATSAPP'),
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
    | Photographies de secours
    |--------------------------------------------------------------------------
    |
    | Utilisées si l'administration n'a pas encore renseigné de lien photo.
    |
    */

    'photos' => [
        'regions' => [
            'Dakar' => 'https://images.unsplash.com/photo-1758061290777-33c64d1e8369?auto=format&fit=crop&w=1200&q=75',
            'Thiès' => 'https://images.pexels.com/photos/18189694/pexels-photo-18189694.jpeg?auto=compress&cs=tinysrgb&w=1800',
            'Fatick' => 'https://images.unsplash.com/photo-1528046652967-217fde4a4529?auto=format&fit=crop&w=1200&q=75',
            'Louga' => 'https://images.pexels.com/photos/3880383/pexels-photo-3880383.jpeg?auto=compress&cs=tinysrgb&w=1800',
            'Saint-Louis' => 'https://images.unsplash.com/photo-1758061324477-a152aa3a7b0e?auto=format&fit=crop&w=1200&q=75',
        ],
        'categories' => [
            'culture' => 'https://images.unsplash.com/photo-1528047705243-ebb19baf436f?auto=format&fit=crop&w=1200&q=75',
            'nature' => 'https://images.pexels.com/photos/39332308/pexels-photo-39332308.jpeg?auto=compress&cs=tinysrgb&w=1800',
            'aventure' => 'https://images.pexels.com/photos/2245436/pexels-photo-2245436.png?auto=compress&cs=tinysrgb&w=1800',
            'artisanat' => 'https://images.pexels.com/photos/18189720/pexels-photo-18189720.jpeg?auto=compress&cs=tinysrgb&w=1800',
        ],
    ],

    'catalogue' => [
        'par_page' => (int) env('CATALOGUE_PAR_PAGE', 6),
    ],
];
