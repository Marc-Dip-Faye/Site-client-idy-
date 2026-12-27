<?php

namespace App\Enums;

use Illuminate\Database\Eloquent\Builder;

enum TriExcursion: string
{
    case Pertinence = 'pertinence';
    case Nom = 'nom';
    case Note = 'note';
    case Duree = 'duree';

    public function label(): string
    {
        return match ($this) {
            self::Pertinence => __('Populaires'),
            self::Nom => __('Nom (A–Z)'),
            self::Note => __('Mieux notées'),
            self::Duree => __('Durée la plus courte'),
        };
    }

    public static function options(): array
    {
        $options = [];

        foreach (self::cases() as $case) {
            $options[$case->value] = $case->label();
        }

        return $options;
    }

    public function appliquer(Builder $query): Builder
    {
        return match ($this) {
            self::Pertinence => $query->ordonnees()->orderByDesc('avis_count')->orderBy('nom'),
            // Le slug normalisé conserve un tri A–Z cohérent pour les accents
            // sur PostgreSQL comme sur SQLite.
            self::Nom => $query->orderBy('slug'),
            self::Note => $query
                ->orderByRaw('case when note is null then 1 else 0 end')
                ->orderByDesc('note')
                ->orderByDesc('avis_count')
                ->orderBy('nom'),
            self::Duree => $query
                ->orderByRaw("case duree when 'demi_journee' then 1 when 'journee' then 2 else 3 end")
                ->ordonnees()
                ->orderBy('nom'),
        };
    }
}
