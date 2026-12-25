<?php

namespace Database\Factories;

use App\Models\GaleriePhoto;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GaleriePhoto>
 */
class GaleriePhotoFactory extends Factory
{
    protected $model = GaleriePhoto::class;

    public function definition(): array
    {
        return [
            'titre' => fake()->sentence(3),
            'legende' => fake()->sentence(8),
            'categorie' => fake()->randomElement(['Culture', 'Nature', 'Aventure', 'Artisanat', 'Moments']),
            'lieu' => fake()->randomElement(['Île de Gorée', 'Dakar', 'Delta du Saloum', 'Désert de Lompoul', 'Saint-Louis']),
            'photo_url' => 'https://images.unsplash.com/photo-1758061290777-33c64d1e8369?auto=format&fit=crop&w=1200&q=75',
            'ordre' => fake()->numberBetween(0, 10),
            'actif' => true,
        ];
    }
}
