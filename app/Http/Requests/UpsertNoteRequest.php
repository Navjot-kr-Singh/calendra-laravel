<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpsertNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'content'             => ['nullable', 'string'],
            'tasks'               => ['array'],
            'tasks.*.id'          => ['sometimes', 'string'],
            'tasks.*.text'        => ['required_with:tasks.*', 'string', 'max:500'],
            'tasks.*.description' => ['nullable', 'string'],
            'tasks.*.completed'   => ['boolean'],
        ];
    }
}
