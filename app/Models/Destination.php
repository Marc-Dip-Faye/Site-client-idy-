<?php

namespace App\Models;

use App\Support\CatalogueCache;
use Database\Factories\DestinationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

#[Fillable(['nom', 'slug', 'accroche', 'photo_url', 'photo_alt', 'scene', 'couleur', 'ordre', 'actif'])]
class Destination extends Model
{
    /** @use HasFactory<DestinationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'ordre' => 'integer',
            'actif' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (self $destination): void {
            if (blank($destination->slug)) {
                $destination->slug = Str::slug($destination->nom);
            }
        });

        static::saved(fn () => CatalogueCache::oublier());
        static::deleted(fn () => CatalogueCache::oublier());
    }

    public function scopeActif(Builder $query): Builder
    {
        return $query->where('actif', true);
    }

    public function scopeOrdonnees(Builder $query): Builder
    {
        return $query->orderBy('ordre')->orderBy('nom');
    }

    protected function photo(): Attribute
    {
        return Attribute::get(fn (): ?string => Excursion::urlPhoto($this->photo_url)
            ?? Excursion::urlPhoto(config('teranga.regions.'.$this->nom.'.photo')));
    }

    public function photoPourLargeur(int $largeur): ?string
    {
        return Excursion::optimiserUrlPhoto($this->photo, $largeur);
    }

    public function texteAlternatifPhoto(): string
    {
        return filled($this->photo_alt) ? (string) $this->photo_alt : (string) $this->nom;
    }
}
