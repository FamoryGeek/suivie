<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DailyFeedRecord extends Model
{
     protected $fillable = [
        'daily_record_id',
        'feed_id',
        'quantite'
    ];

    public function dailyRecord()
    {
        return $this->belongsTo(DailyRecord::class);
    }

    public function feed()
    {
        return $this->belongsTo(Feed::class);
    }
}
