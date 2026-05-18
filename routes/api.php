<?php

use App\Http\Controllers\Api\CalendarEventController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\NoteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| All API routes require session-based auth (Sanctum SPA mode).
| The frontend sends the XSRF-TOKEN cookie automatically.
| Rate limiting: 60 requests per minute per user.
|--------------------------------------------------------------------------
*/

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function () {

    // ─── Events (matches original Express: /api/events) ──────────────
    Route::get('/events',        [EventController::class, 'index']);
    Route::post('/events',       [EventController::class, 'store']);
    Route::patch('/events/{event}',  [EventController::class, 'update']);
    Route::delete('/events/{event}', [EventController::class, 'destroy']);

    // ─── Notes (matches original Express: /api/notes/:key) ───────────
    // The key can contain slashes (e.g. date ranges), so we use a wildcard
    Route::get('/notes/{key}',  [NoteController::class, 'show'])
         ->where('key', '.*');
    Route::post('/notes/{key}', [NoteController::class, 'upsert'])
         ->where('key', '.*');

    // ─── Calendar Events (NEW: replaces localStorage) ────────────────
    Route::get('/calendar-events',           [CalendarEventController::class, 'index']);
    Route::post('/calendar-events',          [CalendarEventController::class, 'store']);
    Route::delete('/calendar-events/{event}', [CalendarEventController::class, 'destroy']);
});
