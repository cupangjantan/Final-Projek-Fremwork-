<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'course_id', 'title', 'description',
        'deadline_at', 'est_minutes', 'priority', 'status', 'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'deadline_at'  => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function reminders(): HasMany
    {
        return $this->hasMany(Reminder::class);
    }

        public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function isOverdue(): bool
    {
        if ($this->status === 'selesai') {
            return $this->completed_at !== null && $this->completed_at->gt($this->deadline_at);
        }

        return $this->deadline_at->isPast();
    }

    public function scopeOverdue($query)
    {
        return $query->where(function ($q) {
            $q->where(fn ($q) => $q->where('status', '!=', 'selesai')->where('deadline_at', '<', now()))
              ->orWhere(fn ($q) => $q->where('status', 'selesai')->whereColumn('completed_at', '>', 'deadline_at'));
        });
    }

    public function scopeFilter($query, array $filters)
    {
        return $query
            ->when($filters['search'] ?? null, function ($q, $keyword) {
                $q->where(function ($q) use ($keyword) {
                    $q->where('title', 'like', "%{$keyword}%")
                      ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->when($filters['priority'] ?? null, fn ($q, $v) => $q->where('priority', $v))
            ->when($filters['status'] ?? null, fn ($q, $v) => $q->where('status', $v))
            ->when($filters['from'] ?? null, fn ($q, $v) => $q->whereDate('deadline_at', '>=', $v))
            ->when($filters['to'] ?? null, fn ($q, $v) => $q->whereDate('deadline_at', '<=', $v));
    }
}
