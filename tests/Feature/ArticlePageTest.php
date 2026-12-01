<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticlePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_published_article_page_is_public(): void
    {
        $category = Category::factory()->create(['name' => 'Nasional']);
        $article = Article::factory()->published()->for($category)->create([
            'title' => 'Judul Tayang',
            'slug' => 'judul-tayang',
            'body' => '<p>Isi berita <strong>penting</strong>.</p><script>alert(1)</script>',
        ]);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('Judul Tayang')
            ->assertSee('Nasional')
            ->assertSee('<p>Isi berita <strong>penting</strong>.</p>', false)
            ->assertDontSee('<script>', false)
            ->assertSee('Login / Daftar untuk berkomentar')
            ->assertSee('Rekomendasi berita');
    }

    public function test_draft_article_is_not_publicly_visible(): void
    {
        $article = Article::factory()->draft()->create();

        $this->get(route('articles.show', $article))->assertNotFound();
    }
}
