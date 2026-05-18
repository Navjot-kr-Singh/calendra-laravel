<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NoteTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'note_id',
        'task_key',
        'text',
        'description',
        'completed',
    ];

    protected $casts = [
        'completed' => 'boolean',
    ];

    // ─── Relationships ────────────────────────────────────────────────
    public function note(): BelongsTo
    {
        return $this->belongsTo(Note::class);
    }
}
