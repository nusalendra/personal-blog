<?php

namespace App\Models;

use Database\Factories\BlogPostFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['slug', 'title', 'excerpt', 'category', 'date', 'read_time', 'is_example', 'cover', 'paragraphs', 'sections', 'photos', 'source_url', 'published_at', 'is_published', 'sort_order'])]
class BlogPost extends Model
{
    /** @use HasFactory<BlogPostFactory> */
    use HasFactory;

    protected $attributes = [
        'title' => '',
        'excerpt' => '',
        'category' => '',
        'date' => '',
        'read_time' => '',
        'is_example' => false,
        'paragraphs' => '[]',
        'sections' => '[]',
        'photos' => '[]',
        'is_published' => false,
        'sort_order' => 0,
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'is_example' => 'boolean',
            'cover' => 'array',
            'paragraphs' => 'array',
            'sections' => 'array',
            'photos' => 'array',
            'published_at' => 'datetime',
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
        $query->where('is_published', true)
            ->where(fn (Builder $query) => $query->whereNull('published_at')->orWhere('published_at', '<=', now()));
    }
}
