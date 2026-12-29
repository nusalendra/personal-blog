<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SaveProjectRequest;
use App\Http\Resources\PortfolioResource;
use App\Models\Project;
use App\Support\PortfolioContentCache;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class ProjectController extends Controller
{
    public function index(Request $request, PortfolioContentCache $cache): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category' => ['sometimes', 'nullable', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'perPage' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return PortfolioResource::collection($cache->paginate(Project::class, $request, $filters));
    }

    public function show(string $project, PortfolioContentCache $cache): PortfolioResource
    {
        $record = $cache->findPublished(Project::class, $project);
        abort_if($record === null, 404);

        return new PortfolioResource($record);
    }

    public function adminIndex(): AnonymousResourceCollection
    {
        return PortfolioResource::collection(Project::query()->orderBy('sort_order')->orderBy('id')->paginate(30));
    }

    public function adminShow(Project $project): PortfolioResource
    {
        return new PortfolioResource($project);
    }

    public function store(SaveProjectRequest $request): PortfolioResource
    {
        $project = Project::create(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($project->refresh());
    }

    public function update(SaveProjectRequest $request, Project $project): PortfolioResource
    {
        $project->update(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($project->refresh());
    }

    public function destroy(Project $project): Response
    {
        $project->delete();

        return response()->noContent();
    }
}
