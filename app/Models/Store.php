<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasSlug;
    protected $guarded = ['id'];

    protected $casts = ['is_featured' => 'boolean'];

    public function scopeLive(Builder $q): void
    {
        $q->where('status', 'approved');
    }

    public function owner()
    {
        return $this->belongsTo(User::class, 'owner_id');
    }

    public function products()
    {
        return $this->hasMany(Product::class);
    }

    public function specials()
    {
        return $this->hasMany(Special::class);
    }

    public function gallery()
    {
        return $this->hasMany(GalleryImage::class);
    }
}
