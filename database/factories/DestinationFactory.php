<?php

namespace Database\Factories;

use App\Models\Destination;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Destination>
 */
class DestinationFactory extends Factory
{
    protected $model = Destination::class;

    public function definition(): array
    {
        $nom = fake()->unique()->city();

        return [
            'nom' => $nom,
            'slug' => Str::slug($nom),
            'accroche' => fake()->sentence(5),
            'photo_url' => null,
            'photo_alt' => $nom,
            'scene' => 'scene-hero',
            'couleur' => '#1F5C60',
            'ordre' => fake()->numberBetween(0, 10),
            'actif' => true,
        ];
    }
}
