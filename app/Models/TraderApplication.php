<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class TraderApplication extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['photos' => 'array'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
