<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date', 'is_active' => 'boolean'];

    public function scopeCurrent(Builder $q): void
    {
        $today = today()->toDateString();
        $q->where('is_active', true)->whereDate('starts_on', '<=', $today)->whereDate('ends_on', '>=', $today);
    }
}
