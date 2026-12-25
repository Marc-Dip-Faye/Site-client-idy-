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

#[Fillable(['nom', 'slug', 'resume', 'description', 'duree', 'categorie', 'region', 'localisation', 'horaire_depart', 'badge', 'badge_color', 'note', 'avis_count', 'groupe_max', 'niveau', 'favori', 'scene', 'inclus', 'image', 'photo_url', 'photo_alt', 'galerie', 'actif', 'ordre'])]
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
        $moyenne = $total > 0 ? round((float) $stats->moyenne, 1) : 0.0;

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
        return Attribute::get(fn (): string => number_format((float) $this->note, 1, ',', ' '));
    }

    /**
     * Photographie de couverture : lien saisi par l'administration, sinon
     * visuel éditorial de la région, sinon de la catégorie.
     */
    protected function photo(): Attribute
    {
        return Attribute::get(function (): ?string {
            $candidats = [
                $this->photo_url,
                config('teranga.regions.'.$this->region.'.photo'),
                config('teranga.photos.regions.'.$this->region),
                config('teranga.photos.categories.'.($this->categorie?->value ?? '')),
            ];

            foreach ($candidats as $candidat) {
                $url = self::urlPhoto($candidat);

                if ($url !== null) {
                    return $url;
                }
            }

            return null;
        });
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

        if (! is_array($parts) || ! in_array($host, ['images.unsplash.com', 'images.pexels.com'], true)) {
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
     * @return array<int, array{url: string, url_medium: string, url_large: string, alt: string, legende: ?string}>
     */
    public function galeriePhotos(): array
    {
        $photos = [];

        foreach ((array) ($this->galerie ?? []) as $entree) {
            if (is_string($entree)) {
                $url = self::urlPhoto($entree);
                $legende = null;
            } elseif (is_array($entree)) {
                $url = self::urlPhoto($entree['url'] ?? null);
                $legende = filled($entree['legende'] ?? null) ? (string) $entree['legende'] : null;
            } else {
                continue;
            }

            if ($url === null) {
                continue;
            }

            $photos[] = [
                'url' => self::optimiserUrlPhoto($url, 960) ?? $url,
                'url_medium' => self::optimiserUrlPhoto($url, 640) ?? $url,
                'url_large' => self::optimiserUrlPhoto($url, 1440) ?? $url,
                'alt' => $legende ?? $this->texteAlternatifPhoto(),
                'legende' => $legende,
            ];
        }

        return $photos;
    }

    public static function urlPhoto(?string $url): ?string
    {
        $url = trim((string) $url);

        if ($url === '') {
            return null;
        }

        if (str_starts_with($url, '/storage/') && ! str_contains($url, '..') && preg_match('#^/storage/[a-zA-Z0-9/_\.\-]+$#', $url) === 1) {
            return $url;
        }

        if (preg_match('#^https?://#i', $url) !== 1) {
            return null;
        }

        return filter_var($url, FILTER_VALIDATE_URL) !== false ? $url : null;
    }
}
