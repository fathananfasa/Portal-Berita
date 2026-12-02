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
            'hiddenComments' => Comment::where('is_hidden', true)->count(),
            'totalViews' => ArticleView::count(),
        ];

        $recentArticles = Article::with(['category', 'author'])
            ->latest('updated_at')
            ->latest('id')
            ->take(5)
            ->get();

        $recentComments = Comment::with(['article', 'user'])
            ->latest('created_at')
            ->latest('id')
            ->take(4)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentArticles' => $recentArticles,
            'recentComments' => $recentComments,
        ]);
    }
}
