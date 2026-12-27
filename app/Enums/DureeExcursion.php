<?php

namespace App\Enums;

enum DureeExcursion: string
{
    case DemiJournee = 'demi_journee';
    case Journee = 'journee';
    case PlusieursJours = 'plusieurs_jours';

    public function label(): string
    {
        return match ($this) {
            self::DemiJournee => __('Demi-journée'),
            self::Journee => __('Journée'),
            self::PlusieursJours => __('Plusieurs jours'),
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
}
