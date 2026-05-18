<?php

namespace App\Http\Requests;

use App\Models\CalendarEvent;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCalendarEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'date'  => ['required', 'date_format:Y-m-d'],
            'name'  => ['required', 'string', 'max:255'],
            'color' => ['required', Rule::in(CalendarEvent::COLORS)],
        ];
    }
}
