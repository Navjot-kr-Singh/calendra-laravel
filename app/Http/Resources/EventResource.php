<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms an Event model into the JSON shape expected by the frontend.
 * Preserves backward-compatible _id field for JS that references event._id.
 */
class EventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            '_id'         => (string) $this->id,   // backward-compat alias
            'id'          => $this->id,
            'userId'      => (string) $this->user_id,
            'name'        => $this->name,
            'duration'    => $this->duration,
            'description' => $this->description ?? '',
            'isActive'    => (bool) $this->is_active,
            'createdAt'   => $this->created_at->toISOString(),
        ];
    }
}
