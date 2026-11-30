<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    public $incrementing = false;

    public $timestamps = false;

    protected $primaryKey = 'key';

    protected $keyType = 'string';

    protected $guarded = [];

    /** Saved values on top of the defaults in config/rsm.php. */
    public static function values(): array
    {
        return array_merge(config('rsm.settings'), static::pluck('value', 'key')->map(fn ($v) => (string) $v)->all());
    }
}
