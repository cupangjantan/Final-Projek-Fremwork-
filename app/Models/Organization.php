<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    protected $fillable = ['name', 'position', 'color'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Model Event dibuat pada T-10 (CRUD Agenda).
    public function events(): HasMany
    {
        return $this->hasMany(Event::class);
    }
}
