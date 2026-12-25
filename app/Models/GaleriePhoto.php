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
     * @return array<string, string>
     */
    public static function categoriesDisponibles(): array
    {
        return [
            'Culture' => 'Histoire & culture',
            'Nature' => 'Nature & faune',
            'Aventure' => 'Désert & aventure',
            'Artisanat' => 'Marchés & artisanat',
            'Moments' => 'Moments avec Idy',
        ];
    }
}
