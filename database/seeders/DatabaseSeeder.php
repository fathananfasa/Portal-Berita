<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\Category;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

        if (! User::query()->where('role', 'admin')->exists()) {
            User::factory()->admin()->create([
                'name' => 'Admin',
                'email' => 'admin@portal.test',
            ]);
        }

        $categories = collect([
            'Berita',
            'Politik',
            'Ekonomi',
            'Olahraga',
            'Teknologi',
            'Kesehatan',
            'Pendidikan',
            'Budaya',
        ])->map(fn (string $name) => Category::query()->firstOrCreate(
            ['slug' => Str::slug($name)],
            ['name' => $name],
        ));

        $author = User::query()->where('role', 'admin')->firstOrFail();

        for ($count = 0; $count < 12; $count++) {
            Article::factory()->published()->create([
                'category_id' => $categories->random()->id,
                'user_id' => $author->id,
            ]);
        }

        for ($count = 0; $count < 2; $count++) {
            Article::factory()->draft()->create([
                'category_id' => $categories->random()->id,
                'user_id' => $author->id,
            ]);
        }
    }
}
