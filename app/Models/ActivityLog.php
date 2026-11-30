<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $guarded = ['id'];

    public static function record(string $action): void
    {
        static::create(['user_id' => auth()->id(), 'action' => mb_substr($action, 0, 200)]);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
