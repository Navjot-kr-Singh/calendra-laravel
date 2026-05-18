<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Note extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'key',
        'content',
    ];

    // ─── Relationships ────────────────────────────────────────────────
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(NoteTask::class)->orderBy('id');
    }

    // ─── Scopes ──────────────────────────────────────────────────────
    public function scopeForUserAndKey($query, int $userId, string $key): void
    {
        $query->where('user_id', $userId)->where('key', $key);
    }
}
