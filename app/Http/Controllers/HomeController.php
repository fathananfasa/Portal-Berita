<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use App\Services\TrendingService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request, TrendingService $trendingService): View
    {
        $search = trim((string) $request->query('q'));
        $sidebarCategories = Category::query()
            ->withCount(['articles' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('name')
            ->get();

        $articlesQuery = Article::published()
            ->with('category')
            ->latest('published_at')
            ->latest('id');

        if ($search !== '') {
            $articlesQuery->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('body', 'like', "%{$search}%");
            });
        }

        $articles = $articlesQuery
            ->take($search !== '' ? 30 : 12)
            ->get();

        $recentCategories = Article::published()
            ->with('category')
            ->latest('published_at')
            ->latest('id')
            ->take(12)
            ->get()
            ->pluck('category')
            ->filter()
            ->unique('id')
            ->take(5)
            ->values();

        $trendingArticles = $trendingService->trending(15);

        return view('home', [
            'articles' => $articles,
            'search' => $search,
            'recentCategories' => $recentCategories,
            'sidebarCategories' => $sidebarCategories,
            'trendingArticles' => $trendingArticles,
        ]);
    }
}
