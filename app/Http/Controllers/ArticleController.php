<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Services\TrendingService;
use App\Services\VisitorKeyResolver;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function show(Request $request, Article $article, TrendingService $trendingService): View
    {
        $article = Article::published()
            ->with(['category', 'author'])
            ->whereKey($article->getKey())
            ->firstOrFail();

        $visitorKey = VisitorKeyResolver::for($request);
        $trendingService->recordView($article, $visitorKey);

        if ($request->user() === null) {
            Cookie::queue(
                VisitorKeyResolver::COOKIE_NAME,
                Str::after($visitorKey, 'guest:'),
                VisitorKeyResolver::COOKIE_LIFETIME_MINUTES
            );
        }

        $sidebarCategories = Category::query()
            ->withCount(['articles' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('name')
            ->get();

        return view('articles.show', [
            'article' => $article,
            'recommendations' => $trendingService->recommendations($article, 15),
            'trendingArticles' => $trendingService->trending(5),
            'sidebarCategories' => $sidebarCategories,
        ]);
    }
}
