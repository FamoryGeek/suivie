<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeedEntry extends Model
{
     protected $fillable = ['feed_id', 'date', 'quantite', 'fournisseur', 'notes'];

    public function feed()
    {
        return $this->belongsTo(Feed::class);
    }
}
