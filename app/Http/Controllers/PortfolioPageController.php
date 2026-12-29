<?php

namespace App\Http\Controllers;

use App\Http\Resources\PortfolioResource;
use App\Models\BlogPost;
use App\Models\Experience;
use App\Models\Project;
use App\Models\Talk;
use App\Support\PortfolioContentCache;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\Response as HttpResponse;

class PortfolioPageController extends Controller
{
    public function __construct(private PortfolioContentCache $cache) {}

    public function home(): Response
    {
        return Inertia::render('welcome', [
            'experiences' => PortfolioResource::collection($this->cache->published(Experience::class))->resolve(),
            'posts' => PortfolioResource::collection($this->cache->published(BlogPost::class)->take(3))->resolve(),
        ]);
    }

    public function projects(): Response
    {
        return Inertia::render('portfolio/projects', [
            'projects' => PortfolioResource::collection($this->cache->published(Project::class))->resolve(),
        ]);
    }

    public function talks(): Response
    {
        return Inertia::render('portfolio/speaks', [
            'talks' => PortfolioResource::collection($this->cache->published(Talk::class))->resolve(),
        ]);
    }

    public function blog(): Response
    {
        return Inertia::render('portfolio/blog', [
            'posts' => PortfolioResource::collection($this->cache->published(BlogPost::class))->resolve(),
        ]);
    }

    public function resume(): HttpResponse
    {
        $profile = $this->cache->profile();
        abort_if($profile === null, 404);

        return Inertia::location($profile['resume_url']);
    }
}
