<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SavePortfolioProfileRequest;
use App\Http\Resources\PortfolioResource;
use App\Models\PortfolioProfile;
use App\Support\PortfolioContentCache;

class PortfolioProfileController extends Controller
{
    public function show(PortfolioContentCache $cache): PortfolioResource
    {
        $profile = $cache->profile();
        abort_if($profile === null, 404);

        return new PortfolioResource($profile);
    }

    public function adminShow(): PortfolioResource
    {
        return new PortfolioResource(PortfolioProfile::query()->firstOrFail());
    }

    public function update(SavePortfolioProfileRequest $request): PortfolioResource
    {
        $profile = PortfolioProfile::query()->firstOrFail();
        $profile->update(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($profile->refresh());
    }
}
