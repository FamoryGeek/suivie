<?php

namespace App\Models;

use Illuminate\Support\Carbon;
use Illuminate\Database\Eloquent\Model;

class DailyRecord extends Model
{
    protected $fillable = [
        'date',
        'poule_id',
        'consommation',
        'oeufs_collectes',
        'taux_ponte',
        'mortalite',
        'observations'
    ];

    public function feeds()
    {
        return $this->belongsToMany(Feed::class, 'daily_feed_records')
                    ->withPivot('quantite')
                    ->withTimestamps();
    }

    public function dailyFeedRecords()
    {
        return $this->hasMany(DailyFeedRecord::class);
    }
    public function poule()
    {
        return $this->belongsTo(Poule::class);
    }

    public function getNombrePoulesAttribute()
    {
        $date = Carbon::parse($this->date);

        $entrees = Poule::where('type', 'entree')
                        ->where('date', '<=', $date)
                        ->sum('nombre');
        $sorties = Poule::where('type', 'sortie')
                        ->where('date', '<=', $date)
                        ->sum('nombre');

        $mortalite = DailyRecord::where('date', '<', $date)
                                ->sum('mortalite');

        return ($entrees - $sorties) - $mortalite;
    }

}
