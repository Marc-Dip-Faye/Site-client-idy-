<?php

namespace App\Models;

use Database\Factories\GaleriePhotoFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['titre', 'legende', 'categorie', 'lieu', 'photo_url', 'ordre', 'actif'])]
class GaleriePhoto extends Model
{
    /** @use HasFactory<GaleriePhotoFactory> */
    use HasFactory;

    protected $table = 'galerie_photos';

    /** @var array<string, ?array{width: int, height: int}> */
    private static array $dimensionsCache = [];

    protected function casts(): array
    {
        return [
            'ordre' => 'integer',
            'actif' => 'boolean',
        ];
    }

    public function scopeActif(Builder $query): Builder
    {
        return $query->where('actif', true);
    }

    public function scopeOrdonnees(Builder $query): Builder
    {
        return $query->orderBy('ordre')->orderByDesc('id');
    }

    protected function photo(): Attribute
    {
        return Attribute::get(fn (): ?string => Excursion::urlPhoto($this->photo_url));
    }

    public function photoPourLargeur(int $largeur): ?string
    {
        return Excursion::optimiserUrlPhoto($this->photo, $largeur);
    }

    public function texteAlternatif(): string
    {
        return filled($this->legende) ? (string) $this->legende : (string) $this->titre;
    }

    /**
     * Dimensions réelles de l'image locale pour préserver son ratio naturel (portrait, paysage, panoramique).
     *
     * @return ?array{width: int, height: int}
     */
    public function dimensions(): ?array
    {
        $url = $this->photo;
        if ($url === null || (! str_starts_with($url, '/photo/') && ! str_starts_with($url, '/storage/'))) {
            return null;
        }

        if (array_key_exists($url, self::$dimensionsCache)) {
            return self::$dimensionsCache[$url];
        }

        $chemin = public_path(ltrim($url, '/'));
        if (! is_file($chemin)) {
            return self::$dimensionsCache[$url] = null;
        }

        $info = @getimagesize($chemin);
        if (! is_array($info) || ($info[0] ?? 0) <= 0 || ($info[1] ?? 0) <= 0) {
            return self::$dimensionsCache[$url] = null;
        }

        return self::$dimensionsCache[$url] = [
            'width' => (int) $info[0],
            'height' => (int) $info[1],
        ];
    }

    public function ratioCss(): string
    {
        $dim = $this->dimensions();
        if ($dim === null) {
            return '4 / 3';
        }

        return $dim['width'].' / '.$dim['height'];
    }

    public function orientation(): string
    {
        $dim = $this->dimensions();
        if ($dim === null) {
            return 'paysage';
        }

        $ratio = $dim['width'] / $dim['height'];

        return match (true) {
            $ratio >= 1.75 => 'panoramique',
            $ratio > 1.05 => 'paysage',
            $ratio < 0.7 => 'portrait-haut',
            $ratio < 0.95 => 'portrait',
            default => 'carre',
        };
    }

    /**
     * @return array<string, string>
     */
    public static function categoriesDisponibles(): array
    {
        return [
            'Culture' => __('Histoire & culture'),
            'Nature' => __('Nature & faune'),
            'Aventure' => __('Désert & aventure'),
            'Artisanat' => __('Marchés & artisanat'),
            'Moments' => __('Moments avec Idrisse'),
        ];
    }
}
