<?php

namespace App\Observers;

use App\Support\PortfolioContentCache;
use Illuminate\Contracts\Events\ShouldHandleEventsAfterCommit;
use Illuminate\Database\Eloquent\Model;

class PortfolioContentObserver implements ShouldHandleEventsAfterCommit
{
    public function __construct(private PortfolioContentCache $cache) {}

    public function saved(Model $model): void
    {
        $this->cache->forget($model::class);
    }

    public function deleted(Model $model): void
    {
        $this->cache->forget($model::class);
    }
}
