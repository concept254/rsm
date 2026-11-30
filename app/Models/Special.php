<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Special extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['starts_on' => 'date', 'ends_on' => 'date'];

    public function scopeCurrent(Builder $q): void
    {
        $today = today()->toDateString();
        $q->where('specials.status', 'approved')->whereDate('starts_on', '<=', $today)->whereDate('ends_on', '>=', $today);
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
