<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Services\TrendingService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(TrendingService $trendingService): View
    {
        $articles = Article::published()
            ->with('category')
            ->latest('published_at')
            ->latest('id')
            ->take(12)
            ->get();

        $recentCategories = $articles
            ->pluck('category')
            ->filter()
            ->unique('id')
            ->take(5)
            ->values();

        $sidebarCategories = Category::query()
            ->orderBy('name')
            ->get();

        $trendingArticles = $trendingService->trending(15);

        return view('home', [
            'articles' => $articles,
            'recentCategories' => $recentCategories,
            'sidebarCategories' => $sidebarCategories,
            'trendingArticles' => $trendingArticles,
        ]);
    }
}
