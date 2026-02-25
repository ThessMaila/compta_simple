<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Transaction;
use App\Models\Client;
use Carbon\Carbon;

class TransactionSeeder extends Seeder
{
    public function run()
    {
        // Récupérer les clients
        $client1 = Client::where('nom', 'Diallo')->first();
        $client2 = Client::where('nom', 'Sow')->first();
        $client3 = Client::where('nom', 'Ndiaye')->first();

        if ($client1) {
            // Transactions pour le client débiteur
            Transaction::create([
                'client_id' => $client1->id,
                'date' => Carbon::now()->subDays(30),
                'libelle' => 'Achat de marchandises',
                'debit' => 200000,
                'credit' => 0,
            ]);

            Transaction::create([
                'client_id' => $client1->id,
                'date' => Carbon::now()->subDays(20),
                'libelle' => 'Paiement partiel',
                'debit' => 0,
                'credit' => 100000,
            ]);

            Transaction::create([
                'client_id' => $client1->id,
                'date' => Carbon::now()->subDays(10),
                'libelle' => 'Nouvelle commande',
                'debit' => 75000,
                'credit' => 0,
            ]);
        }

        if ($client2) {
            // Transactions pour le client créditeur
            Transaction::create([
                'client_id' => $client2->id,
                'date' => Carbon::now()->subDays(15),
                'libelle' => 'Achat de produits',
                'debit' => 100000,
                'credit' => 0,
            ]);

            Transaction::create([
                'client_id' => $client2->id,
                'date' => Carbon::now()->subDays(5),
                'libelle' => 'Paiement total',
                'debit' => 0,
                'credit' => 150000,
            ]);
        }

        if ($client3) {
            // Transactions pour le nouveau client
            Transaction::create([
                'client_id' => $client3->id,
                'date' => Carbon::now()->subDays(2),
                'libelle' => 'Première commande',
                'debit' => 80000,
                'credit' => 0,
            ]);

            Transaction::create([
                'client_id' => $client3->id,
                'date' => Carbon::now()->subDay(),
                'libelle' => 'Acompte',
                'debit' => 0,
                'credit' => 30000,
            ]);
        }
    }
}