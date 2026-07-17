<?php

namespace App\Models;

use App\Traits\LogsActivity;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class GymClass extends Model
{
    use LogsActivity;

    protected $table = 'classes';

    protected $fillable = ['title', 'trainer_id', 'schedule_at', 'capacity', 'status'];

    protected function casts(): array
    {
        return [
            'schedule_at' => 'datetime',
        ];
    }

    public function trainer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'trainer_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(ClassAttendance::class, 'class_id');
    }

    public function isFull(): bool
    {
        return $this->attendances()->count() >= $this->capacity;
    }

    public function seatsLeft(): int
    {
        return max(0, $this->capacity - $this->attendances()->count());
    }
}
