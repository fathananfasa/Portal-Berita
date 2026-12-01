<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CategoryFilterTest extends TestCase
{
    use RefreshDatabase;

    public function test_category_filter_shows_only_its_published_articles(): void
    {
        $category = Category::factory()->create(['name' => 'Olahraga']);
        Article::factory()->published()->for($category)->create(['title' => 'Laga Final']);
        Article::factory()->published()->create(['title' => 'Berita Lain']);

        $this->get(route('categories.show', $category))
            ->assertOk()
            ->assertSee('Laga Final')
            ->assertDontSee('Berita Lain');
    }

    public function test_category_filter_excludes_draft_articles_and_uses_slug_route(): void
    {
        $category = Category::factory()->create(['name' => 'Teknologi', 'slug' => 'teknologi']);
        Article::factory()->published()->for($category)->create(['title' => 'Rilis AI Baru']);
        Article::factory()->draft()->for($category)->create(['title' => 'Draf Teknologi']);

        $this->get('/kategori/teknologi')
            ->assertOk()
            ->assertSee('Teknologi')
            ->assertSee('Rilis AI Baru')
            ->assertDontSee('Draf Teknologi')
            ->assertSee('☰ menu')
            ->assertSee('masuk');
    }
}
