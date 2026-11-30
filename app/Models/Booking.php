<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    protected $guarded = ['id'];

    public function marketDay()
    {
        return $this->belongsTo(MarketDay::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
