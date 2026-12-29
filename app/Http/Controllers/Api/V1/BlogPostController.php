<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\SaveBlogPostRequest;
use App\Http\Resources\PortfolioResource;
use App\Models\BlogPost;
use App\Support\PortfolioContentCache;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BlogPostController extends Controller
{
    public function index(Request $request, PortfolioContentCache $cache): AnonymousResourceCollection
    {
        $filters = $request->validate([
            'search' => ['sometimes', 'nullable', 'string', 'max:255'],
            'category' => ['sometimes', 'nullable', 'string', 'max:255'],
            'page' => ['sometimes', 'integer', 'min:1'],
            'perPage' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        return PortfolioResource::collection($cache->paginate(BlogPost::class, $request, $filters));
    }

    public function show(string $post, PortfolioContentCache $cache): PortfolioResource
    {
        $record = $cache->findPublished(BlogPost::class, $post);
        abort_if($record === null, 404);

        return new PortfolioResource($record);
    }

    public function adminIndex(): AnonymousResourceCollection
    {
        return PortfolioResource::collection(BlogPost::query()->orderBy('sort_order')->orderBy('id')->paginate(30));
    }

    public function adminShow(BlogPost $post): PortfolioResource
    {
        return new PortfolioResource($post);
    }

    public function store(SaveBlogPostRequest $request): PortfolioResource
    {
        $post = BlogPost::create(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($post->refresh());
    }

    public function update(SaveBlogPostRequest $request, BlogPost $post): PortfolioResource
    {
        $post->update(PortfolioResource::modelAttributes($request->validated()));

        return new PortfolioResource($post->refresh());
    }

    public function destroy(BlogPost $post): Response
    {
        $post->delete();

        return response()->noContent();
    }
}
