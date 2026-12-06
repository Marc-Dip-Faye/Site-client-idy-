<?php

namespace Database\Factories;

use App\Enums\StatutReservation;
use App\Models\Excursion;
use App\Models\Reservation;
use Illuminate\Database\Eloquent\Factories\Factory;

class ReservationFactory extends Factory
{
    protected $model = Reservation::class;

    public function definition(): array
    {
        return [
            'reference' => 'TE-'.now()->format('ymd').'-'.strtoupper(fake()->lexify('?????')),
            'excursion_id' => Excursion::factory(),
            'nom' => fake()->name(),
            'whatsapp' => '+221'.fake()->numerify('7########'),
            'email' => fake()->safeEmail(),
            'date_excursion' => fake()->dateTimeBetween('+1 day', '+30 days')->format('Y-m-d'),
            'voyageurs' => fake()->numberBetween(1, 4),
            'lieu_depart' => fake()->optional()->streetAddress(),
            'statut' => StatutReservation::EnAttente,
            'message' => fake()->optional()->sentence(),
        ];
    }

    public function confirmee(): static
    {
        return $this->state(fn () => ['statut' => StatutReservation::Confirmee]);
    }

    public function annulee(): static
    {
        return $this->state(fn () => ['statut' => StatutReservation::Annulee]);
    }
}
