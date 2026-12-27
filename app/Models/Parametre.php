<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

#[Fillable(['cle', 'valeur'])]
class Parametre extends Model
{
    public const CACHE_KEY = 'teranga.parametres.v1';

    protected $table = 'parametres';

    protected $primaryKey = 'cle';

    public $incrementing = false;

    protected $keyType = 'string';

    /**
     * @return array<string, ?string>
     */
    public static function tous(): array
    {
        return Cache::remember(self::CACHE_KEY, 3600, function (): array {
            try {
                if (! Schema::hasTable('parametres')) {
                    return [];
                }

                return self::query()->pluck('valeur', 'cle')->all();
            } catch (Throwable) {
                return [];
            }
        });
    }

    public static function valeur(string $cle, ?string $defaut = null): ?string
    {
        $tous = self::tous();

        if (array_key_exists($cle, $tous) && filled($tous[$cle])) {
            return (string) $tous[$cle];
        }

        return $defaut;
    }

    /**
     * @param  array<string, ?string>  $valeurs
     */
    public static function definirPlusieurs(array $valeurs): void
    {
        foreach ($valeurs as $cle => $valeur) {
            $propre = is_string($valeur) ? trim($valeur) : null;

            self::updateOrCreate(
                ['cle' => $cle],
                ['valeur' => $propre !== '' ? $propre : null],
            );
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Coordonnées et présentation publiques, avec repli sur config/teranga.php.
     *
     * @return array{
     *     nom: string,
     *     email: ?string,
     *     whatsapp: ?string,
     *     telephone: ?string,
     *     horaires: string,
     *     guide_bio: string,
     *     guide_photo: ?string,
     *     paiements: array<int, string>
     * }
     */
    public static function agence(): array
    {
        $paiementsTexte = self::valeur('paiements', 'Wave, Orange Money, Free Money, Visa, Mastercard');
        $paiements = array_values(array_filter(array_map('trim', explode(',', (string) $paiementsTexte))));

        $guidePhoto = Excursion::urlPhoto(self::valeur('guide_photo'))
            ?? Excursion::urlPhoto('/photo/guide-idrissa.jpg');

        $whatsapp = self::valeur('agence_whatsapp', config('teranga.agence.whatsapp'));
        $telephone = self::valeur('agence_telephone', $whatsapp);

        return [
            'nom' => self::valeur('agence_nom', (string) config('teranga.agence.nom', 'Baobab Free Life Travel')) ?? 'Baobab Free Life Travel',
            'email' => self::valeur('agence_email', config('teranga.agence.email')),
            'whatsapp' => $whatsapp,
            'telephone' => $telephone,
            'horaires' => __(self::valeur('horaires', 'Lundi – samedi, 8h30 à 19h00 (GMT)') ?? 'Lundi – samedi, 8h30 à 19h00 (GMT)'),
            'guide_bio' => __(self::valeur('guide_bio', 'Je m’appelle Idrisse, guide officiel de Baobab Free Life Travel. Je vous accueille et vous accompagne pour découvrir le Sénégal loin des visites pressées, avec ses histoires, ses paysages et ses rencontres.') ?? ''),
            'guide_photo' => $guidePhoto,
            'paiements' => $paiements !== [] ? $paiements : ['Wave', 'Orange Money', 'Free Money', 'Visa', 'Mastercard'],
        ];
    }
}
