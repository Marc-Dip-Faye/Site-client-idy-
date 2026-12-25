<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAvisRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn (string $key): mixed => is_string($this->input($key))
            ? trim($this->input($key))
            : $this->input($key);

        $this->merge([
            'nom' => $clean('nom'),
            'ville' => $clean('ville'),
            'commentaire' => $clean('commentaire'),
        ]);

        if ($this->input('ville') === '') {
            $this->merge(['ville' => null]);
        }

        if ($this->input('excursion_id') === '') {
            $this->merge(['excursion_id' => null]);
        }
    }

    public function rules(): array
    {
        return [
            'excursion_id' => ['nullable', 'integer', Rule::exists('excursions', 'id')->where('actif', true)],
            'nom' => ['required', 'string', 'min:2', 'max:120'],
            'ville' => ['nullable', 'string', 'max:120'],
            'note' => ['required', 'integer', 'min:1', 'max:5'],
            'commentaire' => ['required', 'string', 'min:10', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return [
            'excursion_id' => 'excursion',
            'nom' => 'nom',
            'ville' => 'ville',
            'note' => 'note',
            'commentaire' => 'avis',
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'Le champ :attribute est obligatoire.',
            'note.min' => 'Choisissez une note entre 1 et 5 étoiles.',
            'note.max' => 'Choisissez une note entre 1 et 5 étoiles.',
            'commentaire.min' => 'Votre avis doit contenir au moins :min caractères.',
            'excursion_id.exists' => 'L’excursion choisie est introuvable.',
        ];
    }
}
