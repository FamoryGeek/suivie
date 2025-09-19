<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Feed extends Model
{
    protected $fillable = ['nom', 'unite','stock'];

    public function entries()
    {
        return $this->hasMany(FeedEntry::class);
    }
    public function dailyRecords()
    {
        return $this->belongsToMany(DailyRecord::class, 'daily_feed_records')
            ->withPivot('quantite')
            ->withTimestamps();
    }
}
