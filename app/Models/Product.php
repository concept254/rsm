<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasSlug;
    protected $guarded = ['id'];

    protected $casts = ['price_cents' => 'integer', 'stock' => 'integer'];

    /** Visible to the public: the product and its store are both approved. */
    public function scopeLive(Builder $q): void
    {
        $q->where('products.status', 'approved')->whereHas('store', fn ($s) => $s->where('status', 'approved'));
    }

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    /** The cheapest special running today, if any. */
    public function activeSpecial()
    {
        return $this->hasOne(Special::class)->current()->whereNotNull('special_price_cents')->orderBy('special_price_cents');
    }

    public function currentPriceCents(): int
    {
        $special = $this->activeSpecial;

        return $special ? min($special->special_price_cents, $this->price_cents) : $this->price_cents;
    }
}
