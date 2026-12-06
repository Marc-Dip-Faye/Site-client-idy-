<?php

namespace App\Http\Requests;

use App\DTO\CreerReservationData;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'nom' => $this->nom !== null ? trim($this->nom) : null,
            'email' => $this->email !== null ? trim($this->email) : null,
            'lieu_depart' => $this->lieu_depart !== null ? trim($this->lieu_depart) : null,
            'message' => $this->message !== null ? trim($this->message) : null,
            'whatsapp' => $this->whatsapp !== null ? preg_replace('/[^\d+]/', '', $this->whatsapp) : null,
        ]);

        foreach (['email', 'message', 'lieu_depart'] as $field) {
            if ($this->{$field} === '') {
                $this->merge([$field => null]);
            }
        }
    }

    public function rules(): array
    {
        $delai = (int) config('teranga.reservation.delai_min_jours');
        $horizon = (int) config('teranga.reservation.horizon_jours');
        $voyageursMax = (int) config('teranga.reservation.voyageurs_max');

        return [
            'excursion_id' => ['required', Rule::exists('excursions', 'id')->where('actif', true)],
            'nom' => ['required', 'string', 'min:3', 'max:120'],
            'whatsapp' => ['required', 'regex:/^\+?\d{8,15}$/'],
            'email' => ['nullable', 'email'],
            'date_excursion' => ['required', 'date', 'after_or_equal:today +'.$delai.' days', 'before_or_equal:today +'.$horizon.' days'],
            'voyageurs' => ['required', 'integer', 'min:1', 'max:'.$voyageursMax],
            'lieu_depart' => ['nullable', 'string', 'max:200'],
            'message' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'excursion_id' => 'excursion',
            'nom' => 'nom',
            'whatsapp' => 'numéro WhatsApp',
            'email' => 'adresse e-mail',
            'date_excursion' => 'date de l’excursion',
            'voyageurs' => 'nombre de voyageurs',
            'lieu_depart' => 'lieu de prise en charge',
            'message' => 'message',
        ];
    }

    public function messages(): array
    {
        return [
            'excursion_id.exists' => 'L’excursion sélectionnée est introuvable ou inactive.',
            'whatsapp.regex' => 'Le numéro WhatsApp est invalide.',
            'required' => 'Le champ :attribute est obligatoire.',
            'string' => 'Le champ :attribute doit être un texte.',
            'email' => 'L’adresse e-mail n’est pas valide.',
            'date' => 'La date de départ n’est pas valide.',
            'after_or_equal' => 'Choisissez une date de départ plus tardive.',
            'before_or_equal' => 'Choisissez une date de départ plus proche.',
            'integer' => 'Le champ :attribute doit être un nombre entier.',
            'min.numeric' => 'Le champ :attribute doit être au moins :min.',
            'max.numeric' => 'Le champ :attribute ne peut pas dépasser :max.',
            'min.string' => 'Le champ :attribute est trop court (minimum :min caractères).',
            'max.string' => 'Le champ :attribute est trop long (maximum :max caractères).',
        ];
    }

    public function toData(): CreerReservationData
    {
        return CreerReservationData::fromValidated($this->validated());
    }
}
