<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreArticleRequest;
use App\Http\Requests\Admin\UpdateArticleRequest;
use App\Models\Article;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status');
        $search = trim((string) $request->query('q'));

        $articles = Article::with(['category', 'author'])
            ->when(in_array($status, ['published', 'draft'], true), fn ($query) => $query->where('status', $status))
            ->when($search !== '', fn ($query) => $query->where('title', 'like', "%{$search}%"))
            ->latest('updated_at')
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Article::count(),
            'published' => Article::published()->count(),
            'draft' => Article::where('status', 'draft')->count(),
        ];

        return view('admin.articles.index', [
            'articles' => $articles,
            'counts' => $counts,
            'status' => $status,
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.articles.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(StoreArticleRequest $request): RedirectResponse
    {
        $categoryId = $this->resolveCategoryId(
            $request->validated('category_id'),
            $request->validated('new_category'),
        );

        $imagePath = $request->hasFile('image')
            ? $request->file('image')->store('articles', 'public')
            : null;

        Article::create([
            'title' => $request->validated('title'),
            'slug' => $this->generateUniqueSlug($request->validated('title')),
            'category_id' => $categoryId,
            'user_id' => $request->user()->id,
            'image_path' => $imagePath,
            'body' => $request->validated('body'),
            'status' => 'draft',
            'published_at' => null,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil disimpan sebagai draf.');
    }

    public function edit(Article $article): View
    {
        return view('admin.articles.edit', [
            'article' => $article,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(UpdateArticleRequest $request, Article $article): RedirectResponse
    {
        $categoryId = $this->resolveCategoryId(
            $request->validated('category_id'),
            $request->validated('new_category'),
        );

        $imagePath = $article->image_path;

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')->store('articles', 'public');

            if ($imagePath !== null) {
                Storage::disk('public')->delete($imagePath);
            }

            $imagePath = $newImagePath;
        }

        $article->update([
            'title' => $request->validated('title'),
            'category_id' => $categoryId,
            'image_path' => $imagePath,
            'body' => $request->validated('body'),
            'status' => 'draft',
            'published_at' => null,
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel diperbarui dan berstatus draf hingga dipublikasikan kembali.');
    }

    public function publish(Article $article): RedirectResponse
    {
        $article->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dipublikasikan.');
    }

    public function destroy(Article $article): RedirectResponse
    {
        if ($article->image_path !== null) {
            Storage::disk('public')->delete($article->image_path);
        }

        $article->delete();

        return redirect()
            ->route('admin.articles.index')
            ->with('status', 'Artikel berhasil dihapus.');
    }

    private function resolveCategoryId(string|int $categoryId, ?string $newCategory): int
    {
        if ((string) $categoryId !== 'new') {
            return (int) $categoryId;
        }

        $name = trim((string) $newCategory);
        $existing = Category::where('name', $name)->first();

        if ($existing !== null) {
            return $existing->id;
        }

        $baseSlug = Str::slug($name) ?: 'kategori';
        $slug = $baseSlug;
        $suffix = 2;

        while (Category::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return Category::create([
            'name' => $name,
            'slug' => $slug,
        ])->id;
    }

    private function generateUniqueSlug(string $title): string
    {
        $baseSlug = Str::slug($title) ?: 'artikel';
        $slug = $baseSlug;
        $suffix = 2;

        while (Article::where('slug', $slug)->exists()) {
            $slug = "{$baseSlug}-{$suffix}";
            $suffix++;
        }

        return $slug;
    }
}
