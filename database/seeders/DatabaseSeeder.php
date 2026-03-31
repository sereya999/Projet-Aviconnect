<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Super Admin
        User::updateOrCreate(
            ['email' => 'test@gmail.com'], // Recherche par email (unique)
            [
                'name' => 'Super Admin',
                'password' => bcrypt('password'), // Mot de passe mis à jour à chaque seed
                'role' => 'super_admin',
                'email_verified_at' => now(), // Optionnel : utile si tu as vérification d'email
            ]
        );

        // Admin classique
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => bcrypt('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Optionnel : utilisateurs aléatoires (sans risque de conflit)
        // User::factory(10)->create();
    }
}