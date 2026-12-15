<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_OWNER = 'owner';
    public const ROLE_SUPERVISOR = 'supervisor';
    public const ROLE_STAFF_KITCHEN = 'staff_kitchen';
    public const ROLE_KASIR = 'kasir';

    public const ROLE_OPTIONS = [
        self::ROLE_OWNER => 'Owner',
        self::ROLE_SUPERVISOR => 'Supervisor',
        self::ROLE_STAFF_KITCHEN => 'Staf Kitchen',
        self::ROLE_KASIR => 'Kasir',
    ];

    protected $fillable = [
        'name',
        'username',
        'role',
        'is_active',
        'password',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    public function hasRole(string | array $roles): bool
    {
        return in_array($this->role, (array) $roles, true);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLE_OPTIONS[$this->role] ?? ucfirst((string) $this->role);
    }
}