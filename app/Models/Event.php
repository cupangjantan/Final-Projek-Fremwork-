<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    protected $fillable = [
        'organization_id', 'title', 'event_date',
        'start_time', 'end_time', 'location', 'notes',
    ];

    protected $casts = [
        'event_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    /** Jam dalam format H:i (kolom time dari DB berformat H:i:s). */
    public function getStartHourAttribute(): string
    {
        return substr($this->start_time, 0, 5);
    }

    public function getEndHourAttribute(): string
    {
        return substr($this->end_time, 0, 5);
    }
}
