<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feed;
use App\Models\DailyRecord;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Créer des aliments
        $feeds = [
            ['nom' => 'Pondeuse Standard', 'stock' => 1000],
            ['nom' => 'Blé', 'stock' => 800],
            ['nom' => 'Maïs', 'stock' => 900],
            ['nom' => 'Complément Calcium', 'stock' => 300],
            ['nom' => 'Vitamines', 'stock' => 200],
        ];

        foreach ($feeds as $f) {
            Feed::create($f);
        }
    }


}
