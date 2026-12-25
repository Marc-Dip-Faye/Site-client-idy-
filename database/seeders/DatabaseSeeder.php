<?php

namespace Database\Seeders;

use App\Models\Parametre;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(AdminSeeder::class);
        $this->call(AvisSeeder::class);

        $defaults = [
            'agence_nom' => (string) config('teranga.agence.nom', 'Idy — Guide au Sénégal'),
            'agence_email' => (string) config('teranga.agence.email', 'iddrissaguide@gmail.com'),
            'agence_whatsapp' => (string) config('teranga.agence.whatsapp', '+221 77 934 10 41'),
        ];

        $manquants = [];
        foreach ($defaults as $cle => $valeur) {
            if (Parametre::valeur($cle) === null && $valeur !== '') {
                $manquants[$cle] = $valeur;
            }
        }

        if ($manquants !== []) {
            Parametre::definirPlusieurs($manquants);
        }
    }
}
