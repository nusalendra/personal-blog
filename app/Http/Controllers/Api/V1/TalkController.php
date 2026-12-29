<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SaveTalkRequest;
use App\Http\Resources\PortfolioResource;
use App\Models\Talk;
use App\Support\PortfolioContentCache;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class TalkController extends Controller
{
    public function index(Request $request, PortfolioContentCache $cache): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category' => ['sometimes', 'nullable', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'perPage' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return PortfolioResource::collection($cache->paginate(Talk::class, $request, $filters));
    }

    public function show(string $talk, PortfolioContentCache $cache): PortfolioResource
    {
        $record = $cache->findPublished(Talk::class, $talk);
        abort_if($record === null, 404);

        return new PortfolioResource($record);
    }

    public function adminIndex(): AnonymousResourceCollection
    {
        return PortfolioResource::collection(Talk::query()->orderBy('sort_order')->orderBy('id')->paginate(30));
    }

    public function adminShow(Talk $talk): PortfolioResource
    {
        return new PortfolioResource($talk);
    }

    public function store(SaveTalkRequest $request): PortfolioResource
    {
        $talk = Talk::create(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($talk->refresh());
    }

    public function update(SaveTalkRequest $request, Talk $talk): PortfolioResource
    {
        $talk->update(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($talk->refresh());
    }

    public function destroy(Talk $talk): Response
    {
        $talk->delete();

        return response()->noContent();
    }
}
