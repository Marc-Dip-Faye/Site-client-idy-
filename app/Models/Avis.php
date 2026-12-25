<?php

namespace App\Models;

use App\Support\CatalogueCache;
use Database\Factories\AvisFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['excursion_id', 'nom', 'ville', 'note', 'commentaire', 'publie'])]
class Avis extends Model
{
    /** @use HasFactory<AvisFactory> */
    use HasFactory;

    protected $table = 'avis';

    protected function casts(): array
    {
        return [
            'note' => 'integer',
            'publie' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::saved(function (self $avis): void {
            $ancienId = $avis->getOriginal('excursion_id');

            if ($ancienId && $ancienId !== $avis->excursion_id) {
                Excursion::find($ancienId)?->recalculerNote();
            }

            if ($avis->excursion_id) {
                Excursion::find($avis->excursion_id)?->recalculerNote();
            }

            CatalogueCache::oublier();
        });

        static::deleted(function (self $avis): void {
            if ($avis->excursion_id) {
                Excursion::find($avis->excursion_id)?->recalculerNote();
            }

            CatalogueCache::oublier();
        });
    }

    public function excursion(): BelongsTo
    {
        return $this->belongsTo(Excursion::class);
    }

    public function scopePublies(Builder $query): Builder
    {
        return $query->where('publie', true);
    }

    public function initiales(): string
    {
        return collect(preg_split('/\s+/', trim($this->nom)) ?: [])
            ->filter()
            ->map(fn (string $mot): string => mb_strtoupper(mb_substr($mot, 0, 1)))
            ->take(2)
            ->implode('') ?: 'V';
    }

    public function couleurAvatar(): string
    {
        $palette = ['#1F5C60', '#16494C', '#A9553B', '#8C6A3F', '#3E8C8A', '#2F6D63'];

        return $palette[abs(crc32($this->nom)) % count($palette)];
    }
}
