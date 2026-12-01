<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\ArticleView;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentSchemaTest extends TestCase
{
    use RefreshDatabase;

    public function test_comment_can_have_nested_replies_and_likes(): void
    {
        $article = Article::factory()->published()->create();
        $parent = Comment::factory()->for($article)->create();
        $child = Comment::factory()->for($article)->for($parent, 'parent')->create();
        $child->likes()->create(['user_id' => User::factory()->create()->id]);

        $this->assertTrue($parent->replies()->whereKey($child->id)->exists());
        $this->assertSame(1, $child->likes()->count());
        $this->assertSame(1, $article->rootComments()->count());
    }

    public function test_hidden_comment_state_is_persisted(): void
    {
        $this->assertTrue(Comment::factory()->hidden()->create()->isHidden());
    }

    public function test_visible_comment_is_the_default_state(): void
    {
        $this->assertFalse(Comment::factory()->create()->isHidden());
    }

    public function test_a_user_can_like_a_comment_only_once(): void
    {
        $comment = Comment::factory()->create();
        $user = User::factory()->create();

        $comment->likes()->create(['user_id' => $user->id]);

        $this->expectException(QueryException::class);

        $comment->likes()->create(['user_id' => $user->id]);
    }

    public function test_deleting_article_cascades_comments_likes_and_views(): void
    {
        $article = Article::factory()->published()->create();
        $comment = Comment::factory()->for($article)->create();
        $comment->likes()->create(['user_id' => User::factory()->create()->id]);
        $article->articleViews()->create([
            'visitor_key' => '203.0.113.1',
            'viewed_at' => now(),
        ]);

        $article->delete();

        $this->assertSame(0, Comment::count());
        $this->assertSame(0, $comment->likes()->count());
        $this->assertSame(0, ArticleView::count());
    }

    public function test_deleting_comment_cascades_replies_and_their_likes(): void
    {
        $parent = Comment::factory()->create();
        $child = Comment::factory()->for($parent->article)->for($parent, 'parent')->create();
        $child->likes()->create(['user_id' => User::factory()->create()->id]);

        $parent->delete();

        $this->assertSame(0, Comment::count());
        $this->assertSame(0, $child->likes()->count());
    }

    public function test_article_view_belongs_to_article_and_records_visitor_key(): void
    {
        $article = Article::factory()->published()->create();

        $view = $article->articleViews()->create([
            'visitor_key' => 'visitor-abc',
            'viewed_at' => now(),
        ]);

        $this->assertTrue($view->article->is($article));
        $this->assertSame('visitor-abc', $view->visitor_key);
        $this->assertSame(1, $article->articleViews()->count());
    }
}
