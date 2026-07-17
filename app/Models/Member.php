<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Member extends Model
{
    use LogsActivity;

    protected $fillable = ['member_code', 'name', 'email', 'phone', 'photo_path', 'joined_at', 'status'];

    protected function casts(): array
    {
        return [
            'joined_at' => 'date',
        ];
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? media_url($this->photo_path) : null;
    }

    public function memberships(): HasMany
    {
        return $this->hasMany(Membership::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(ClassAttendance::class);
    }

    public function activeMembership(): ?Membership
    {
        return $this->memberships()
            ->where('status', 'active')
            ->latest('end_date')
            ->first();
    }
}
