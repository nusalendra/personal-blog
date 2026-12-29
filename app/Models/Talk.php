<?php

namespace App\Models;

use Database\Factories\TalkFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'event', 'format', 'date', 'date_time', 'location', 'paragraphs', 'photos', 'is_published', 'sort_order'])]
class Talk extends Model
{
    /** @use HasFactory<TalkFactory> */
    use HasFactory;

    protected $attributes = [
        'title' => '',
        'event' => '',
        'format' => '',
        'date' => '',
        'date_time' => '',
        'location' => '',
        'paragraphs' => '[]',
        'photos' => '[]',
        'is_published' => false,
        'sort_order' => 0,
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'paragraphs' => 'array',
            'photos' => 'array',
            'is_published' => 'boolean',
            'sort_order' => 'integer',
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    /** @param Builder<static> $query */
    public function scopePublished(Builder $query): void
    {
        $query->where('is_published', true);
    }
}
