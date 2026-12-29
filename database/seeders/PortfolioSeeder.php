<?php

namespace Database\Seeders;

use App\Http\Resources\PortfolioResource;
use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\PortfolioProfile;
use App\Models\Project;
use App\Models\Talk;
use App\Support\PortfolioContentCache;
use Carbon\CarbonImmutable;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PortfolioSeeder extends Seeder
{
    public function run(): void
    {
        $sourceJson = file_get_contents(database_path('seeders/data/portfolio.json'));

        if ($sourceJson === false) {
            throw new \RuntimeException('Unable to read initial portfolio content.');
        }

        $data = json_decode($sourceJson, true, flags: JSON_THROW_ON_ERROR);

        DB::transaction(function () use ($data): void {
            PortfolioProfile::firstOrCreate(['id' => 1], PortfolioResource::modelAttributes($data['profile']));

            foreach (['experiences' => Experience::class, 'projects' => Project::class, 'posts' => BlogPost::class, 'talks' => Talk::class] as $key => $model) {
                foreach ($data[$key] as $index => $item) {
                    $attributes = PortfolioResource::modelAttributes($item);
                    $attributes['is_published'] = true;
                    $attributes['sort_order'] = $index;

                    if ($model === BlogPost::class) {
                        $attributes['published_at'] = CarbonImmutable::parse(str_replace('Des', 'Dec', $item['date']));
                    }

                    $model::firstOrCreate(['slug' => $item['id']], $attributes);
                }
            }
        });

        app(PortfolioContentCache::class)->forgetAll();
    }
}
