<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class CatalogueCache
{
    public const OPTIONS_FILTRES = 'teranga.catalogue.options.v2';

    public const STATISTIQUES = 'teranga.catalogue.stats.v2';

    public static function optionsFiltresKey(?string $locale = null): string
    {
        return self::OPTIONS_FILTRES.'.'.($locale ?? app()->getLocale());
    }

    public static function statistiquesKey(?string $locale = null): string
    {
        return self::STATISTIQUES.'.'.($locale ?? app()->getLocale());
    }

    public static function oublier(): void
    {
        Cache::forget(self::OPTIONS_FILTRES);
        Cache::forget(self::STATISTIQUES);

        foreach (Langue::codes() as $locale) {
            Cache::forget(self::optionsFiltresKey($locale));
            Cache::forget(self::statistiquesKey($locale));
        }
    }
}
