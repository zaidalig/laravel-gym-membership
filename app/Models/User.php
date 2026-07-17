<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function classes(): HasMany
    {
        return $this->hasMany(GymClass::class, 'trainer_id');
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public function canManageUsers(): bool
    {
        return $this->role === 'owner';
    }

    public function canManageGym(): bool
    {
        return in_array($this->role, ['owner', 'trainer'], true);
    }

    public function canManageMemberships(): bool
    {
        return in_array($this->role, ['owner', 'receptionist'], true);
    }

    public function canManageAttendance(): bool
    {
        return $this->canManageGym() || $this->canManageMemberships();
    }

}
