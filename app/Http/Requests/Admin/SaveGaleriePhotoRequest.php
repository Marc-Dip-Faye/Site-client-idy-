<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class SaveGaleriePhotoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $clean = fn (string $key): ?string => is_string($this->input($key)) ? trim($this->input($key)) : null;

        $this->merge([
            'titre' => $clean('titre') ?? '',
            'legende' => $clean('legende'),
            'categorie' => $clean('categorie'),
            'lieu' => $clean('lieu'),
            'photo_url' => $clean('photo_url'),
            'actif' => $this->boolean('actif', true),
        ]);
    }

    public function rules(): array
    {
        $estCreation = $this->route('photo') === null;

        return [
            'titre' => [$estCreation ? 'nullable' : 'required', 'string', 'max:140'],
            'legende' => ['nullable', 'string', 'max:255'],
            'categorie' => ['nullable', 'string', 'max:60'],
            'lieu' => ['nullable', 'string', 'max:120'],
            'ordre' => ['nullable', 'integer', 'min:0', 'max:999'],
            'actif' => ['required', 'boolean'],
            'photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_files' => ['nullable', 'array', 'max:12'],
            'photo_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_url' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if ($this->route('photo') !== null) {
                return;
            }

            $aFichiers = $this->hasFile('photo_files') || $this->hasFile('photo_file');
            $aUrl = filled($this->input('photo_url'));

            if (! $aFichiers && ! $aUrl) {
                $validator->errors()->add('photo_files', 'Importez au moins une photo ou collez une URL d’image.');
            }
        });
    }
}
