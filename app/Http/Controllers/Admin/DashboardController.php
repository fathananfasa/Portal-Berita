<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Category;
use App\Models\Comment;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'totalArticles' => Article::count(),
            'publishedArticles' => Article::published()->count(),
            'draftArticles' => Article::where('status', 'draft')->count(),
            'totalCategories' => Category::count(),
            'totalComments' => Comment::count(),
            'totalViews' => ArticleView::count(),
        ];

        $recentArticles = Article::with(['category', 'author'])
            ->latest('updated_at')
            ->latest('id')
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentArticles' => $recentArticles,
        ]);
    }
}
