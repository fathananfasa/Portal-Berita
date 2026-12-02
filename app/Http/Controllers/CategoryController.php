<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\Category;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function show(Category $category): View
    {
        $articles = Article::published()
            ->with('category')
            ->where('category_id', $category->id)
            ->latest('published_at')
            ->latest('id')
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

        $sidebarCategories = Category::query()
            ->withCount(['articles' => fn ($query) => $query->where('status', 'published')])
            ->orderBy('name')
            ->get();

        return view('categories.show', [
            'category' => $category,
            'articles' => $articles,
            'recentCategories' => $recentCategories,
            'sidebarCategories' => $sidebarCategories,
        ]);
    }
}
