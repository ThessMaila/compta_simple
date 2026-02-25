<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Client;

class ClientSeeder extends Seeder
{
    public function run()
    {
        // Client 1 : Client débiteur
        Client::create([
            'nom' => 'Diallo',
            'prenom' => 'Mamadou',
            'adresse' => 'Rue 123, Dakar',
            'email' => 'mamadou.diallo@example.com',
            'telephone' => '77 123 45 67',
            'solde_initial' => 150000, // Débiteur de 150,000 FCFA
        ]);

        // Client 2 : Client créditeur
        Client::create([
            'nom' => 'Sow',
            'prenom' => 'Fatou',
            'adresse' => 'Avenue 456, Dakar',
            'email' => 'fatou.sow@example.com',
            'telephone' => '76 234 56 78',
            'solde_initial' => -50000, // Créditeur de 50,000 FCFA
        ]);

        // Client 3 : Nouveau client sans solde
        Client::create([
            'nom' => 'Ndiaye',
            'prenom' => 'Ousmane',
            'adresse' => 'Boulevard 789, Dakar',
            'email' => 'ousmane.ndiaye@example.com',
            'telephone' => '70 345 67 89',
            'solde_initial' => 0,
        ]);
    }
}