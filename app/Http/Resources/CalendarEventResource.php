<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforms a CalendarEvent into the JSON shape expected by the frontend.
 * Matches the localStorage object structure: { id, date, name, color }
 */
class CalendarEventResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id'    => (string) $this->id,
            'date'  => $this->date->format('Y-m-d'),
            'name'  => $this->name,
            'color' => $this->color,
        ];
    }
}
