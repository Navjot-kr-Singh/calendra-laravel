<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Requests\UpdateEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use App\Services\EventService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    public function __construct(private readonly EventService $eventService) {}

    /**
     * GET /api/events
     * Returns all events for the authenticated user, newest first.
     */
    public function index(): AnonymousResourceCollection
    {
        $events = $this->eventService->getUserEvents(auth()->user());
        return EventResource::collection($events);
    }

    /**
     * POST /api/events
     * Creates a new event.
     */
    public function store(StoreEventRequest $request): EventResource
    {
        $event = $this->eventService->createEvent(auth()->user(), $request->validated());
        return new EventResource($event);
    }

    /**
     * PATCH /api/events/{event}
     * Updates an existing event (owner-only via policy).
     */
    public function update(UpdateEventRequest $request, Event $event): EventResource|JsonResponse
    {
        // Ensure the event belongs to the authenticated user
        if ($event->user_id !== auth()->id()) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $updated = $this->eventService->updateEvent($event, $request->validated());
        return new EventResource($updated);
    }

    /**
     * DELETE /api/events/{event}
     * Deletes an event (owner-only).
     */
    public function destroy(Event $event): JsonResponse
    {
        if ($event->user_id !== auth()->id()) {
            return response()->json(['message' => 'Event not found'], 404);
        }

        $this->eventService->deleteEvent($event);
        return response()->json(['message' => 'Event deleted']);
    }
}
