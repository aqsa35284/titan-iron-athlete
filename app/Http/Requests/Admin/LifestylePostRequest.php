<?php

namespace App\Http\Requests\Admin;

use App\Models\LifestylePost;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LifestylePostRequest extends FormRequest
{
    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    public function rules(): array
    {
        $postId = $this->route('lifestyle')?->id;

        return [
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('lifestyle_posts', 'slug')->ignore($postId)],
            'pillar' => ['required', Rule::in(array_keys(LifestylePost::PILLARS))],
            'excerpt' => ['required', 'string', 'max:600'],
            'body' => ['required', 'string'],
            'read_time_minutes' => ['required', 'integer', 'min:1', 'max:60'],
            'image_path' => ['nullable', 'string', 'max:255'],
            'image_upload' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
            'video_url' => ['nullable', 'url', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:10000'],
            'is_published' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
        ];
    }
}
