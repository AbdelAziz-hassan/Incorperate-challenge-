<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\ArticleIndexRequest;
use App\Http\Resources\NewsResource;
use App\Http\Services\ArticleService;
use App\Models\News;
use App\Models\UserPreference;
use Illuminate\Database\Eloquent\Builder;

class ArticleController extends Controller
{
    public function index(ArticleIndexRequest $request)
    {
        $validated = $request->validated();

        $articles = ArticleService::queryArticles($validated);

        return NewsResource::collection($articles);
    }
}
