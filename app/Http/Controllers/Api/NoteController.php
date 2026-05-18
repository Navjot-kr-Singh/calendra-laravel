<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpsertNoteRequest;
use App\Services\NoteService;
use Illuminate\Http\JsonResponse;

class NoteController extends Controller
{
    public function __construct(private readonly NoteService $noteService) {}

    /**
     * GET /api/notes/{key}
     * Retrieves a note by its date key. Returns empty content/tasks if not found.
     * Matches the original Express GET /api/notes/:key behavior.
     */
    public function show(string $key): JsonResponse
    {
        $data = $this->noteService->getNoteByKey(auth()->user(), $key);
        return response()->json($data);
    }

    /**
     * POST /api/notes/{key}
     * Upserts (create or update) a note and its tasks.
     * Matches the original Express POST /api/notes/:key behavior.
     */
    public function upsert(UpsertNoteRequest $request, string $key): JsonResponse
    {
        $data = $this->noteService->upsertNote(
            auth()->user(),
            $key,
            $request->input('content', ''),
            $request->input('tasks', [])
        );

        return response()->json(['message' => 'Saved successfully', 'note' => $data]);
    }
}
