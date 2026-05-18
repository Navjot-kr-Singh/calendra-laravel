<?php

namespace App\Services;

use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

class EventService
{
    /**
     * Get all events for a given user, newest first.
     */
    public function getUserEvents(User $user): Collection
    {
        return Event::where('user_id', $user->id)
            ->latest()
            ->get();
    }

    /**
     * Create a new event for the user.
     */
    public function createEvent(User $user, array $data): Event
    {
        return Event::create([
            'user_id'     => $user->id,
            'name'        => $data['name'],
            'duration'    => $data['duration'] ?? 30,
            'description' => $data['description'] ?? null,
            'is_active'   => $data['is_active'] ?? true,
        ]);
    }

    /**
     * Update an existing event. Only the owner can update.
     */
    public function updateEvent(Event $event, array $data): Event
    {
        $event->update(array_filter([
            'name'        => $data['name']        ?? null,
            'duration'    => $data['duration']    ?? null,
            'description' => $data['description'] ?? null,
            'is_active'   => $data['is_active']   ?? null,
        ], fn($v) => $v !== null));

        // Handle boolean is_active separately since false is falsy
        if (array_key_exists('is_active', $data)) {
            $event->update(['is_active' => $data['is_active']]);
        }

        return $event->fresh();
    }

    /**
     * Permanently delete an event.
     */
    public function deleteEvent(Event $event): void
    {
        $event->delete();
    }
}
