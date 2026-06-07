<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    public function genre()
    {
        return $this->belongsTo(Genre::class);
    }

    public function venue()
    {
        return $this->belongsTo(Venue::class);
    }

    public function artist()
    {
        return $this->belongsTo(Artist::class);
    }
}
