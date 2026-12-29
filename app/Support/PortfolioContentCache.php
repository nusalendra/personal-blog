<?php

namespace App\Support;

use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\PortfolioProfile;
use App\Models\Project;
use App\Models\Talk;
use Carbon\CarbonImmutable;
use Illuminate\Contracts\Cache\Repository;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class PortfolioContentCache
{
    /** @return array<string, mixed>|null */
    public function profile(): ?array
    {
        $data = $this->store()->remember($this->key(PortfolioProfile::class), $this->ttl(), fn (): array => PortfolioProfile::query()->first()?->attributesToArray() ?? []);

        return $data === [] ? null : $data;
    }

    /**
     * @param  class-string<Model>  $model
     * @return Collection<int, array<string, mixed>>
     */
    public function published(string $model): Collection
    {
        $rows = $this->store()->remember($this->key($model), $this->ttl(), fn (): array => $model::query()
            ->where('is_published', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->map(fn (Model $record): array => $record->attributesToArray())
            ->all());

        return collect($rows)->filter(fn (array $row): bool => $model !== BlogPost::class
            || empty($row['published_at'])
            || CarbonImmutable::parse($row['published_at'])->lte(now()))->values();
    }

    /**
     * @param  class-string<Model>  $model
     * @return array<string, mixed>|null
     */
    public function findPublished(string $model, string $slug): ?array
    {
        return $this->published($model)->firstWhere('slug', $slug);
    }

    /**
     * @param  class-string<Model>  $model
     * @param  array{search?: ?string, category?: ?string, perPage?: int, page?: int}  $filters
     * @return LengthAwarePaginator<int, array<string, mixed>>
     */
    public function paginate(string $model, Request $request, array $filters): LengthAwarePaginator
    {
        $rows = $this->published($model);

        if (! empty($filters['category'])) {
            $rows = $rows->filter(fn (array $row): bool => isset($row['category']) && strcasecmp($row['category'], $filters['category']) === 0);
        }

        if (! empty($filters['search'])) {
            $field = $model === Project::class ? 'name' : 'title';
            $rows = $rows->filter(fn (array $row): bool => mb_stripos($row[$field], $filters['search']) !== false);
        }

        $perPage = $filters['perPage'] ?? 15;
        $page = $filters['page'] ?? 1;

        return new LengthAwarePaginator($rows->forPage($page, $perPage)->values(), $rows->count(), $perPage, $page, [
            'path' => $request->url(),
            'query' => $request->query(),
        ]);
    }

    /** @param class-string<Model> $model */
    public function forget(string $model): void
    {
        $this->store()->forget($this->key($model));
    }

    public function forgetAll(): void
    {
        foreach ([PortfolioProfile::class, Experience::class, Project::class, BlogPost::class, Talk::class] as $model) {
            $this->forget($model);
        }
    }

    /** @param class-string<Model> $model */
    private function key(string $model): string
    {
        return 'portfolio:content:'.(new $model)->getTable().':v1';
    }

    private function store(): Repository
    {
        return Cache::store(config('portfolio.cache_store'));
    }

    private function ttl(): int
    {
        return max(1, config('portfolio.cache_ttl'));
    }
}
