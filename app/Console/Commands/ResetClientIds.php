<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ResetClientIds extends Command
{
    protected $signature = 'clients:reset-ids';
    protected $description = 'Réinitialise les IDs des clients pour éviter les sauts de numéros';

    public function handle()
    {
        $this->info('Début de la réinitialisation des IDs des clients...');

        // Désactiver temporairement les contraintes de clés étrangères
        DB::statement('SET FOREIGN_KEY_CHECKS=0');

        try {
            // Créer une table temporaire pour stocker les anciennes et nouvelles valeurs d'ID
            DB::statement('CREATE TEMPORARY TABLE temp_ids AS 
                SELECT id as old_id, ROW_NUMBER() OVER (ORDER BY id) as new_id 
                FROM clients');

            // Mettre à jour les transactions avec les nouveaux IDs
            DB::statement('UPDATE transactions t 
                JOIN temp_ids ti ON t.client_id = ti.old_id 
                SET t.client_id = ti.new_id');

            // Mettre à jour les IDs des clients
            DB::statement('UPDATE clients c 
                JOIN temp_ids ti ON c.id = ti.old_id 
                SET c.id = ti.new_id');

            // Réinitialiser l'auto-increment
            DB::statement('ALTER TABLE clients AUTO_INCREMENT = 1');

            // Supprimer la table temporaire
            DB::statement('DROP TEMPORARY TABLE IF EXISTS temp_ids');

            $this->info('Les IDs des clients ont été réinitialisés avec succès !');
        } catch (\Exception $e) {
            $this->error('Une erreur est survenue : ' . $e->getMessage());
        } finally {
            // Réactiver les contraintes de clés étrangères
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
        }
    }
}
