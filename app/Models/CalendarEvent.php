<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CalendarEvent extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'date',
        'name',
        'color',
    ];

    protected $casts = [
        'date' => 'date:Y-m-d',
    ];

    // Allowed colors (matching the original EVENT_COLORS keys)
    public const COLORS = ['pine', 'blue', 'purple', 'orange'];

    // ─── Relationships ────────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // ─── Scopes ──────────────────────────────────────────────────────
    public function scopeForUser($query, int $userId): void
    {
        $query->where('user_id', $userId)->orderBy('date');
    }
}
