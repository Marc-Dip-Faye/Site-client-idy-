<?php

namespace App\Support;

use Illuminate\Support\Facades\Cache;

final class CatalogueCache
{
    public const OPTIONS_FILTRES = 'teranga.catalogue.options.v1';

    public const STATISTIQUES = 'teranga.catalogue.stats.v1';

    public static function oublier(): void
    {
        Cache::forget(self::OPTIONS_FILTRES);
        Cache::forget(self::STATISTIQUES);
    }
}
