<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poule extends Model
{
    protected $fillable = ['date', 'nombre_poules', 'type', 'motif'];
    public static function getNombrePoulesAtDate($date)
    {
        //Total des poules entrées/sorties jusqu’à cette date
        $mouvements = Poule::where('date', '<=', $date)->sum('nombre_poules');

        //Total mortalité cumulée jusqu’à cette date - 1 (avant la journée en cours)
        $mortalites = DailyRecord::where('date', '<', $date)->sum('mortalite');

        return max(0, $mouvements - $mortalites);
    }
}
