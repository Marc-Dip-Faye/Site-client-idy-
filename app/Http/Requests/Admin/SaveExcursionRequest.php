<?php

namespace App\Http\Requests\Admin;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Excursion;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveExcursionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $nom = is_string($this->input('nom')) ? trim($this->input('nom')) : '';
        $slugSaisi = is_string($this->input('slug')) ? trim($this->input('slug')) : '';
        $slug = $slugSaisi !== '' ? Str::slug($slugSaisi) : Str::slug($nom);

        $this->merge([
            'nom' => $nom,
            'slug' => $slug,
            'region' => is_string($this->input('region')) ? trim($this->input('region')) : '',
            'localisation' => is_string($this->input('localisation')) ? trim($this->input('localisation')) : null,
            'horaire_depart' => is_string($this->input('horaire_depart')) ? trim($this->input('horaire_depart')) : null,
            'badge' => is_string($this->input('badge')) ? trim($this->input('badge')) : null,
            'niveau' => is_string($this->input('niveau')) ? trim($this->input('niveau')) : null,
            'resume' => is_string($this->input('resume')) ? trim($this->input('resume')) : '',
            'description' => is_string($this->input('description')) ? trim($this->input('description')) : '',
            'photo_url' => is_string($this->input('photo_url')) ? trim($this->input('photo_url')) : null,
            'photo_alt' => is_string($this->input('photo_alt')) ? trim($this->input('photo_alt')) : null,
            'actif' => $this->boolean('actif'),
        ]);
    }

    public function rules(): array
    {
        /** @var Excursion|null $excursion */
        $excursion = $this->route('excursion');

        return [
            'nom' => ['required', 'string', 'min:2', 'max:160'],
            'slug' => [
                'required',
                'string',
                'max:180',
                'regex:/^[a-z0-9\-]+$/',
                Rule::unique('excursions', 'slug')->ignore($excursion?->id),
            ],
            'resume' => ['required', 'string', 'max:200'],
            'description' => ['required', 'string', 'max:5000'],
            'duree' => ['required', Rule::enum(DureeExcursion::class)],
            'categorie' => ['required', Rule::enum(CategorieExcursion::class)],
            'region' => ['required', 'string', 'max:100', Rule::exists('destinations', 'nom')],
            'localisation' => ['nullable', 'string', 'max:200'],
            'horaire_depart' => ['nullable', 'string', 'max:100'],
            'badge' => ['nullable', 'string', 'max:60'],
            'groupe_max' => ['required', 'integer', 'min:1', 'max:50'],
            'niveau' => ['nullable', 'string', 'max:80'],
            'scene' => ['nullable', 'string', 'max:60'],
            'ordre' => ['nullable', 'integer', 'min:0', 'max:999'],
            'actif' => ['required', 'boolean'],
            'inclus_texte' => ['nullable', 'string', 'max:2000'],
            'photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'photo_alt' => ['nullable', 'string', 'max:255'],
            'galerie_files' => ['nullable', 'array', 'max:10'],
            'galerie_files.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'galerie_nouvelles_urls' => ['nullable', 'string', 'max:4000'],
            'galerie_supprimer' => ['nullable', 'array'],
            'galerie_supprimer.*' => ['string'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'region.required' => 'Choisissez un lieu existant pour cette excursion.',
            'region.exists' => 'Le lieu sélectionné n’existe pas encore. Créez-le d’abord dans « Destinations / Lieux ».',
        ];
    }

    /**
     * @return array<int, string>
     */
    public function inclusList(): array
    {
        $lignes = preg_split('/\R+/', (string) $this->input('inclus_texte', '')) ?: [];

        return array_values(array_filter(array_map('trim', $lignes), fn (string $l): bool => $l !== ''));
    }
}
