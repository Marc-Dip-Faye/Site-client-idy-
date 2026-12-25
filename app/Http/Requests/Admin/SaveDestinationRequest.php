<?php

namespace App\Http\Requests\Admin;

use App\Models\Destination;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class SaveDestinationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    protected function prepareForValidation(): void
    {
        $nom = is_string($this->input('nom')) ? trim($this->input('nom')) : '';

        $this->merge([
            'nom' => $nom,
            'slug' => Str::slug($nom),
            'accroche' => is_string($this->input('accroche')) ? trim($this->input('accroche')) : '',
            'photo_url' => is_string($this->input('photo_url')) ? trim($this->input('photo_url')) : null,
            'photo_alt' => is_string($this->input('photo_alt')) ? trim($this->input('photo_alt')) : null,
            'couleur' => is_string($this->input('couleur')) ? trim($this->input('couleur')) : '#1F5C60',
            'scene' => is_string($this->input('scene')) ? trim($this->input('scene')) : 'scene-hero',
            'actif' => $this->boolean('actif'),
        ]);
    }

    public function rules(): array
    {
        /** @var Destination|null $destination */
        $destination = $this->route('destination');

        return [
            'nom' => ['required', 'string', 'min:2', 'max:100', Rule::unique('destinations', 'nom')->ignore($destination?->id)],
            'slug' => ['required', 'string', 'max:120', Rule::unique('destinations', 'slug')->ignore($destination?->id)],
            'accroche' => ['required', 'string', 'max:200'],
            'photo_file' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'photo_url' => ['nullable', 'string', 'max:500'],
            'photo_alt' => ['nullable', 'string', 'max:255'],
            'scene' => ['nullable', 'string', 'max:60'],
            'couleur' => ['nullable', 'string', 'max:20'],
            'ordre' => ['nullable', 'integer', 'min:0', 'max:999'],
            'actif' => ['required', 'boolean'],
        ];
    }
}
