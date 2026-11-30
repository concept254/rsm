<?php

namespace App\Models;

use App\Models\Concerns\HasSlug;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use HasSlug;
    protected $guarded = ['id'];

    protected $casts = ['published_at' => 'datetime'];

    protected static function booted(): void
    {
        // A story gets its publish date the first time it is approved.
        static::saving(function (Post $post) {
            if ($post->status === 'approved' && ! $post->published_at) {
                $post->published_at = now();
            }
        });
    }

    public function scopeLive(Builder $q): void
    {
        $q->where('status', 'approved')->where('published_at', '<=', now());
    }
}
