<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class Achievement extends Model
{
    protected $fillable = [
        'title',
        'event_name',
        'year',
        'placement',
        'category',
        'description',
        'evidence_note',
        'image_path',
        'is_verified',
        'is_published',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_verified' => 'boolean',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('is_verified', true)
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderByDesc('year');
    }
}
