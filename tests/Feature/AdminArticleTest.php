<?php

namespace Tests\Feature;

use App\Models\Article;
use App\Models\Category;
use App\Models\Comment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminArticleTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_from_admin_dashboard(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_reader_cannot_open_admin_dashboard(): void
    {
        $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_admin_can_open_dashboard_and_article_forms_with_add_category_option(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create(['name' => 'Teknologi']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.articles.index'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('admin.articles.create'))
            ->assertOk()
            ->assertSee($category->name)
            ->assertSee('<option value="new"', false)
            ->assertSee('Tambah kategori');
    }

    public function test_admin_creates_draft_and_can_create_category_from_dropdown(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Baru',
            'category_id' => 'new',
            'new_category' => 'Budaya',
            'body' => 'Isi artikel.',
        ])->assertRedirect();

        $article = Article::where('title', 'Artikel Baru')->firstOrFail();
        $this->assertSame('draft', $article->status);
        $this->assertNull($article->published_at);
        $this->assertSame($admin->id, $article->user_id);
        $this->assertSame('Budaya', $article->category->name);
        $this->assertSame('budaya', $article->category->slug);
    }

    public function test_admin_can_upload_image_and_generate_unique_slugs(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Berita Sama',
            'category_id' => $category->id,
            'image' => UploadedFile::fake()->image('cover.jpg'),
            'body' => 'Isi pertama.',
        ])->assertRedirect();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Berita Sama',
            'category_id' => $category->id,
            'body' => 'Isi kedua.',
        ])->assertRedirect();

        $articles = Article::where('title', 'Berita Sama')->orderBy('id')->get();
        $this->assertCount(2, $articles);
        $this->assertSame('berita-sama', $articles[0]->slug);
        $this->assertNotSame($articles[0]->slug, $articles[1]->slug);
        $this->assertStringStartsWith('berita-sama-', $articles[1]->slug);

        $this->assertNotNull($articles[0]->image_path);
        Storage::disk('public')->assertExists($articles[0]->image_path);
    }

    public function test_store_validates_new_category_when_selected(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Tanpa Nama Kategori',
            'category_id' => 'new',
            'new_category' => '',
            'body' => 'Isi artikel.',
        ])->assertSessionHasErrors('new_category');

        $this->actingAs($admin)->post(route('admin.articles.store'), [
            'title' => 'Artikel Kategori Tidak Ada',
            'category_id' => 999999,
            'body' => 'Isi artikel.',
        ])->assertSessionHasErrors('category_id');
    }

    public function test_editing_published_article_returns_it_to_draft_and_publish_restores_it(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->published()->create(['title' => 'Lama']);

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => 'Revisi',
            'category_id' => $article->category_id,
            'body' => 'Isi revisi.',
        ])->assertRedirect();

        $fresh = $article->fresh();
        $this->assertSame('draft', $fresh->status);
        $this->assertNull($fresh->published_at);

        $this->actingAs($admin)->post(route('admin.articles.publish', $article))->assertRedirect();
        $this->assertTrue($article->fresh()->isPublished());
        $this->assertNotNull($article->fresh()->published_at);
    }

    public function test_admin_can_open_edit_form_and_replace_image_on_update(): void
    {
        Storage::fake('public');
        $admin = User::factory()->admin()->create();
        $oldImage = UploadedFile::fake()->image('old.jpg')->store('articles', 'public');
        $article = Article::factory()->draft()->create([
            'title' => 'Judul Awal',
            'image_path' => $oldImage,
        ]);

        $this->actingAs($admin)
            ->get(route('admin.articles.edit', $article))
            ->assertOk()
            ->assertSee('Judul Awal')
            ->assertSee('<option value="new"', false)
            ->assertSee('Tambah kategori');

        $this->actingAs($admin)->put(route('admin.articles.update', $article), [
            'title' => 'Judul Baru',
            'category_id' => $article->category_id,
            'image' => UploadedFile::fake()->image('new.jpg'),
            'body' => 'Isi terbaru.',
        ])->assertRedirect();

        $fresh = $article->fresh();
        $this->assertSame('Judul Baru', $fresh->title);
        $this->assertNotSame($oldImage, $fresh->image_path);
        Storage::disk('public')->assertMissing($oldImage);
        Storage::disk('public')->assertExists($fresh->image_path);
    }

    public function test_deleting_article_deletes_its_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $article = Article::factory()->published()->create();
        Comment::factory()->for($article)->create();

        $this->actingAs($admin)->delete(route('admin.articles.destroy', $article))->assertRedirect();
        $this->assertDatabaseMissing('articles', ['id' => $article->id]);
        $this->assertDatabaseMissing('comments', ['article_id' => $article->id]);
    }
}
