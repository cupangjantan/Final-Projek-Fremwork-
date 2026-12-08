<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reminder extends Model
{
    protected $fillable = ['task_id', 'remind_at', 'level', 'is_read'];

    protected function casts(): array
    {
        return [
            'remind_at' => 'datetime',
            'is_read'   => 'boolean',
        ];
    }

    public function task(): BelongsTo
    {
        return $this->belongsTo(Task::class);
    }
}