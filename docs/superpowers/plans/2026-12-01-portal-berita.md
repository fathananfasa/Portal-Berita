# Portal Berita Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** Membangun portal berita dengan admin yang mengelola artikel, reader yang berdiskusi bertingkat, dan rekomendasi berita tren untuk pembaca.

**Architecture:** Laravel monolit Blade. Domain inti berupa `Article`, `Category`, `Comment`, `CommentLike`, dan `ArticleView`. Autentikasi memakai Breeze (Blade), Google OAuth memakai Socialite dengan verifikasi kata sandi sebelum menyatukan akun. Admin memakai area `/admin` terpisah dengan middleware `admin`; publik hanya melihat artikel berstatus `published`. Penghitungan tren berbasis baris `article_views` dengan kunci pengunjung anonim/akun dan batas 3 kunjungan per artikel per 24 jam.

**Tech Stack:** PHP 8.5.13, Laravel 13.44.1, Laravel Breeze 2.4.2 (Blade + Tailwind 4 + Vite), PHPUnit 12.5.45, SQLite (in-memory saat tes), laravel/socialite (disetujui), Faker 1.24.1, Pint 1.32.3.

**Spec:** `docs/superpowers/specs/2026-12-01-portal-berita-design.md`

## Global Constraints

- Jalankan semua Artisan command dengan `--no-interaction` bila tersedia.
- Gunakan `php artisan make:` untuk membuat kelas, migration, controller, dan test.
- Tes memakai **PHPUnit class-based**, bukan Pest: namespace `Tests\Feature` / `Tests\Unit`, metode `test_*`, trait `RefreshDatabase`, factory, dan `php artisan test --compact`.
- Setelah mengubah file PHP, jalankan `vendor/bin/pint --dirty --format agent`.
- Proyek awalnya **bukan git repository**; Task 1 melakukan `git init` dan commit baseline. Setiap task diakhiri commit.
- Teks UI yang harus persis: `☰ menu`, `masuk`, `Login / Daftar untuk berkomentar`, `Tambah kategori`, `komentar disembunyikan`, `Rekomendasi berita`.
- Aturan tren persis: 1 pembukaan artikel = 1 kunjungan; maksimal **3 kunjungan per pengunjung per artikel dalam 24 jam**; peringkat memakai **7 hari terakhir**; carousel menampilkan **10–15 berita** dan bergulir otomatis.
- Status artikel hanya `draft` atau `published`. Artikel yang diedit saat sudah `published` kembali menjadi `draft` sampai dipublish ulang.
- Baris kategori di bawah navbar menampilkan 5 kategori unik dari 5 artikel published terbaru (jumlah ini keputusan saya; PRD tidak menentukan angkanya).
- Satu artikel memiliki satu gambar utama; isi artikel berupa teks dengan pemformatan dasar (tanpa editor WYSIWYG) dan wajib disanitasi saat dirender.
- Field artikel yang diisi admin hanya: Judul, Kategori, Gambar, Isi artikel.
- Google OAuth hanya untuk reader; akun admin dibuat lewat `php artisan portal:create-admin`.
- Penggabungan akun Google dengan akun Breeze yang emailnya sama **hanya setelah verifikasi kata sandi Breeze**.
- `npm install` dan `npm run build` wajib sebelum memverifikasi tampilan di browser.
- Tidak ada direktori `.ai/rules` di proyek ini.

## Review Focus

- **Pengunjung belum login menekan kirim komentar/balas/suka:** harus diarahkan ke `login` dengan URL artikel tersimpan, bukan 403 atau error. Test: `tests/Feature/CommentTest.php` pada langkah guest action.
- **Artikel draf diakses langsung lewat slug:** publik harus mendapat 404, bukan halaman draf. Test: `tests/Feature/ArticlePageTest.php` (`draft_article_is_not_publicly_visible`).
- **Email Google sama dengan akun admin/Breeze tanpa verifikasi sandi:** tidak boleh langsung login atau menyatukan akun. Test: `tests/Feature/GoogleOAuthTest.php` (`google_login_does_not_merge_without_password_verification`).
- **Kunjungan keempat dalam 24 jam dan perpindahan identitas tamu→akun:** tidak boleh menambah hitungan tren. Test: `tests/Feature/TrendingTest.php` (`fourth_view_is_ignored`, `guest_views_merge_into_user_on_login`).
- **Komentar disembunyikan versus dihapus:** disembunyikan harus menyisakan penanda `komentar disembunyikan` dengan balasan terbaca; dihapus menghapus subtree dan tidak bisa menerima suka/balasan baru. Test: `tests/Feature/CommentModerationTest.php` dan `tests/Feature/CommentTest.php`.

---

### Task 1: Baseline git dan scaffolding Breeze

**Files:**
- Create: `tests/Feature/Auth/BreezeScaffoldingTest.php`
- Generate oleh Artisan: `app/Http/Controllers/Auth/`, `routes/auth.php`, `resources/views/auth/`, `resources/views/layouts/`, `resources/views/dashboard.blade.php`, `tests/Feature/Auth/`
- Modify: `composer.json`, `package.json`, `routes/web.php` (oleh `breeze:install`)

**Interfaces:**
- Consumes: proyek Laravel 13 kosong dengan `laravel/breeze` 2.4.2 terpasang sebagai dependency.
- Produces: named routes `login`, `register`, `logout`, `password.request`; `GET /dashboard` hanya untuk user terautentikasi.

- [ ] **Step 1: Inisialisasi git dan commit baseline**

Run:
```bash
git init
git add -A
git commit -m "chore: baseline Laravel 13 skeleton"
```
Expected: `git status --short` bersih.

- [ ] **Step 2: Tulis test yang gagal**

`tests/Feature/Auth/BreezeScaffoldingTest.php`:
```php
public function test_breeze_auth_routes_are_installed(): void
{
    $this->assertTrue(Route::has('login'));
    $this->assertTrue(Route::has('register'));
    $this->get('/register')->assertOk();
    $this->get('/dashboard')->assertRedirect(route('login'));
}
```

- [ ] **Step 3: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/Auth/BreezeScaffoldingTest.php`
Expected: FAIL karena `Route::has('login')` bernilai false.

- [ ] **Step 4: Pasang scaffolding Breeze dan build aset**

Run:
```bash
php artisan breeze:install blade --no-interaction
npm install
npm run build
```
Expected: direktori `resources/views/auth` dan `routes/auth.php` ada; `public/build/manifest.json` ada.

- [ ] **Step 5: Jalankan test hingga lulus**

Run: `php artisan test --compact tests/Feature/Auth/BreezeScaffoldingTest.php`
Expected: PASS.

- [ ] **Step 6: Jalankan seluruh test dan Pint**

Run:
```bash
php artisan test --compact
vendor/bin/pint --dirty --format agent
```
Expected: PASS semua test.

- [ ] **Step 7: Commit**

```bash
git add -A
git commit -m "feat: install Breeze blade authentication"
```

---

### Task 2: Peran admin dan provisioning akun

**Files:**
- Create: `database/migrations/2026_12_01_000001_add_role_to_users_table.php` (`google_id` ditambahkan Task 11)
- Create: `app/Http/Middleware/EnsureAdmin.php`
- Create: `app/Console/Commands/CreateAdmin.php`
- Modify: `app/Models/User.php`, `database/factories/UserFactory.php`, `database/seeders/DatabaseSeeder.php`, `bootstrap/app.php`
- Test: `tests/Feature/AdminProvisioningTest.php`

**Interfaces:**
- Consumes: `User` dari Breeze dengan `#[Fillable(['name','email','password'])]`.
- Produces: `User::isAdmin(): bool`; `UserFactory::admin(): Factory`; `EnsureAdmin` alias middleware bernama `admin`; perintah `php artisan portal:create-admin {email} {--name=}` yang meminta kata sandi secara interaktif dan menyimpan `role = 'admin'`.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/AdminProvisioningTest.php`:
```php
public function test_default_user_is_reader_and_admin_factory_is_admin(): void
{
    $this->assertFalse(User::factory()->create()->isAdmin());
    $this->assertTrue(User::factory()->admin()->create()->isAdmin());
}

public function test_create_admin_command_sets_hashed_password_and_admin_role(): void
{
    $this->artisan('portal:create-admin', ['email' => 'admin@portal.test', '--name' => 'Admin'])
        ->expectsQuestion('Password', 'rahasia123')
        ->assertSuccessful();

    $admin = User::where('email', 'admin@portal.test')->firstOrFail();
    $this->assertTrue($admin->isAdmin());
    $this->assertTrue(Hash::check('rahasia123', $admin->password));
}

public function test_admin_middleware_blocks_reader(): void
{
    Route::middleware('admin')->get('/__admin_probe', fn () => 'ok')->name('__admin_probe');

    $this->actingAs(User::factory()->create())->get('/__admin_probe')->assertForbidden();
    $this->actingAs(User::factory()->admin()->create())->get('/__admin_probe')->assertOk();
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/AdminProvisioningTest.php`
Expected: FAIL karena `isAdmin()`, factory state, command, dan alias `admin` belum ada.

- [ ] **Step 3: Implementasi peran dan middleware**

Buat migration dengan `$table->string('role')->default('reader')` dan index. Tambahkan ke `#[Fillable]` pada `User`: `'role'`. Tambahkan metode `isAdmin(): bool` yang membandingkan `$this->role === 'admin'`. Tambahkan state `admin()` di `UserFactory`. Buat `EnsureAdmin::handle(Request $request, Closure $next): Response` yang `abort(403, 'Forbidden')` bila `auth()->user()?->isAdmin()` bernilai false. Daftarkan alias di `bootstrap/app.php` melalui `$middleware->alias(['admin' => EnsureAdmin::class])`. Buat command `CreateAdmin` dengan signature `portal:create-admin {email} {--name=}`; gunakan `$this->secret('Password')`, validasi email unik, lalu `User::create([... 'role' => 'admin'])`. Perbarui `DatabaseSeeder` agar membuat 1 admin dari `User::factory()->admin()` hanya bila belum ada admin.

- [ ] **Step 4: Jalankan test hingga lulus**

Run: `php artisan test --compact tests/Feature/AdminProvisioningTest.php`
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add admin role and provisioning command"
```

---

### Task 3: Schema artikel dan kategori

**Files:**
- Create: `database/migrations/2026_12_01_000002_create_categories_table.php`
- Create: `database/migrations/2026_12_01_000003_create_articles_table.php`
- Create: `app/Models/Category.php`, `app/Models/Article.php`
- Create: `database/factories/CategoryFactory.php`, `database/factories/ArticleFactory.php`
- Modify: `app/Models/User.php`, `database/seeders/DatabaseSeeder.php`
- Test: `tests/Feature/ArticleCatalogTest.php`

**Interfaces:**
- Consumes: `User::factory()->admin()` dari Task 2.
- Produces: `Category::articles(): HasMany`; `Article::category(): BelongsTo`; `Article::author(): BelongsTo`; `Article::scopePublished(Builder $query): void`; `Article::isPublished(): bool`; `ArticleFactory::published()` dan `::draft()`.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/ArticleCatalogTest.php`:
```php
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
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/ArticleCatalogTest.php`
Expected: FAIL karena model dan tabel belum ada.

- [ ] **Step 3: Buat migration, model, factory, seeder**

`categories`: `id`, `name` unik, `slug` unik, timestamps.
`articles`: `id`, `title`, `slug` unik, `category_id` FK cascade, `user_id` FK cascade, `image_path`, `body` text, `status` default `draft`, `published_at` nullable, timestamps; index pada `(status, published_at)`.
Tambahkan `articles(): HasMany` pada `User` dan `#[Fillable]` sesuai kolom baru. `published()` scope menyaring `status = published`. State `published()` mengisi `published_at = now()`; state `draft()` mengisi `published_at = null`. `DatabaseSeeder` membuat 8 kategori, 12 artikel published, dan 2 draf.

- [ ] **Step 4: Ulangi migrasi dan jalankan test**

Run:
```bash
php artisan migrate:fresh --no-interaction
php artisan test --compact tests/Feature/ArticleCatalogTest.php
```
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add article and category domain"
```

---

### Task 4: Schema komentar, suka, dan kunjungan

**Files:**
- Create: `database/migrations/2026_12_01_000004_create_comments_table.php`
- Create: `database/migrations/2026_12_01_000005_create_comment_likes_table.php`
- Create: `database/migrations/2026_12_01_000006_create_article_views_table.php`
- Create: `app/Models/Comment.php`, `app/Models/CommentLike.php`, `app/Models/ArticleView.php`
- Create: `database/factories/CommentFactory.php`
- Modify: `app/Models/Article.php`, `app/Models/User.php`
- Test: `tests/Feature/CommentSchemaTest.php`

**Interfaces:**
- Consumes: `Article` dan `Category` dari Task 3.
- Produces: `Comment::article(): BelongsTo`, `user(): BelongsTo`, `parent(): BelongsTo`, `replies(): HasMany`, `likes(): HasMany`, `isHidden(): bool`; `Article::comments(): HasMany`, `Article::rootComments(): HasMany`, `Article::articleViews(): HasMany`; `ArticleView` dengan `article_id`, `visitor_key`, `viewed_at`; `CommentFactory::hidden()`.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/CommentSchemaTest.php`:
```php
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
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/CommentSchemaTest.php`
Expected: FAIL karena tabel dan model belum ada.

- [ ] **Step 3: Buat schema dan relasi**

`comments`: `id`, `article_id` FK cascade, `user_id` FK cascade, `parent_id` nullable self FK cascade, `body` text, `is_hidden` boolean default false, timestamps; index `(article_id, parent_id)`.
`comment_likes`: `id`, `comment_id` FK cascade, `user_id` FK cascade, timestamps, unique `(comment_id, user_id)`.
`article_views`: `id`, `article_id` FK cascade, `visitor_key` string, `viewed_at` timestamp, index `(article_id, visitor_key, viewed_at)`.
Tambahkan relasi `comments()`, `commentLikes()`, `articleViews()` pada `User` dan `comments()`, `articleViews()` pada `Article`. `rootComments()` menyaring `whereNull('parent_id')`.

- [ ] **Step 4: Ulangi migrasi dan jalankan test**

Run:
```bash
php artisan migrate:fresh --no-interaction
php artisan test --compact tests/Feature/CommentSchemaTest.php
```
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add comment, like, and article view schema"
```

---

### Task 5: Beranda publik dan navigasi kategori

**Files:**
- Create: `app/Http/Controllers/HomeController.php`, `app/Http/Controllers/CategoryController.php`
- Create: `resources/views/layouts/public.blade.php`, `resources/views/components/site-navbar.blade.php`, `resources/views/home.blade.php`, `resources/views/categories/show.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/HomepageTest.php`, `tests/Feature/CategoryFilterTest.php`

**Interfaces:**
- Consumes: `Article::published()` dari Task 3 dan `Category` dari Task 3.
- Produces: route `home` (`GET /`) dan `categories.show` (`GET /kategori/{category:slug}`). Komponen `site-navbar` menampilkan `☰ menu` dan tautan `masuk` ke `route('login')`, sidebar berisi semua kategori, dan baris 5 kategori unik dari 5 artikel published terbaru.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/HomepageTest.php`:
```php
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
```
`tests/Feature/CategoryFilterTest.php`:
```php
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
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/HomepageTest.php tests/Feature/CategoryFilterTest.php`
Expected: FAIL karena route dan view belum ada.

- [ ] **Step 3: Implementasi beranda dan navigasi**

`HomeController@index(): View` mengambil `Article::published()->latest('published_at')->take(12)->get()` dan 5 kategori unik dari artikel terbaru. `CategoryController@show(Category $category): View` mengambil `Article::published()->where('category_id', $category->id)->latest('published_at')->get()`. Layout `layouts/public.blade.php` memuat `@vite`, `site-navbar`, dan `@yield('content')`. Sidebar kategori memakai `Category::orderBy('name')->get()`. Baris kategori memakai daftar 5 kategori unik dari artikel published terbaru. Daftar artikel memakai judul, kategori, gambar, dan tanggal publish.

- [ ] **Step 4: Build aset dan jalankan test**

Run:
```bash
npm run build
php artisan test --compact tests/Feature/HomepageTest.php tests/Feature/CategoryFilterTest.php
```
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add public homepage and category navigation"
```

---

### Task 6: Halaman artikel publik

**Files:**
- Create: `app/Http/Controllers/ArticleController.php`
- Create: `resources/views/articles/show.blade.php`
- Create: `resources/views/components/comment-section.blade.php` (permukaan section; diisi Task 7)
- Create: `resources/views/components/recommendation-section.blade.php` (permukaan section; diisi Task 10)
- Modify: `routes/web.php`
- Test: `tests/Feature/ArticlePageTest.php`

**Interfaces:**
- Consumes: `Article::published()` dari Task 3.
- Produces: route `articles.show` (`GET /artikel/{article:slug}`). Public hanya bisa membaca artikel dengan status `published`; selain itu 404.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/ArticlePageTest.php`:
```php
public function test_published_article_page_is_public(): void
{
    $article = Article::factory()->published()->create(['title' => 'Judul Tayang']);

    $this->get(route('articles.show', $article))
        ->assertOk()
        ->assertSee('Judul Tayang')
        ->assertSee('Login / Daftar untuk berkomentar')
        ->assertSee('Rekomendasi berita');
}

public function test_draft_article_is_not_publicly_visible(): void
{
    $article = Article::factory()->draft()->create();

    $this->get(route('articles.show', $article))->assertNotFound();
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/ArticlePageTest.php`
Expected: FAIL karena route belum ada.

- [ ] **Step 3: Implementasi halaman artikel**

Definisikan `GET /artikel/{article:slug}` dengan `->scopeBindings()`; `ArticleController@show(Article $article): View` menerima model hasil scoping `Article::published()` sehingga draf menghasilkan 404. View menampilkan judul, nama kategori, gambar utama, dan isi artikel yang dirender dengan `{!! strip_tags($article->body, '<p><br><strong><em><ul><ol><li><a>') !!}`—tag lain dibuang dan atribut tidak dipertahankan—lalu `comment-section` dan `recommendation-section` di bagian akhir. `comment-section` saat ini hanya menampilkan CTA `Login / Daftar untuk berkomentar` untuk guest. `recommendation-section` saat ini hanya menampilkan judul `Rekomendasi berita`.

- [ ] **Step 4: Jalankan test hingga lulus**

Run: `php artisan test --compact tests/Feature/ArticlePageTest.php`
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add public article detail page"
```

---

### Task 7: Komentar, balasan bertingkat, dan suka

**Files:**
- Create: `app/Http/Controllers/CommentController.php`
- Create: `app/Http/Requests/StoreCommentRequest.php`
- Create: `resources/views/components/comment-item.blade.php`
- Modify: `resources/views/components/comment-section.blade.php`, `routes/web.php`
- Test: `tests/Feature/CommentTest.php`

**Interfaces:**
- Consumes: `Comment`, `Article::rootComments()`, route `articles.show` dari Task 6.
- Produces: route `comments.store` (`POST /artikel/{article:slug}/komentar`), `comments.reply` (`POST /komentar/{comment}/balas`), `comments.like` (`POST /komentar/{comment}/suka`). Request `StoreCommentRequest` memvalidasi `body` wajib, string, maksimal 2000 karakter. Guest dialihkan ke `login` dengan `intended()` ke URL artikel.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/CommentTest.php`:
```php
public function test_guest_cannot_comment_and_is_redirected_to_login(): void
{
    $article = Article::factory()->published()->create();

    $this->post(route('comments.store', $article), ['body' => 'Komentar tamu'])
        ->assertRedirect(route('login'));

    $this->assertSame(route('articles.show', $article), session('url.intended'));
    $this->assertDatabaseMissing('comments', ['article_id' => $article->id]);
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
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/CommentTest.php`
Expected: FAIL karena route dan controller belum ada.

- [ ] **Step 3: Implementasi aksi komentar**

Route `comments.*` memakai middleware `auth` dan `->scopeBindings()` pada rute yang menerima `Article` agar draf tidak bisa dikomentari. `CommentController@store(Article $article, StoreCommentRequest $request): RedirectResponse` membuat komentar root dengan `user_id = auth()->id()`. `reply(Comment $comment, StoreCommentRequest $request): RedirectResponse` menolak bila `$comment->isHidden()` dengan `abort(403)`, lalu membuat komentar dengan `parent_id = $comment->id` dan `article_id` sama dengan induk. `like(Comment $comment): RedirectResponse` menolak bila hidden, lalu `firstOrCreate`/`delete` pada `comment_likes` berdasarkan `(comment_id, user_id)`. Semua aksi mengalihkan kembali ke `articles.show`. Render `comment-item` secara rekursif untuk `replies()` dan sembunyikan aksi pada komentar berstatus hidden.

- [ ] **Step 4: Jalankan test hingga lulus**

Run: `php artisan test --compact tests/Feature/CommentTest.php`
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add nested comments and like toggle"
```

---

### Task 8: Dashboard admin dan kelola artikel

**Files:**
- Create: `app/Http/Controllers/Admin/DashboardController.php`, `app/Http/Controllers/Admin/ArticleController.php`
- Create: `app/Http/Requests/Admin/StoreArticleRequest.php`, `app/Http/Requests/Admin/UpdateArticleRequest.php`
- Create: `resources/views/layouts/admin.blade.php`, `resources/views/admin/dashboard.blade.php`, `resources/views/admin/articles/index.blade.php`, `create.blade.php`, `edit.blade.php`
- Modify: `routes/web.php`
- Test: `tests/Feature/AdminArticleTest.php`

**Interfaces:**
- Consumes: middleware `admin` dari Task 2, `EnsureAdmin`.
- Produces: route `admin.dashboard`, `admin.articles.index`, `admin.articles.create`, `admin.articles.store`, `admin.articles.edit`, `admin.articles.update`, `admin.articles.destroy`, `admin.articles.publish`. Form menerima `category_id`; nilai `new` disertai `new_category` membuat kategori baru sebelum artikel disimpan.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/AdminArticleTest.php`:
```php
public function test_reader_cannot_open_admin_dashboard(): void
{
    $this->actingAs(User::factory()->create())->get(route('admin.dashboard'))->assertForbidden();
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
    $this->assertSame('Budaya', $article->category->name);
}

public function test_editing_published_article_returns_it_to_draft_and_publish_restores_it(): void
{
    $admin = User::factory()->admin()->create();
    $article = Article::factory()->published()->create(['title' => 'Lama']);

    $this->actingAs($admin)->put(route('admin.articles.update', $article), [
        'title' => 'Revisi', 'category_id' => $article->category_id, 'body' => 'Isi revisi.',
    ])->assertRedirect();

    $this->assertSame('draft', $article->fresh()->status);
    $this->actingAs($admin)->post(route('admin.articles.publish', $article))->assertRedirect();
    $this->assertTrue($article->fresh()->isPublished());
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
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/AdminArticleTest.php`
Expected: FAIL karena route admin belum ada.

- [ ] **Step 3: Implementasi dashboard dan CRUD**

Kelompokkan route di dalam `Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')`. `StoreArticleRequest` memvalidasi `title|required|max:255`, `category_id|required`, `new_category|required_if:category_id,new`, `image|nullable|image|max:2048`, `body|required|string`. Controller membuat slug unik dengan `Str::slug` + suffix, menyimpan gambar ke `articles` bila ada, membuat kategori bila `category_id === 'new'`, lalu membuat artikel dengan `status = draft` dan `user_id = auth()->id()`. `update()` selalu men-set `status = draft` dan `published_at = null` bila artikel sebelumnya published. `publish()` men-set `status = published` dan `published_at = now()`. `destroy()` membiarkan cascade database menghapus komentar, suka, dan kunjungan. Jalankan `php artisan storage:link` dan gunakan `Storage::url()` di view.

- [ ] **Step 4: Jalankan test hingga lulus**

Run:
```bash
php artisan storage:link
npm run build
php artisan test --compact tests/Feature/AdminArticleTest.php
```
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add admin dashboard and article management"
```

---

### Task 9: Moderasi komentar oleh admin

**Files:**
- Create: `app/Http/Controllers/Admin/CommentController.php`
- Create: `resources/views/admin/comments/index.blade.php`
- Modify: `routes/web.php`, `resources/views/components/comment-item.blade.php`
- Test: `tests/Feature/CommentModerationTest.php`

**Interfaces:**
- Consumes: `Comment::isHidden()` dari Task 4.
- Produces: route `admin.comments.index`, `admin.comments.hide` (`PATCH /admin/komentar/{comment}/hide`), `admin.comments.destroy` (`DELETE /admin/komentar/{comment}`).

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/CommentModerationTest.php`:
```php
public function test_hidden_comment_keeps_marker_and_replies(): void
{
    $article = Article::factory()->published()->create();
    $comment = Comment::factory()->for($article)->create(['body' => 'Komentar asli']);
    Comment::factory()->for($article)->for($comment, 'parent')->create(['body' => 'Balasan tetap ada']);
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)->patch(route('admin.comments.hide', $comment))->assertRedirect();

    $this->get(route('articles.show', $article))
        ->assertSee('komentar disembunyikan')
        ->assertDontSee('Komentar asli')
        ->assertSee('Balasan tetap ada');
}

public function test_deleting_comment_removes_its_subtree(): void
{
    $admin = User::factory()->admin()->create();
    $comment = Comment::factory()->create();
    $child = Comment::factory()->for($comment, 'parent')->create();

    $this->actingAs($admin)->delete(route('admin.comments.destroy', $comment))->assertRedirect();
    $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    $this->assertDatabaseMissing('comments', ['id' => $child->id]);
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/CommentModerationTest.php`
Expected: FAIL karena route belum ada.

- [ ] **Step 3: Implementasi moderasi**

Tambahkan route ke grup admin. `hide()` men-set `is_hidden = true` tanpa menghapus data. `destroy()` memanggil `$comment->delete()`; foreign key `parent_id` dengan `cascadeOnDelete` menghapus balasan dan `comment_likes`. Pada `comment-item.blade.php`, bila `isHidden()` tampilkan teks persis `komentar disembunyikan` sebagai pengganti body, tetap render `replies()`, dan sembunyikan tombol suka/balas.

- [ ] **Step 4: Jalankan test hingga lulus**

Run: `php artisan test --compact tests/Feature/CommentModerationTest.php`
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add comment moderation for admin"
```

---

### Task 10: Pelacakan kunjungan dan rekomendasi tren

**Files:**
- Create: `app/Services/VisitorKeyResolver.php`, `app/Services/TrendingService.php`
- Create: `app/Listeners/MergeGuestViews.php`
- Create: `resources/views/components/trending-carousel.blade.php`
- Modify: `app/Models/Article.php`, `app/Http/Controllers/ArticleController.php`, `app/Providers/AppServiceProvider.php`, `resources/views/home.blade.php`, `resources/views/components/recommendation-section.blade.php`, `routes/web.php`
- Test: `tests/Feature/TrendingTest.php`

**Interfaces:**
- Consumes: `ArticleView` dari Task 4, route `home` dan `articles.show`.
- Produces: `VisitorKeyResolver::for(Request $request): string` mengembalikan `user:{id}` bila login, atau `guest:{uuid}` dari cookie `portal_visitor` (buat UUID bila belum ada, cookie 1 tahun). `TrendingService::recordView(Article $article, string $visitorKey): bool` mengembalikan `false` bila kuota 3/24 jam terlampaui. `TrendingService::trending(int $limit = 15): Collection`. `TrendingService::recommendations(Article $current, int $limit = 15): Collection` menggabungkan tren dan artikel published terbaru, unik, tanpa `$current`.

- [ ] **Step 1: Tulis test yang gagal**

`tests/Feature/TrendingTest.php`:
```php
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

public function test_guest_views_merge_into_user_on_login(): void
{
    Carbon::setTestNow('2026-12-01 12:00:00');
    $article = Article::factory()->published()->create();
    $user = User::factory()->create();
    app(TrendingService::class)->recordView($article, 'guest:abc');
    request()->cookies->set('portal_visitor', 'abc');

    event(new Illuminate\Auth\Events\Login('web', $user, false));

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

    $this->assertTrue(app(TrendingService::class)->trending()->contains($fresh));

    $this->get(route('home'))->assertSee('Artikel Tren');
    $this->get(route('articles.show', $old))->assertSee('Artikel Tren');
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/TrendingTest.php`
Expected: FAIL karena service dan listener belum ada.

- [ ] **Step 3: Implementasi pelacakan dan carousel**

`recordView()` menghitung baris `article_views` untuk `(article_id, visitor_key)` dengan `viewed_at >= now()->subDay()`; bila sudah 3, kembalikan `false`, lainnya buat baris baru. `trending()` mengelompokkan kunjungan `viewed_at >= now()->subDays(7)`, hitung per artikel, urutkan descending, kembalikan `Article` model. `recommendations()` menggabungkan `trending(15)` dan `Article::published()->latest('published_at')->limit(15)->get()`, `unique('id')`, `reject($current->is($item))`, lalu `take(15)`. `MergeGuestViews::handle(Login $event, Request $request): void` mengambil cookie `portal_visitor` dari `$request` dan meng-update `article_views.visitor_key` dari `guest:{cookie}` menjadi `user:{$event->user->id}` untuk `viewed_at >= now()->subDay()`; daftarkan di `AppServiceProvider::boot()` dengan `Event::listen(Login::class, MergeGuestViews::class)`. Event `Login` di Laravel 13 hanya menerima 3 argumen: `guard`, `user`, `remember`. `VisitorKeyResolver` membaca cookie `portal_visitor`; `ArticleController@show` memanggil resolver, `recordView`, lalu `Cookie::queue()`. Carousel memakai CSS `@keyframes` pada track berisi `trending()` atau `recommendations()`, dengan elemen duplikat agar bergulir mulus.

- [ ] **Step 4: Build aset dan jalankan test**

Run:
```bash
npm run build
php artisan test --compact tests/Feature/TrendingTest.php
```
Expected: PASS.

- [ ] **Step 5: Pint dan commit**

```bash
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add trending views and recommendation carousels"
```

---

### Task 11: Login Google untuk reader

**Files:**
- Create: `database/migrations/2026_12_01_000007_add_google_id_to_users_table.php`
- Create: `app/Actions/ResolveGoogleIdentity.php`
- Create: `app/Http/Controllers/Auth/GoogleController.php`
- Create: `app/Http/Controllers/Admin/LoginController.php`
- Create: `resources/views/auth/google-verify.blade.php`, `resources/views/admin/login.blade.php`
- Modify: `config/services.php`, `.env.example`, `resources/views/auth/login.blade.php`, `resources/views/auth/register.blade.php`, `routes/web.php`, `app/Models/User.php`
- Test: `tests/Feature/GoogleOAuthTest.php`

**Interfaces:**
- Consumes: `User::isAdmin()` dari Task 2, Socialite Google driver.
- Produces: route `google.redirect`, `google.callback`, `google.verify`, `google.verify.store`, `admin.login`, `admin.login.store`. `ResolveGoogleIdentity::resolve(string $providerId, string $email, string $name): array{status: 'new'|'verify'|'linked', userId: ?int, googleId: string, email: string, name: string}` — status `verify` terjadi bila email sudah dipakai akun dengan `google_id` null; tidak ada penggabungan otomatis.

- [ ] **Step 1: Pasang Socialite dan tulis test yang gagal**

Run: `composer require laravel/socialite`

`tests/Feature/GoogleOAuthTest.php` (impor `Laravel\Socialite\Socialite`, `Laravel\Socialite\Two\User` sebagai `SocialiteUser`, dan `Illuminate\Support\Facades\Hash`):
```php
public function test_new_google_user_becomes_reader(): void
{
    Socialite::fake('google', SocialiteUser::fake([
        'id' => 'g-1', 'email' => 'baru@gmail.com', 'name' => 'Baru',
    ]));

    $this->get(route('google.callback'))->assertRedirect(route('home'));

    $user = User::where('email', 'baru@gmail.com')->firstOrFail();
    $this->assertFalse($user->isAdmin());
    $this->assertSame('g-1', $user->google_id);
    $this->assertAuthenticatedAs($user);
}

public function test_google_login_does_not_merge_without_password_verification(): void
{
    $existing = User::factory()->create(['email' => 'sama@gmail.com', 'password' => Hash::make('rahasia123')]);
    Socialite::fake('google', SocialiteUser::fake([
        'id' => 'g-2', 'email' => 'sama@gmail.com', 'name' => 'Sama',
    ]));

    $this->get(route('google.callback'))->assertRedirect(route('google.verify'));
    $this->assertGuest();
    $this->assertNull($existing->fresh()->google_id);
}

public function test_correct_password_links_google_account(): void
{
    $existing = User::factory()->create(['email' => 'sama@gmail.com', 'password' => Hash::make('rahasia123')]);
    session(['google_pending' => ['google_id' => 'g-2', 'email' => 'sama@gmail.com', 'name' => 'Sama']]);

    $this->post(route('google.verify.store'), ['password' => 'rahasia123'])->assertRedirect(route('home'));
    $this->assertSame('g-2', $existing->fresh()->google_id);
    $this->assertAuthenticatedAs($existing);
}

public function test_admin_cannot_login_with_google(): void
{
    User::factory()->admin()->create(['email' => 'admin@gmail.com']);
    Socialite::fake('google', SocialiteUser::fake([
        'id' => 'g-3', 'email' => 'admin@gmail.com', 'name' => 'Admin',
    ]));

    $this->from(route('login'))->get(route('google.callback'))->assertRedirect(route('login'));
    $this->assertGuest();
}

public function test_admin_has_separate_login_without_google_button(): void
{
    $this->get(route('admin.login'))->assertOk()->assertDontSee('Lanjut dengan Google');
}
```

- [ ] **Step 2: Jalankan test untuk memastikan gagal**

Run: `php artisan test --compact tests/Feature/GoogleOAuthTest.php`
Expected: FAIL karena route dan action belum ada.

- [ ] **Step 3: Implementasi OAuth dan admin login**

Tambahkan kolom `google_id` nullable unik. `ResolveGoogleIdentity` mencari user berdasarkan `google_id` lalu `email`; bila tidak ada → `new`; bila ada dengan `google_id` sama → `linked`; bila ada dengan `google_id` null → `verify`. `GoogleController@redirect()` mengarahkan ke Google; `callback()` memanggil resolver: `new` membuat user dengan role reader, `email_verified_at = now()`, password random, lalu login; `linked` langsung login; `verify` menyimpan data ke session `google_pending` dan mengarahkan ke `google.verify`. `verify()` menampilkan form sandi; `verify.store()` memvalidasi `Hash::check` terhadap password user, lalu mengisi `google_id` dan login, jika gagal kembali dengan error. Blok login admin akun Google: bila email yang bersangkutan `isAdmin()`, kembalikan redirect dengan error. Tombol `Lanjut dengan Google` hanya ditambahkan di `auth/login.blade.php` dan `auth/register.blade.php`; `admin/login.blade.php` memakai form tersendiri tanpa tombol itu.

- [ ] **Step 4: Jalankan test, Pint, dan commit**

Run:
```bash
php artisan migrate:fresh --no-interaction
php artisan test --compact tests/Feature/GoogleOAuthTest.php
vendor/bin/pint --dirty --format agent
git add -A
git commit -m "feat: add reader Google OAuth with verified account linking"
```
Expected: PASS semua test.

---

### Task 12: Verifikasi akhir

**Files:** Tidak ada file baru; verifikasi seluruh hasil.

**Interfaces:**
- Consumes: semua task sebelumnya.
- Produces: status akhir siap dikirim.

- [ ] **Step 1: Jalankan seluruh test**

Run: `php artisan test --compact`
Expected: PASS, tanpa test dilewati.

- [ ] **Step 2: Cek format dan build**

Run:
```bash
vendor/bin/pint --dirty --format agent
npm run build
php artisan route:list --except-vendor
```
Expected: Pint tidak mengubah file lagi, build sukses, semua route Task 1–11 terdaftar.

- [ ] **Step 3: Commit terakhir bila ada perubahan**

```bash
git add -A
git commit -m "chore: final verification"
```
Expected: bila tidak ada perubahan, perintah melaporkan `nothing to commit`; itu tidak dianggap gagal.
