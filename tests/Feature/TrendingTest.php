<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\User;
use App\Services\TrendingService;
use App\Services\VisitorKeyResolver;
use Illuminate\Auth\Events\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class TrendingTest extends TestCase
{
    use RefreshDatabase;

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_fourth_view_is_ignored(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $article = Article::factory()->published()->create();
        $service = app(TrendingService::class);

        $this->assertTrue($service->recordView($article, 'guest:abc'));
        $this->assertTrue($service->recordView($article, 'guest:abc'));
        $this->assertTrue($service->recordView($article, 'guest:abc'));
        $this->assertFalse($service->recordView($article, 'guest:abc'));
        $this->assertSame(3, $article->articleViews()->count());
    }

    public function test_view_quota_resets_after_twenty_four_hours(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $article = Article::factory()->published()->create();
        $service = app(TrendingService::class);

        $this->assertTrue($service->recordView($article, 'guest:abc'));
        $this->assertTrue($service->recordView($article, 'guest:abc'));
        $this->assertTrue($service->recordView($article, 'guest:abc'));
        $this->assertFalse($service->recordView($article, 'guest:abc'));

        Carbon::setTestNow('2026-12-02 12:00:01');

        $this->assertTrue($service->recordView($article, 'guest:abc'));
        $this->assertSame(4, $article->articleViews()->count());
    }

    public function test_guest_views_merge_into_user_on_login(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $article = Article::factory()->published()->create();
        $user = User::factory()->create();
        app(TrendingService::class)->recordView($article, 'guest:abc');
        request()->cookies->set('portal_visitor', 'abc');

        event(new Login('web', $user, false));

        $this->assertSame(1, $article->articleViews()->where('visitor_key', 'user:'.$user->id)->count());
        app(TrendingService::class)->recordView($article, 'user:'.$user->id);
        app(TrendingService::class)->recordView($article, 'user:'.$user->id);
        $this->assertFalse(app(TrendingService::class)->recordView($article, 'user:'.$user->id));
    }

    public function test_trending_uses_last_seven_days_and_feeds_both_carousels(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $fresh = Article::factory()->published()->create(['title' => 'Artikel Tren']);
        $old = Article::factory()->published()->create(['title' => 'Artikel Lama']);

        app(TrendingService::class)->recordView($fresh, 'guest:a');
        app(TrendingService::class)->recordView($fresh, 'guest:b');
        app(TrendingService::class)->recordView($fresh, 'guest:c');

        $old->articleViews()->create([
            'visitor_key' => 'guest:old',
            'viewed_at' => now()->subDays(8),
        ]);

        $trending = app(TrendingService::class)->trending();

        $this->assertTrue($trending->contains(fn (Article $item): bool => $item->is($fresh)));
        $this->assertFalse($trending->contains(fn (Article $item): bool => $item->is($old)));

        $this->get(route('home'))->assertOk()->assertSee('Artikel Tren');
        $this->get(route('articles.show', $old))
            ->assertOk()
            ->assertSee('Rekomendasi berita')
            ->assertSee('Artikel Tren');
    }

    public function test_visiting_article_page_records_view_and_sets_visitor_cookie_for_guest(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $article = Article::factory()->published()->create();

        $response = $this->get(route('articles.show', $article));

        $response->assertOk()->assertCookie('portal_visitor');
        $this->assertSame(1, $article->articleViews()->count());

        $this->withCookie('portal_visitor', 'repeat-guest')->get(route('articles.show', $article))->assertOk();
        $this->withCookie('portal_visitor', 'repeat-guest')->get(route('articles.show', $article))->assertOk();
        $this->withCookie('portal_visitor', 'repeat-guest')->get(route('articles.show', $article))->assertOk();
        $this->withCookie('portal_visitor', 'repeat-guest')->get(route('articles.show', $article))->assertOk();

        $this->assertSame(3, $article->articleViews()->where('visitor_key', 'guest:repeat-guest')->count());

        $guestRequest = Request::create('/artikel/'.$article->slug, 'GET', [], ['portal_visitor' => 'visitor-123']);
        $this->assertSame('guest:visitor-123', VisitorKeyResolver::for($guestRequest));

        $user = User::factory()->create();
        $authRequest = Request::create('/artikel/'.$article->slug, 'GET');
        $authRequest->setUserResolver(fn () => $user);
        $this->assertSame('user:'.$user->id, VisitorKeyResolver::for($authRequest));
    }

    public function test_recommendations_combine_trending_and_latest_without_current_and_limit_to_fifteen(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $service = app(TrendingService::class);

        $current = Article::factory()->published()->create([
            'title' => 'Artikel Sedang Dibaca',
            'published_at' => now()->subMinutes(5),
        ]);

        $topTrending = Article::factory()->published()->create([
            'title' => 'Artikel Paling Tren',
            'published_at' => now()->subDays(3),
        ]);
        $service->recordView($topTrending, 'guest:1');
        $service->recordView($topTrending, 'guest:2');
        $service->recordView($current, 'guest:1');
        $service->recordView($current, 'guest:2');
        $service->recordView($current, 'guest:3');

        $draft = Article::factory()->draft()->create(['title' => 'Draf Terlarang']);
        $service->recordView($draft, 'guest:1');
        $service->recordView($draft, 'guest:2');
        $service->recordView($draft, 'guest:3');

        for ($i = 1; $i <= 16; $i++) {
            Article::factory()->published()->create([
                'title' => "Berita Tambahan {$i}",
                'published_at' => now()->subMinutes(10 + $i),
            ]);
        }

        $recommendations = $service->recommendations($current);

        $this->assertCount(15, $recommendations);
        $this->assertFalse($recommendations->contains(fn (Article $item): bool => $item->is($current)));
        $this->assertFalse($recommendations->contains(fn (Article $item): bool => $item->is($draft)));
        $this->assertTrue($recommendations->first()->is($topTrending));
    }

    public function test_trending_carousel_limits_to_fifteen_and_renders_animated_track(): void
    {
        Carbon::setTestNow('2026-12-01 12:00:00');
        $service = app(TrendingService::class);

        $articles = Article::factory()->published()->count(16)->create();

        foreach ($articles as $index => $article) {
            $service->recordView($article, 'guest:v1');

            if ($index < 15) {
                $service->recordView($article, 'guest:v2');
            }
        }

        $trending = $service->trending();
        $this->assertCount(15, $trending);
        $this->assertFalse($trending->contains(fn (Article $item): bool => $item->is($articles[15])));

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('trending-carousel-track', false)
            ->assertSee($articles[0]->title);

        $this->get(route('articles.show', $articles[15]))
            ->assertOk()
            ->assertSee('Rekomendasi berita')
            ->assertSee('trending-carousel-track', false)
            ->assertSee($articles[0]->title);
    }
}
