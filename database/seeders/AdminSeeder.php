<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'idy@gmail.com');
        $password = env('ADMIN_PASSWORD', 'idy@marc2026');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL ou ADMIN_PASSWORD manquant : aucun administrateur créé.');

            return;
        }

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => env('ADMIN_NAME', 'Idy'),
                'password' => Hash::make($password),
            ],
        );
    }
}
