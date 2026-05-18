<?php

namespace App\Services;

use App\Models\Note;
use App\Models\NoteTask;
use App\Models\User;

class NoteService
{
    /**
     * Retrieve a note by its key for the given user.
     * Returns normalized array matching original API response shape.
     */
    public function getNoteByKey(User $user, string $key): array
    {
        $note = Note::where('user_id', $user->id)
            ->where('key', $key)
            ->with('tasks')
            ->first();

        if (! $note) {
            return ['content' => '', 'tasks' => []];
        }

        return [
            'content' => $note->content ?? '',
            'tasks'   => $note->tasks->map(fn(NoteTask $t) => [
                'id'          => $t->task_key,
                'text'        => $t->text,
                'description' => $t->description ?? '',
                'completed'   => (bool) $t->completed,
            ])->values()->all(),
        ];
    }

    /**
     * Create or update a note by key (upsert).
     * Replaces all tasks for the note.
     */
    public function upsertNote(User $user, string $key, string $content, array $tasks): array
    {
        // Upsert the note itself
        $note = Note::updateOrCreate(
            ['user_id' => $user->id, 'key' => $key],
            ['content' => $content]
        );

        // Sync tasks: delete old, insert new
        $note->tasks()->delete();

        foreach ($tasks as $task) {
            NoteTask::create([
                'note_id'     => $note->id,
                'task_key'    => $task['id']          ?? (string) now()->timestampMs(),
                'text'        => $task['text']        ?? '',
                'description' => $task['description'] ?? null,
                'completed'   => $task['completed']   ?? false,
            ]);
        }

        return $this->getNoteByKey($user, $key);
    }
}
