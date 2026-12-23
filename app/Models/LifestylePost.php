<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LifestylePost extends Model
{
    public const PILLARS = [
        'training' => 'Training',
        'nutrition' => 'Nutrition',
        'recovery' => 'Recovery',
        'behind_the_scenes' => 'Behind the Scenes',
    ];

    protected $fillable = [
        'title',
        'slug',
        'pillar',
        'excerpt',
        'body',
        'read_time_minutes',
        'image_path',
        'video_url',
        'published_at',
        'is_published',
        'is_featured',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'read_time_minutes' => 'integer',
            'published_at' => 'datetime',
            'is_published' => 'boolean',
            'is_featured' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true)->orderBy('sort_order')->orderByDesc('published_at');
    }

    public function scopeFeatured(Builder $query): Builder
    {
        return $query->where('is_featured', true);
    }

    public function pillarLabel(): string
    {
        return self::PILLARS[$this->pillar] ?? ucfirst(str_replace('_', ' ', $this->pillar));
    }
}
