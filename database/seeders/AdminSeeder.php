<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::query()->exists()) {
            return;
        }

        $email = env('ADMIN_EMAIL', 'idy@gmail.com');
        $password = env('ADMIN_PASSWORD', 'idy@marc2026');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL ou ADMIN_PASSWORD manquant : aucun administrateur créé.');

            return;
        }

        User::create([
            'name' => env('ADMIN_NAME', 'Idrisse'),
            'email' => $email,
            'password' => Hash::make($password),
        ]);
    }
}
