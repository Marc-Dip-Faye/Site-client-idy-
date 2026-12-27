<?php

namespace App\Enums;

enum CategorieExcursion: string
{
    case Culture = 'culture';
    case Nature = 'nature';
    case Aventure = 'aventure';
    case Artisanat = 'artisanat';

    public function label(): string
    {
        return match ($this) {
            self::Culture => __('Histoire et culture'),
            self::Nature => __('Nature et faune'),
            self::Aventure => __('Désert et aventure'),
            self::Artisanat => __('Marchés et artisanat'),
        };
    }

    public function nomCourt(): string
    {
        return match ($this) {
            self::Culture => __('Culture'),
            self::Nature => __('Nature'),
            self::Aventure => __('Aventure'),
            self::Artisanat => __('Artisanat'),
        };
    }

    public function couleur(): string
    {
        return match ($this) {
            self::Culture => '#0E7BA6',
            self::Nature => '#0E8585',
            self::Aventure => '#0A5E80',
            self::Artisanat => '#C2740F',
        };
    }

    public function teinte(): string
    {
        return match ($this) {
            self::Culture => '#E3F1F8',
            self::Nature => '#E0F2F1',
            self::Aventure => '#E2EDF4',
            self::Artisanat => '#FBEEE0',
        };
    }

    public function icone(): string
    {
        return match ($this) {
            self::Culture => 'i-bank',
            self::Nature => 'i-leaf',
            self::Aventure => 'i-mtn',
            self::Artisanat => 'i-spark',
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
