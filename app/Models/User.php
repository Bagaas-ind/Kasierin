<?php

namespace App\Models;

use App\Models\Concerns\BelongsToStore;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable, BelongsToStore;

    protected $fillable = ['store_id', 'name', 'email', 'google_id', 'email_verified_at', 'password', 'role', 'is_active'];
    protected $hidden = ['password', 'remember_token', 'pos_pin'];

    protected function casts(): array
    {
        return ['email_verified_at' => 'datetime', 'password' => 'hashed', 'is_active' => 'boolean'];
    }

    public const ROLES = ['owner' => 'Owner', 'admin' => 'Admin', 'kasir' => 'Kasir'];

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function hasRole(string|array $roles): bool
    {
        return in_array($this->role, (array) $roles, true);
    }
}
