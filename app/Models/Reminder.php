<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'remind_at',
        'is_completed',
        'is_recurring',
        'recurrence_type',
        'recurrence_interval',
    ];

    protected $casts = [
        'remind_at' => 'datetime',
        'is_completed' => 'boolean',
        'is_recurring' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function duplicateForNextOccurrence(): self
    {
        $nextDate = match ($this->recurrence_type) {
            'daily' => $this->remind_at->copy()->addDays($this->recurrence_interval),
            'weekly' => $this->remind_at->copy()->addWeeks($this->recurrence_interval),
            'monthly' => $this->remind_at->copy()->addMonths($this->recurrence_interval),
            default => $this->remind_at->copy()->addDay(),
        };

        return $this->replicate()->fill([
            'remind_at' => $nextDate,
            'is_completed' => false,
        ]);
    }
}