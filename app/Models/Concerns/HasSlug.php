<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

/** Creates a unique slug from the title or name when a record is first saved. */
trait HasSlug
{
    protected static function bootHasSlug(): void
    {
        static::creating(function ($model) {
            if ($model->slug) {
                return;
            }
            $base = Str::slug($model->title ?? $model->name) ?: 'item';
            $slug = $base;
            for ($i = 2; static::where('slug', $slug)->exists(); $i++) {
                $slug = "$base-$i";
            }
            $model->slug = $slug;
        });
    }
}
