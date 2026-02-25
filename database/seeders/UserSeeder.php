<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Créer un utilisateur par défaut
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
        ]);

        // Créer quelques utilisateurs supplémentaires
        User::create([
            'name' => 'Comptable',
            'email' => 'comptable@example.com',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'Assistant',
            'email' => 'assistant@example.com',
            'password' => Hash::make('password'),
        ]);
    }
}