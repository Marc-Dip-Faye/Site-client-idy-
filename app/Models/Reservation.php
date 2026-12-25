<?php

namespace App\Models;

use App\Enums\StatutReservation;
use Database\Factories\ReservationFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['reference', 'excursion_id', 'nom', 'whatsapp', 'email', 'date_excursion', 'voyageurs', 'lieu_depart', 'statut', 'message', 'photo_url', 'photo_alt', 'vu_le', 'note_admin', 'confirmee_le', 'canal_confirmation', 'message_confirmation'])]
class Reservation extends Model
{
    /** @use HasFactory<ReservationFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return [
            'date_excursion' => 'date',
            'voyageurs' => 'integer',
            'statut' => StatutReservation::class,
            'vu_le' => 'datetime',
            'confirmee_le' => 'datetime',
        ];
    }

    public function excursion(): BelongsTo
    {
        return $this->belongsTo(Excursion::class);
    }

    /**
     * Photographie figée à la création ; les demandes plus anciennes
     * retombent sur la couverture actuelle de l'excursion.
     */
    protected function photo(): Attribute
    {
        return Attribute::get(function (): ?string {
            $photo = Excursion::urlPhoto($this->photo_url);

            if ($photo !== null) {
                return $photo;
            }

            return $this->relationLoaded('excursion') ? $this->excursion?->photo : null;
        });
    }

    public function texteAlternatifPhoto(): string
    {
        if (filled($this->photo_alt)) {
            return (string) $this->photo_alt;
        }

        if ($this->relationLoaded('excursion') && filled($this->excursion?->nom)) {
            return (string) $this->excursion->nom;
        }

        return 'Excursion au Sénégal';
    }

    public function estNouvelle(): bool
    {
        return $this->vu_le === null;
    }

    public function marquerCommeVue(): void
    {
        if ($this->vu_le === null) {
            $this->forceFill(['vu_le' => now()])->save();
        }
    }

    public function scopeAvecStatut(Builder $query, StatutReservation $statut): Builder
    {
        return $query->where('statut', $statut);
    }

    public function scopeNonLues(Builder $query): Builder
    {
        return $query->whereNull('vu_le');
    }

    public function scopeAVenir(Builder $query): Builder
    {
        return $query->whereDate('date_excursion', '>=', now()->toDateString());
    }
}
