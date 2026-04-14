<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Workshop extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'starts_at',
        'duration_minutes',
        'capacity',
        'created_by',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    public function confirmedRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class)->where('status', 'registered');
    }

    public function waitingListRegistrations(): HasMany
    {
        return $this->hasMany(Registration::class)->where('status', 'waiting_list');
    }

    public function availableSeats(): int
    {
        return max(0, $this->capacity - $this->confirmedRegistrations()->count());
    }

    public function isFull(): bool
    {
        return $this->confirmedRegistrations()->count() >= $this->capacity;
    }

    public function endsAt()
    {
        return $this->starts_at->copy()->addMinutes($this->duration_minutes);
    }
}
