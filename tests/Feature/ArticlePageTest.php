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

    public function test_article_body_strips_disallowed_tags_and_all_attributes(): void
    {
        $article = Article::factory()->published()->create([
            'image_path' => null,
            'body' => '<p onclick="alert(1)" class="evil">Paragraf <strong>aman</strong> dan <em>miring</em>.</p>'
                .'<ul><li style="color:red">Poin <a href="javascript:alert(1)" onmouseover="evil()">tautan</a></li></ul>'
                .'<img src="x" onerror="alert(1)"><iframe src="https://evil.example"></iframe><script>alert(1)</script>',
        ]);

        $this->get(route('articles.show', $article))
            ->assertOk()
            ->assertSee('<p>Paragraf <strong>aman</strong> dan <em>miring</em>.</p>', false)
            ->assertSee('<ul><li>Poin <a>tautan</a></li></ul>', false)
            ->assertDontSee('onclick', false)
            ->assertDontSee('onmouseover', false)
            ->assertDontSee('onerror', false)
            ->assertDontSee('javascript:', false)
            ->assertDontSee('<img src="x"', false)
            ->assertDontSee('<iframe', false)
            ->assertDontSee('<script>alert(1)', false)
            ->assertDontSee('alert(1)', false);
    }
}
