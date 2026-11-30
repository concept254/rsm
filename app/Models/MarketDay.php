<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class MarketDay extends Model
{
    protected $guarded = ['id'];

    protected $casts = ['date' => 'date', 'has_boot_sale' => 'boolean', 'is_open' => 'boolean'];

    public function scopeUpcoming(Builder $q): void
    {
        // Today stops being bookable once the market closes at 16:00.
        $from = now()->hour >= 16 ? today()->addDay() : today();
        $q->where('is_open', true)->whereDate('date', '>=', $from->toDateString())->orderBy('date');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
