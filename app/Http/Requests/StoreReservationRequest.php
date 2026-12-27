<?php

namespace App\Http\Requests;

use App\DTO\CreerReservationData;
use App\Models\Excursion;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;
use Throwable;

class StoreReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $cleanString = fn (string $key): mixed => is_string($this->input($key))
            ? trim($this->input($key))
            : $this->input($key);

        $whatsapp = $this->input('whatsapp');

        $this->merge([
            'nom' => $cleanString('nom'),
            'email' => $cleanString('email'),
            'lieu_depart' => $cleanString('lieu_depart'),
            'message' => $cleanString('message'),
            'whatsapp' => is_string($whatsapp) ? preg_replace('/[^\d+]/', '', $whatsapp) : $whatsapp,
        ]);

        foreach (['email', 'message', 'lieu_depart'] as $field) {
            if ($this->input($field) === '') {
                $this->merge([$field => null]);
            }
        }
    }

    public function rules(): array
    {
        $delai = (int) config('teranga.reservation.delai_min_jours');
        $horizon = (int) config('teranga.reservation.horizon_jours');
        $voyageursMax = (int) config('teranga.reservation.voyageurs_max');

        $dateMin = now()->addDays($delai)->toDateString();
        $dateMax = now()->addDays($horizon)->toDateString();

        return [
            'excursion_id' => ['required', 'integer', Rule::exists('excursions', 'id')->where('actif', true)],
            'nom' => ['required', 'string', 'min:3', 'max:120'],
            'whatsapp' => ['required', 'string', 'regex:/^\+?\d{8,15}$/'],
            'email' => ['nullable', 'string', 'email', 'max:255'],
            'date_excursion' => ['required', 'date', 'after_or_equal:'.$dateMin, 'before_or_equal:'.$dateMax],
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

    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['excursion_id', 'date_excursion'])) {
                    return;
                }

                $excursion = Excursion::query()->find((int) $this->input('excursion_id'));
                if ($excursion?->slug !== 'marche-de-ngueniene') {
                    return;
                }

                try {
                    $date = Carbon::parse((string) $this->input('date_excursion'));
                } catch (Throwable) {
                    return;
                }

                if (! $date->isWednesday()) {
                    $validator->errors()->add(
                        'date_excursion',
                        'Le marché de Ngueniène n’a lieu que le mercredi. Veuillez choisir un mercredi.',
                    );
                }
            },
        ];
    }

    public function toData(): CreerReservationData
    {
        return CreerReservationData::fromValidated($this->validated());
    }
}
