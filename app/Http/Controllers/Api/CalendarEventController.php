<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCalendarEventRequest;
use App\Http\Resources\CalendarEventResource;
use App\Models\CalendarEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class CalendarEventController extends Controller
{
    /**
     * GET /api/calendar-events
     * Returns all custom calendar events for the authenticated user.
     */
    public function index(): AnonymousResourceCollection
    {
        $events = CalendarEvent::where('user_id', auth()->id())
            ->orderBy('date')
            ->get();

        return CalendarEventResource::collection($events);
    }

    /**
     * POST /api/calendar-events
     * Creates a custom calendar event (persisted, replaces localStorage).
     */
    public function store(StoreCalendarEventRequest $request): CalendarEventResource
    {
        $event = CalendarEvent::create([
            'user_id' => auth()->id(),
            'date'    => $request->date,
            'name'    => $request->name,
            'color'   => $request->color,
        ]);

        return new CalendarEventResource($event);
    }

    /**
     * DELETE /api/calendar-events/{event}
     * Removes a custom calendar event (owner-only).
     */
    public function destroy(CalendarEvent $event): JsonResponse
    {
        if ($event->user_id !== auth()->id()) {
            return response()->json(['message' => 'Not found'], 404);
        }

        $event->delete();
        return response()->json(['message' => 'Deleted']);
    }
}
