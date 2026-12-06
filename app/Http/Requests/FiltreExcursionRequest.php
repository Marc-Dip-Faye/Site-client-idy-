<?php

namespace App\Http\Requests;

use App\DTO\FiltresExcursionData;
use Illuminate\Foundation\Http\FormRequest;

class FiltreExcursionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            // Les valeurs inconnues (anciens liens, faute de frappe) sont ignorées
            // par FiltresExcursionData::fromArray() plutôt que de produire une 422.
            'q' => ['nullable', 'string', 'max:80'],
            'duree' => ['nullable', 'string', 'max:50'],
            'categorie' => ['nullable', 'string', 'max:50'],
            'region' => ['nullable', 'string', 'max:100'],
            'tri' => ['nullable', 'string', 'max:50'],
            'favoris' => ['nullable', 'string', 'max:2000'],
            'page' => ['nullable', 'integer', 'min:1'],
        ];
    }

    public function toFiltres(): FiltresExcursionData
    {
        return FiltresExcursionData::fromArray($this->validated());
    }
}
