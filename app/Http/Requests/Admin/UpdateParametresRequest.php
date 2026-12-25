<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateParametresRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        foreach (['agence_nom', 'agence_email', 'agence_whatsapp', 'agence_telephone', 'horaires', 'guide_bio', 'guide_photo', 'paiements'] as $champ) {
            $valeur = $this->input($champ);
            if (is_string($valeur)) {
                $propre = trim($valeur);
                $this->merge([$champ => $propre !== '' ? $propre : null]);
            }
        }
    }

    public function rules(): array
    {
        return [
            'agence_nom' => ['required', 'string', 'max:120'],
            'agence_email' => ['nullable', 'email', 'max:255'],
            'agence_whatsapp' => ['nullable', 'string', 'regex:/^\+?[\d\s\-\.\(\)]{8,25}$/'],
            'agence_telephone' => ['nullable', 'string', 'regex:/^\+?[\d\s\-\.\(\)]{8,25}$/'],
            'horaires' => ['nullable', 'string', 'max:160'],
            'guide_bio' => ['nullable', 'string', 'max:1000'],
            'guide_photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'guide_photo' => ['nullable', 'string', 'max:500'],
            'paiements' => ['nullable', 'string', 'max:255'],
        ];
    }

    public function messages(): array
    {
        return [
            'agence_email.email' => 'L’adresse email de contact n’est pas valide.',
            'agence_whatsapp.regex' => 'Le numéro WhatsApp n’est pas valide (ex. +221 77 934 10 41).',
            'agence_telephone.regex' => 'Le numéro de téléphone n’est pas valide (ex. +221 77 934 10 41).',
        ];
    }
}
