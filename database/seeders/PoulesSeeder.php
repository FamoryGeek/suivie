<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feed;
use App\Models\FeedEntry;
use App\Models\DailyRecord;
use Illuminate\Support\Facades\DB;

class PoulesSeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        Feed::truncate();
        FeedEntry::truncate();
        DailyRecord::truncate();
        DB::table('daily_feed_records')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 1. Créons quelques aliments
        $feeds = [
            ['nom' => 'Maïs', 'unite' => 'kg', 'stock' => 200],
            ['nom' => 'Soja', 'unite' => 'kg', 'stock' => 100],
            ['nom' => 'Son de blé', 'unite' => 'kg', 'stock' => 150],
            ['nom' => 'Poisson séché', 'unite' => 'kg', 'stock' => 50],
        ];

        foreach ($feeds as $f) {
            Feed::create($f);
        }

        // 2. Ajoutons quelques entrées de stock (achats)
        foreach (Feed::all() as $feed) {
            FeedEntry::create([
                'feed_id' => $feed->id,
                'date' => now()->subDays(rand(5,15)),
                'quantite' => rand(50, 150),
                'fournisseur' => 'Fournisseur ' . $feed->nom,
                'notes' => 'Achat initial de ' . $feed->nom,
            ]);

            // On ajoute aussi au stock
            $feed->increment('stock', 50);
        }

        // 3. Créons des saisies quotidiennes pour 10 jours
        $date = now()->subDays(10);
        for ($i=0; $i<10; $i++) {
            $jour = $date->copy()->addDays($i);

            $nombrePoules = 100;
            $mortalite = rand(0, 2); // parfois aucune, parfois 1 ou 2
            $oeufs = rand(70, 95); // production journalière
            $feedsConsumed = [];

            // Consommation aléatoire par aliment
            foreach (Feed::all() as $feed) {
                $qte = rand(5, 15); // kg consommés par jour
                $feedsConsumed[$feed->id] = $qte;

                // décrémenter le stock
                $feed->decrement('stock', $qte);
            }

            // Création de l’enregistrement quotidien
            $daily = DailyRecord::create([
                'date' => $jour,
                'nombre_poules' => $nombrePoules,
                'consommation' => array_sum($feedsConsumed),
                'oeufs_collectes' => $oeufs,
                'taux_ponte' => ($oeufs / $nombrePoules) * 100,
                'mortalite' => $mortalite,
                'observations' => $mortalite > 0 ? "$mortalite poule(s) morte(s)" : null,
            ]);

            // Associer les aliments consommés
            foreach ($feedsConsumed as $feedId => $qte) {
                $daily->feeds()->attach($feedId, ['quantite' => $qte]);
            }
        }
    }
}
