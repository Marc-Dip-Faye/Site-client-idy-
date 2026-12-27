<?php

namespace App\Models;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Support\CatalogueCache;
use Database\Factories\ExcursionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

#[Fillable(['nom', 'slug', 'resume', 'description', 'duree', 'categorie', 'region', 'localisation', 'horaire_depart', 'badge', 'badge_color', 'note', 'avis_count', 'groupe_max', 'niveau', 'favori', 'scene', 'inclus', 'image', 'photo_url', 'photo_alt', 'photo_credit', 'galerie', 'actif', 'ordre'])]
class Excursion extends Model
{
    /** @use HasFactory<ExcursionFactory> */
    use HasFactory;

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    protected function casts(): array
    {
        return [
            'duree' => DureeExcursion::class,
            'categorie' => CategorieExcursion::class,
            'inclus' => 'array',
            'photo_credit' => 'array',
            'galerie' => 'array',
            'actif' => 'boolean',
            'favori' => 'boolean',
            'note' => 'decimal:1',
            'avis_count' => 'integer',
            'groupe_max' => 'integer',
            'ordre' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $excursion): void {
            $excursion->recherche_normalisee = self::normaliser(implode(' ', array_filter([
                $excursion->nom,
                $excursion->resume,
                $excursion->description,
                $excursion->localisation,
                $excursion->region,
            ])));
        });

        static::saved(fn () => CatalogueCache::oublier());
        static::deleted(fn () => CatalogueCache::oublier());
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function avis(): HasMany
    {
        return $this->hasMany(Avis::class);
    }

    public function recalculerNote(): void
    {
        $stats = $this->avis()
            ->publies()
            ->selectRaw('count(*) as total, coalesce(avg(note), 0) as moyenne')
            ->first();

        $total = (int) ($stats->total ?? 0);
        $moyenne = $total > 0 ? round((float) $stats->moyenne, 1) : null;

        $this->forceFill([
            'note' => $moyenne,
            'avis_count' => $total,
        ])->saveQuietly();

        CatalogueCache::oublier();
    }

    public function scopeActif(Builder $query): Builder
    {
        return $query->where('actif', true);
    }

    public function scopeOrdonnees(Builder $query): Builder
    {
        return $query->orderBy('ordre');
    }

    public function scopeRecherche(Builder $query, string $terme): Builder
    {
        $terme = self::normaliser($terme);

        if ($terme === '') {
            return $query;
        }

        $escaped = str_replace(['%', '_'], ['\\%', '\\_'], $terme);

        return $query->whereLike('recherche_normalisee', '%'.$escaped.'%', caseSensitive: false);
    }

    public function scopeDeDuree(Builder $query, DureeExcursion $duree): Builder
    {
        return $query->where('duree', $duree);
    }

    public function scopeDeCategorie(Builder $query, CategorieExcursion $categorie): Builder
    {
        return $query->where('categorie', $categorie);
    }

    public function scopeDeRegion(Builder $query, string $region): Builder
    {
        return $query->where('region', $region);
    }

    /**
     * Texte de recherche sans accent ni casse, partagé par la requête et l'indexation.
     */
    public static function normaliser(?string $valeur): string
    {
        $texte = Str::ascii(mb_strtolower(trim((string) $valeur)));

        return trim((string) preg_replace('/\s+/', ' ', $texte));
    }

    protected function sceneSymbol(): Attribute
    {
        return Attribute::get(function (): string {
            if (filled($this->scene)) {
                return (string) $this->scene;
            }

            return match ($this->categorie) {
                CategorieExcursion::Culture => 'scene-goree',
                CategorieExcursion::Nature => 'scene-safari',
                CategorieExcursion::Aventure => 'scene-lompoul',
                CategorieExcursion::Artisanat => 'scene-cap',
                default => 'scene-hero',
            };
        });
    }

    protected function badgeCouleur(): Attribute
    {
        return Attribute::get(fn (): string => filled($this->badge_color)
            ? (string) $this->badge_color
            : 'linear-gradient(120deg,#2AA5C9,#0A6285)');
    }

    protected function noteFormate(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->note !== null
            ? number_format((float) $this->note, 1, ',', ' ')
            : null);
    }

    /**
     * Photographie de couverture : uniquement l'URL réellement renseignée
     * (aucune image inventée ou de substitution si absente).
     */
    protected function photo(): Attribute
    {
        return Attribute::get(fn (): ?string => self::urlPhoto($this->photo_url));
    }

    public function texteAlternatifPhoto(): string
    {
        return filled($this->photo_alt) ? (string) $this->photo_alt : (string) $this->nom;
    }

    /** URL adaptée à la largeur réellement affichée par le navigateur. */
    public function photoPourLargeur(int $largeur): ?string
    {
        return self::optimiserUrlPhoto($this->photo, $largeur);
    }

    public static function optimiserUrlPhoto(?string $url, int $largeur): ?string
    {
        $url = self::urlPhoto($url);
        $parts = $url ? parse_url($url) : false;
        $host = is_array($parts) ? strtolower((string) ($parts['host'] ?? '')) : '';

        if (! is_array($parts)) {
            return $url;
        }

        if ($host === 'commons.wikimedia.org' && str_contains((string) ($parts['path'] ?? ''), '/Special:FilePath/')) {
            parse_str($parts['query'] ?? '', $query);
            $query['width'] = min(1600, max(240, $largeur));

            return ($parts['scheme'] ?? 'https').'://'.$host.($parts['path'] ?? '').'?'.http_build_query($query);
        }

        if (! in_array($host, ['images.unsplash.com', 'images.pexels.com'], true)) {
            return $url;
        }

        parse_str($parts['query'] ?? '', $query);
        $query['w'] = min(1800, max(160, $largeur));
        $query['q'] = 75;

        if ($host === 'images.unsplash.com') {
            $query['auto'] = 'format';
            $query['fit'] = 'crop';
        } else {
            $query['auto'] = 'compress';
            $query['cs'] = 'tinysrgb';
        }

        return ($parts['scheme'] ?? 'https').'://'.$host.($parts['path'] ?? '').'?'.http_build_query($query);
    }

    /**
     * Galerie de liens validés, dans l'ordre saisi par l'administration.
     *
     * @return array<int, array{
     *     url: string,
     *     url_medium: string,
     *     url_large: string,
     *     alt: string,
     *     legende: ?string,
     *     auteur: ?string,
     *     licence: ?string,
     *     licence_url: ?string,
     *     source: ?string
     * }>
     */
    public function galeriePhotos(): array
    {
        $photos = [];

        foreach ((array) ($this->galerie ?? []) as $entree) {
            if (is_string($entree)) {
                $url = self::urlPhoto($entree);
                $legende = null;
                $auteur = null;
                $licence = null;
                $licenceUrl = null;
                $source = null;
            } elseif (is_array($entree)) {
                $url = self::urlPhoto($entree['url'] ?? null);
                $legende = filled($entree['legende'] ?? null) ? (string) $entree['legende'] : null;
                $auteur = filled($entree['auteur'] ?? null) ? (string) $entree['auteur'] : null;
                $licence = filled($entree['licence'] ?? null) ? (string) $entree['licence'] : null;
                $licenceUrl = self::urlPhoto($entree['licence_url'] ?? null);
                $source = self::urlPhoto($entree['source'] ?? null);
            } else {
                continue;
            }

            if ($url === null) {
                continue;
            }

            $photos[] = [
                'url' => self::optimiserUrlPhoto($url, 960) ?? $url,
                'url_medium' => self::optimiserUrlPhoto($url, 640) ?? $url,
                'url_large' => self::optimiserUrlPhoto($url, 1600) ?? $url,
                'alt' => $legende ?? $this->texteAlternatifPhoto(),
                'legende' => $legende,
                'auteur' => $auteur,
                'licence' => $licence,
                'licence_url' => $licenceUrl,
                'source' => $source,
            ];
        }

        return $photos;
    }

    /**
     * Crédit vérifié de la photo de couverture, s'il est renseigné.
     *
     * @return ?array{legende: string, auteur: ?string, licence: ?string, licence_url: ?string, source: ?string}
     */
    public function photoCouvertureCredit(): ?array
    {
        $credit = $this->photo_credit;
        if (! is_array($credit) || $this->photo === null) {
            return null;
        }

        $auteur = filled($credit['auteur'] ?? null) ? (string) $credit['auteur'] : null;
        $licence = filled($credit['licence'] ?? null) ? (string) $credit['licence'] : null;
        $licenceUrl = self::urlPhoto($credit['licence_url'] ?? null);
        $source = self::urlPhoto($credit['source'] ?? null);

        if ($auteur === null && $licence === null && $source === null) {
            return null;
        }

        return [
            'legende' => $this->texteAlternatifPhoto(),
            'auteur' => $auteur,
            'licence' => $licence,
            'licence_url' => $licenceUrl,
            'source' => $source,
        ];
    }

    /**
     * Liste complète des crédits photo (couverture + galerie) à afficher sur la fiche.
     *
     * @return array<int, array{legende: string, auteur: ?string, licence: ?string, licence_url: ?string, source: ?string}>
     */
    public function creditsPhotos(): array
    {
        $credits = [];

        if ($couverture = $this->photoCouvertureCredit()) {
            $credits[] = $couverture;
        }

        foreach ($this->galeriePhotos() as $photo) {
            if ($photo['auteur'] === null && $photo['licence'] === null && $photo['source'] === null) {
                continue;
            }

            $credits[] = [
                'legende' => $photo['legende'] ?? $photo['alt'],
                'auteur' => $photo['auteur'],
                'licence' => $photo['licence'],
                'licence_url' => $photo['licence_url'],
                'source' => $photo['source'],
            ];
        }

        return $credits;
    }

    public static function urlPhoto(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        if (
            (str_starts_with($url, '/storage/') || str_starts_with($url, '/photo/'))
            && ! str_contains($url, '..')
            && preg_match('#^/(?:storage|photo)/[a-zA-Z0-9/_\.\-]+$#', $url) === 1
        ) {
            return $url;
        }

        if (preg_match('#^https?://#i', $url) !== 1) {
            return null;
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false ? $url : null;
    }
}
