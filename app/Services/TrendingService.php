<?php

namespace App\Services;

use App\Models\Article;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;

class TrendingService
{
    public function recordView(Article $article, string $visitorKey): bool
    {
        $recentViews = $article->articleViews()
            ->where('visitor_key', $visitorKey)
            ->where('viewed_at', '>=', now()->subDay())
            ->count();

        if ($recentViews >= 3) {
            return false;
        }

        $article->articleViews()->create([
            'visitor_key' => $visitorKey,
            'viewed_at' => now(),
        ]);

        return true;
    }

    /**
     * @return Collection<int, Article>
     */
    public function trending(int $limit = 15): Collection
    {
        $since = now()->subDays(7);

        return Article::published()
            ->with('category')
            ->withCount([
                'articleViews as recent_views_count' => fn (Builder $query) => $query->where('viewed_at', '>=', $since),
            ])
            ->whereHas(
                'articleViews',
                fn (Builder $query) => $query->where('viewed_at', '>=', $since),
            )
            ->orderByDesc('recent_views_count')
            ->latest('published_at')
            ->latest('id')
            ->limit($limit)
            ->get();
    }

    /**
     * @return Collection<int, Article>
     */
    public function recommendations(Article $current, int $limit = 15): Collection
    {
        $trending = $this->trending($limit);

        $latest = Article::published()
            ->with('category')
            ->latest('published_at')
            ->latest('id')
            ->limit($limit + 1)
            ->get();

        return $trending
            ->concat($latest)
            ->unique('id')
            ->reject(fn (Article $item): bool => $current->is($item))
            ->take($limit)
            ->values();
    }
}
