<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_sees_published_articles_and_navigation(): void
    {
        $article = Article::factory()->published()->create(['title' => 'Berita Terbaru Satu']);
        Article::factory()->draft()->create(['title' => 'Draf Rahasia']);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Berita Terbaru Satu')
            ->assertDontSee('Draf Rahasia')
            ->assertSee('☰ menu')
            ->assertSee('masuk');
    }

    public function test_homepage_limits_latest_articles_to_twelve_and_sidebar_lists_all_categories(): void
    {
        $emptyCategory = Category::factory()->create(['name' => 'Arsip Kosong']);

        $oldest = Article::factory()->published()->create([
            'title' => 'Berita Paling Lama',
            'published_at' => now()->subDays(20),
        ]);

        for ($i = 1; $i <= 12; $i++) {
            Article::factory()->published()->create([
                'title' => "Berita Terkini {$i}",
                'published_at' => now()->subHours($i),
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Berita Terkini 1')
            ->assertSee('Berita Terkini 12')
            ->assertDontSee($oldest->title)
            ->assertSee($emptyCategory->name);
    }

    public function test_category_bar_shows_five_unique_categories_from_latest_published_articles(): void
    {
        $categories = Category::factory()->count(6)->sequence(
            ['name' => 'Kat Satu', 'slug' => 'kat-satu'],
            ['name' => 'Kat Dua', 'slug' => 'kat-dua'],
            ['name' => 'Kat Tiga', 'slug' => 'kat-tiga'],
            ['name' => 'Kat Empat', 'slug' => 'kat-empat'],
            ['name' => 'Kat Lima', 'slug' => 'kat-lima'],
            ['name' => 'Kat Enam', 'slug' => 'kat-enam'],
        )->create();

        Article::factory()->published()->for($categories[5])->create([
            'published_at' => now()->subDays(5),
        ]);

        for ($i = 0; $i < 5; $i++) {
            Article::factory()->published()->for($categories[$i])->create([
                'published_at' => now()->subMinutes(5 - $i),
            ]);
        }

        $draftOnlyCategory = Category::factory()->create(['name' => 'Kat Draf']);
        Article::factory()->draft()->for($draftOnlyCategory)->create();

        $response = $this->get(route('home'));
        $response->assertOk();

        $recentCategories = $response->viewData('recentCategories');
        $this->assertCount(5, $recentCategories);
        $this->assertFalse($recentCategories->contains('id', $categories[5]->id));
        $this->assertFalse($recentCategories->contains('id', $draftOnlyCategory->id));
    }

    public function test_authenticated_user_sees_account_menu_instead_of_login_link(): void
    {
        $user = User::factory()->create(['name' => 'Pembaca Aktif']);

        $this->actingAs($user)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Pembaca Aktif')
            ->assertSee('☰ menu');
    }
}
