<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_comment_and_is_redirected_to_login(): void
    {
        $article = Article::factory()->published()->create();

        $this->post(route('comments.store', $article), ['body' => 'Komentar tamu'])
            ->assertRedirect(route('login'));

        $this->assertSame(route('articles.show', $article), session('url.intended'));
        $this->assertDatabaseMissing('comments', ['article_id' => $article->id]);
    }

    public function test_guest_cannot_reply_or_like_and_is_redirected_to_login_with_intended_article_url(): void
    {
        $article = Article::factory()->published()->create();
        $comment = Comment::factory()->for($article)->create();

        $this->post(route('comments.reply', $comment), ['body' => 'Balasan tamu'])
            ->assertRedirect(route('login'));

        $this->assertSame(route('articles.show', $article), session('url.intended'));
        $this->assertDatabaseMissing('comments', ['parent_id' => $comment->id]);

        $this->post(route('comments.like', $comment))
            ->assertRedirect(route('login'));

        $this->assertSame(route('articles.show', $article), session('url.intended'));
        $this->assertDatabaseCount('comment_likes', 0);
    }

    public function test_reader_can_comment_reply_and_toggle_like(): void
    {
        $reader = User::factory()->create();
        $article = Article::factory()->published()->create();
        $this->actingAs($reader)->post(route('comments.store', $article), ['body' => 'Komentar pertama'])
            ->assertRedirect(route('articles.show', $article));
        $comment = $article->comments()->firstOrFail();

        $this->actingAs($reader)->post(route('comments.reply', $comment), ['body' => 'Balasan'])
            ->assertRedirect(route('articles.show', $article));
        $this->assertSame(1, $comment->replies()->count());

        $this->actingAs($reader)->post(route('comments.like', $comment))
            ->assertRedirect(route('articles.show', $article));
        $this->assertSame(1, $comment->likes()->count());
        $this->actingAs($reader)->post(route('comments.like', $comment))
            ->assertRedirect(route('articles.show', $article));
        $this->assertSame(0, $comment->likes()->count());
    }

    public function test_hidden_comment_rejects_new_likes_and_replies(): void
    {
        $reader = User::factory()->create();
        $comment = Comment::factory()->hidden()->create();

        $this->actingAs($reader)->post(route('comments.like', $comment))->assertForbidden();
        $this->actingAs($reader)->post(route('comments.reply', $comment), ['body' => 'Balasan'])->assertForbidden();
    }

    public function test_draft_article_cannot_be_commented_on(): void
    {
        $reader = User::factory()->create();
        $draft = Article::factory()->draft()->create();

        $this->actingAs($reader)
            ->post(route('comments.store', $draft), ['body' => 'Komentar draf'])
            ->assertNotFound();

        $this->assertDatabaseMissing('comments', ['article_id' => $draft->id]);
    }

    public function test_draft_article_comments_cannot_be_replied_to_or_liked(): void
    {
        $reader = User::factory()->create();
        $draft = Article::factory()->draft()->create();
        $comment = Comment::factory()->for($draft)->create();

        $this->actingAs($reader)
            ->post(route('comments.reply', $comment), ['body' => 'Balasan draf'])
            ->assertNotFound();

        $this->actingAs($reader)
            ->post(route('comments.like', $comment))
            ->assertNotFound();

        $this->assertDatabaseMissing('comments', ['parent_id' => $comment->id]);
        $this->assertDatabaseCount('comment_likes', 0);
    }

    public function test_comment_body_is_validated(): void
    {
        $reader = User::factory()->create();
        $article = Article::factory()->published()->create();

        $this->actingAs($reader)
            ->post(route('comments.store', $article), ['body' => ''])
            ->assertSessionHasErrors('body');

        $this->actingAs($reader)
            ->post(route('comments.store', $article), ['body' => str_repeat('a', 2001)])
            ->assertSessionHasErrors('body');

        $this->assertDatabaseCount('comments', 0);
    }

    public function test_article_page_renders_nested_comments_hidden_placeholder_and_escapes_xss(): void
    {
        $reader = User::factory()->create(['name' => 'Pembaca Satu']);
        $article = Article::factory()->published()->create();
        $root = Comment::factory()->for($article)->for($reader)->create([
            'body' => 'Komentar induk <script>alert("xss")</script>',
        ]);
        $reply = Comment::factory()->for($article)->for($root, 'parent')->create([
            'body' => 'Balasan tingkat satu',
        ]);
        Comment::factory()->for($article)->for($reply, 'parent')->create([
            'body' => 'Balasan tingkat dua',
        ]);
        Comment::factory()->for($article)->hidden()->create([
            'body' => 'Isi rahasia yang disembunyikan',
        ]);

        $response = $this->actingAs($reader)->get(route('articles.show', $article));

        $response->assertOk()
            ->assertDontSee('Login / Daftar untuk berkomentar')
            ->assertSee('Pembaca Satu')
            ->assertSee('Komentar induk &lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false)
            ->assertSee('Balasan tingkat satu')
            ->assertSee('Balasan tingkat dua')
            ->assertSee('komentar disembunyikan')
            ->assertDontSee('Isi rahasia yang disembunyikan');
    }

    public function test_hidden_comment_hides_like_and_reply_actions_in_rendered_page(): void
    {
        $reader = User::factory()->create();
        $article = Article::factory()->published()->create();
        $hidden = Comment::factory()->for($article)->hidden()->create();

        $response = $this->actingAs($reader)->get(route('articles.show', $article));

        $response->assertOk()
            ->assertSee('komentar disembunyikan')
            ->assertDontSee(route('comments.like', $hidden), false)
            ->assertDontSee(route('comments.reply', $hidden), false);
    }
}
