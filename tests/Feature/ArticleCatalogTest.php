<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArticleCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_only_published_articles_are_in_published_scope(): void
    {
        $published = Article::factory()->published()->create();
        $draft = Article::factory()->draft()->create();

        $this->assertTrue($published->isPublished());
        $this->assertFalse($draft->isPublished());
        $this->assertTrue(Article::published()->whereKey($published->id)->exists());
        $this->assertFalse(Article::published()->whereKey($draft->id)->exists());
    }

    public function test_seeder_creates_categories_and_articles(): void
    {
        $this->seed();
        $this->assertGreaterThanOrEqual(8, Category::count());
        $this->assertGreaterThanOrEqual(12, Article::published()->count());
        $this->assertGreaterThanOrEqual(2, Article::where('status', 'draft')->count());
    }
}
