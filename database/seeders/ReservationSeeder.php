<?php

namespace Database\Seeders;

use App\Enums\StatutReservation;
use App\Models\Excursion;
use App\Models\Reservation;
use Illuminate\Database\Seeder;

class ReservationSeeder extends Seeder
{
    public function run(): void
    {
        $excursions = Excursion::all();

        if ($excursions->isEmpty()) {
            return;
        }

        foreach (range(1, 3) as $i) {
            Reservation::factory()->create([
                'excursion_id' => $excursions->random()->id,
                'statut' => StatutReservation::EnAttente,
            ]);
        }

        foreach (range(1, 2) as $i) {
            Reservation::factory()->confirmee()->create([
                'excursion_id' => $excursions->random()->id,
            ]);
        }

        Reservation::factory()->annulee()->create([
            'excursion_id' => $excursions->random()->id,
        ]);
    }
}
