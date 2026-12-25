<?php

namespace Database\Factories;

use App\Models\Avis;
use App\Models\Excursion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Avis>
 */
class AvisFactory extends Factory
{
    protected $model = Avis::class;

    public function definition(): array
    {
        return [
            'excursion_id' => Excursion::factory(),
            'nom' => fake()->name(),
            'ville' => fake()->city(),
            'note' => fake()->numberBetween(4, 5),
            'commentaire' => fake()->sentence(14),
            'publie' => true,
        ];
    }
}
