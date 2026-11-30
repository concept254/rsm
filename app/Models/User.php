<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    // "role" and "is_active" are deliberately not mass assignable.
    protected $fillable = ['name', 'email', 'password', 'phone'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    }

    public function hasRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function isBackOffice(): bool
    {
        return $this->hasRole('super_admin', 'manager', 'staff');
    }

    public function homePath(): string
    {
        return match (true) {
            $this->isBackOffice() => '/admin',
            $this->role === 'trader' => '/trader',
            default => '/account',
        };
    }

    public function store()
    {
        return $this->hasOne(Store::class, 'owner_id');
    }

    public function applications()
    {
        return $this->hasMany(TraderApplication::class);
    }
}
