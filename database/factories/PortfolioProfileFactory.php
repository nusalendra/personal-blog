<?php

namespace Database\Factories;

use App\Models\PortfolioProfile;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/** @extends Factory<PortfolioProfile> */
class PortfolioProfileFactory extends Factory
{
    /** @return array<string, mixed> */
    public function definition(): array
    {
        $sourceJson = file_get_contents(database_path('seeders/data/portfolio.json'));

        if ($sourceJson === false) {
            throw new \RuntimeException('Unable to read initial portfolio content.');
        }

        $source = json_decode($sourceJson, true, flags: JSON_THROW_ON_ERROR);
        $data = $source['profile'];
        $attributes = [];

        foreach ($data as $key => $value) {
            $attributes[Str::snake($key === 'id' ? 'slug' : $key)] = $value;
        }

        return $attributes;
    }
}
