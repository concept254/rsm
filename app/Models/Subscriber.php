<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Subscriber extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['consented_at' => 'datetime', 'unsubscribed_at' => 'datetime'];
}
