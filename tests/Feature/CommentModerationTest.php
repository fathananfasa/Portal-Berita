<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Comment;
use App\Models\CommentLike;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentModerationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_and_reader_cannot_moderate_comments(): void
    {
        $reader = User::factory()->create();
        $comment = Comment::factory()->create();

        $this->get(route('admin.comments.index'))->assertRedirect(route('login'));
        $this->patch(route('admin.comments.hide', $comment))->assertRedirect(route('login'));
        $this->delete(route('admin.comments.destroy', $comment))->assertRedirect(route('login'));

        $this->actingAs($reader)->get(route('admin.comments.index'))->assertForbidden();
        $this->actingAs($reader)->patch(route('admin.comments.hide', $comment))->assertForbidden();
        $this->actingAs($reader)->delete(route('admin.comments.destroy', $comment))->assertForbidden();
    }

    public function test_admin_can_view_comments_index(): void
    {
        $admin = User::factory()->admin()->create();
        $author = User::factory()->create(['name' => 'Pembaca Aktif']);
        $article = Article::factory()->published()->create(['title' => 'Berita Utama']);
        $activeComment = Comment::factory()->for($article)->for($author)->create([
            'body' => 'Komentar aktif untuk dimoderasi',
        ]);
        $hiddenComment = Comment::factory()->for($article)->hidden()->create([
            'body' => 'Komentar sudah disembunyikan',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.comments.index'));

        $response->assertOk()
            ->assertSee('Moderasi Komentar')
            ->assertSee(route('admin.comments.index'), false)
            ->assertSee('Berita Utama')
            ->assertSee('Pembaca Aktif')
            ->assertSee('Komentar aktif untuk dimoderasi')
            ->assertSee('Komentar sudah disembunyikan')
            ->assertSee(route('admin.comments.hide', $activeComment), false)
            ->assertSee(route('admin.comments.destroy', $activeComment), false)
            ->assertDontSee(route('admin.comments.hide', $hiddenComment), false);
    }

    public function test_hidden_comment_keeps_marker_and_replies(): void
    {
        $article = Article::factory()->published()->create();
        $comment = Comment::factory()->for($article)->create(['body' => 'Komentar asli']);
        Comment::factory()->for($article)->for($comment, 'parent')->create(['body' => 'Balasan tetap ada']);
        $admin = User::factory()->admin()->create();
        $reader = User::factory()->create();

        $this->actingAs($admin)->patch(route('admin.comments.hide', $comment))->assertRedirect();

        $this->assertTrue($comment->fresh()->isHidden());

        $this->get(route('articles.show', $article))
            ->assertSee('komentar disembunyikan')
            ->assertDontSee('Komentar asli')
            ->assertSee('Balasan tetap ada')
            ->assertDontSee(route('comments.like', $comment), false)
            ->assertDontSee(route('comments.reply', $comment), false);

        $this->actingAs($reader)->post(route('comments.like', $comment))->assertForbidden();
        $this->actingAs($reader)->post(route('comments.reply', $comment), ['body' => 'Balasan baru'])->assertForbidden();
    }

    public function test_deleting_comment_removes_its_subtree(): void
    {
        $admin = User::factory()->admin()->create();
        $liker = User::factory()->create();
        $comment = Comment::factory()->create();
        $child = Comment::factory()->for($comment, 'parent')->create();
        $grandChild = Comment::factory()->for($child, 'parent')->create();

        $parentLike = CommentLike::create([
            'comment_id' => $comment->id,
            'user_id' => $liker->id,
        ]);
        $childLike = CommentLike::create([
            'comment_id' => $child->id,
            'user_id' => $liker->id,
        ]);

        $this->actingAs($admin)->delete(route('admin.comments.destroy', $comment))->assertRedirect();

        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
        $this->assertDatabaseMissing('comments', ['id' => $child->id]);
        $this->assertDatabaseMissing('comments', ['id' => $grandChild->id]);
        $this->assertDatabaseMissing('comment_likes', ['id' => $parentLike->id]);
        $this->assertDatabaseMissing('comment_likes', ['id' => $childLike->id]);
    }

    public function test_admin_comments_index_handles_empty_state(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get(route('admin.comments.index'))
            ->assertOk()
            ->assertSee('Belum ada komentar.');
    }
}
