<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SaveExperienceRequest;
use App\Http\Resources\PortfolioResource;
use App\Models\Experience;
use App\Support\PortfolioContentCache;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ExperienceController extends Controller
{
    public function index(Request $request, PortfolioContentCache $cache): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category' => ['sometimes', 'nullable', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'perPage' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return PortfolioResource::collection($cache->paginate(Experience::class, $request, $filters));
    }

    public function show(string $experience, PortfolioContentCache $cache): PortfolioResource
    {
        $record = $cache->findPublished(Experience::class, $experience);
        abort_if($record === null, 404);

        return new PortfolioResource($record);
    }

    public function adminIndex(): AnonymousResourceCollection
    {
        return PortfolioResource::collection(Experience::query()->orderBy('sort_order')->orderBy('id')->paginate(30));
    }

    public function adminShow(Experience $experience): PortfolioResource
    {
        return new PortfolioResource($experience);
    }

    public function store(SaveExperienceRequest $request): PortfolioResource
    {
        $experience = Experience::create(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($experience->refresh());
    }

    public function update(SaveExperienceRequest $request, Experience $experience): PortfolioResource
    {
        $experience->update(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($experience->refresh());
    }

    public function destroy(Experience $experience): Response
    {
        $experience->delete();

        return response()->noContent();
    }
}
