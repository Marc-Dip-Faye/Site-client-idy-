<?php

namespace App\Support;

use Illuminate\Http\Request;

final class Langue
{
    public const COOKIE_NAME = 'baobab_locale';

    public const SESSION_KEY = 'app_locale';

    public const DEFAUT = 'fr';

    /**
     * Langues publiques prises en charge (dans l'ordre du sélecteur).
     *
     * @var array<string, array{code: string, nom: string}>
     */
    public const SUPPORTEES = [
        'fr' => ['code' => 'FR', 'nom' => 'Français'],
        'en' => ['code' => 'EN', 'nom' => 'English'],
        'es' => ['code' => 'ES', 'nom' => 'Español'],
        'it' => ['code' => 'IT', 'nom' => 'Italiano'],
        'de' => ['code' => 'DE', 'nom' => 'Deutsch'],
    ];

    /**
     * @return list<string>
     */
    public static function codes(): array
    {
        return array_keys(self::SUPPORTEES);
    }

    public static function estValide(?string $locale): bool
    {
        return $locale !== null && array_key_exists(strtolower(trim($locale)), self::SUPPORTEES);
    }

    public static function normaliser(?string $locale): ?string
    {
        if (! is_string($locale)) {
            return null;
        }

        $propre = strtolower(trim($locale));
        if ($propre === '') {
            return null;
        }

        if (array_key_exists($propre, self::SUPPORTEES)) {
            return $propre;
        }

        // Extrait la langue principale d'un tag BCP-47 (ex: en-US, es_ES, de-CH -> en, es, de).
        $primaire = preg_split('/[-_]/', $propre)[0] ?? '';

        return array_key_exists($primaire, self::SUPPORTEES) ? $primaire : null;
    }

    /**
     * Détecte la meilleure langue à partir de l'en-tête HTTP Accept-Language.
     */
    public static function detecterNavigateur(Request $request): string
    {
        foreach ($request->getLanguages() as $langueNavigateur) {
            $normalisee = self::normaliser($langueNavigateur);

            if ($normalisee !== null) {
                return $normalisee;
            }
        }

        return self::DEFAUT;
    }

    /**
     * Détermine la langue active : choix explicite (session/cookie) prioritaire,
     * sinon détection automatique de la langue du navigateur.
     */
    public static function resoudre(Request $request): string
    {
        $sessionLocale = $request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;
        if (is_string($sessionLocale) && self::estValide($sessionLocale)) {
            return strtolower($sessionLocale);
        }

        $cookieLocale = $request->cookie(self::COOKIE_NAME);
        if (is_string($cookieLocale) && self::estValide($cookieLocale)) {
            return strtolower($cookieLocale);
        }

        return self::detecterNavigateur($request);
    }

    /**
     * Indique si la langue affichée résulte de la détection automatique du navigateur.
     */
    public static function estAutomatique(Request $request): bool
    {
        $sessionLocale = $request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;
        if (is_string($sessionLocale) && self::estValide($sessionLocale)) {
            return false;
        }

        $cookieLocale = $request->cookie(self::COOKIE_NAME);

        return ! (is_string($cookieLocale) && self::estValide($cookieLocale));
    }

    /**
     * @return array{code: string, nom: string}
     */
    public static function courante(): array
    {
        $locale = app()->getLocale();

        return self::SUPPORTEES[$locale] ?? self::SUPPORTEES[self::DEFAUT];
    }
}
