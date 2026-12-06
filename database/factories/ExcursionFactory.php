<?php

namespace Database\Factories;

use App\Enums\CategorieExcursion;
use App\Enums\DureeExcursion;
use App\Models\Excursion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ExcursionFactory extends Factory
{
    protected $model = Excursion::class;

    public function definition(): array
    {
        $nom = fake()->unique()->words(2, true);

        return [
            'nom' => ucfirst($nom),
            'slug' => Str::slug($nom),
            'resume' => fake()->sentence(12),
            'description' => fake()->paragraphs(2, true),
            'duree' => fake()->randomElement(DureeExcursion::cases()),
            'categorie' => fake()->randomElement(CategorieExcursion::cases()),
            'region' => fake()->randomElement(['Dakar', 'Thiès', 'Fatick', 'Louga', 'Saint-Louis']),
            'localisation' => fake()->city(),
            'horaire_depart' => fake()->randomElement(['Environ 3 h', 'Environ 4 h', 'Environ 7 h']),
            'inclus' => ['Transport', 'Guide accompagnateur'],
            'badge' => null,
            'badge_color' => null,
            'note' => fake()->randomFloat(1, 4, 5),
            'avis_count' => fake()->numberBetween(10, 400),
            'groupe_max' => fake()->numberBetween(8, 12),
            'niveau' => fake()->randomElement(['Tous niveaux', 'Facile', 'Modéré']),
            'scene' => null,
            'image' => null,
            'actif' => true,
            'ordre' => fake()->numberBetween(0, 10),
        ];
    }

    public function inactive(): static
    {
        return $this->state(fn () => ['actif' => false]);
    }
}
