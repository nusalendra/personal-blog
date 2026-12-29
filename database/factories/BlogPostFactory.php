<?php

namespace Database\Factories;

use App\Models\BlogPost;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<BlogPost> */
class BlogPostFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $sourceJson = file_get_contents(database_path('seeders/data/portfolio.json'));

        if ($sourceJson === false) {
            throw new \RuntimeException('Unable to read initial portfolio content.');
        }

        $source = json_decode($sourceJson, true, flags: JSON_THROW_ON_ERROR);
        $data = $source['posts'][0];
        $attributes = [];

        foreach ($data as $key => $value) {
            $attributes[Str::snake($key === 'id' ? 'slug' : $key)] = $value;
        }

        $attributes['slug'] = fake()->unique()->slug(3);
        $attributes['is_published'] = true;
        $attributes['sort_order'] = 0;
        $attributes['published_at'] = now()->subDay();

        return $attributes;
    }
}
