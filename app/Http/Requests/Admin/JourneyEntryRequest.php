<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class JourneyEntryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        return [
            'year' => ['required', 'string', 'max:32'],
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'subtitle' => ['nullable', 'string', 'max:220'],
            'body' => ['required', 'string'],
            'milestone_metric' => ['nullable', 'string', 'max:120'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_upload' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'is_published' => ['nullable', 'boolean'],
        ];
    }
}
