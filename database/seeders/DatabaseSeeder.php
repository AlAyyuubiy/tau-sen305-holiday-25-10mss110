<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $alice = User::factory()->create([
            'name' => 'Alice Author',
            'email' => 'alice@example.com',
            'password' => 'Password123!',
        ]);

        $bob = User::factory()->create([
            'name' => 'Bob Reader',
            'email' => 'bob@example.com',
            'password' => 'Password123!',
        ]);

        $categories = collect(['Laravel', 'PHP', 'Architecture', 'DevOps'])->map(function (string $name): Category {
            return Category::firstOrCreate(
                ['slug' => str($name)->slug()],
                ['name' => $name]
            );
        });

        // One explicit draft owned by Alice so you can test ownership & privacy
        Post::factory()->create([
            'user_id' => $alice->id,
            'category_id' => $categories->first()->id,
            'title' => 'Draft: API Versioning Notes',
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);

        $posts = Post::factory(12)->create([
            'user_id' => fn () => fake()->randomElement([$alice->id, $bob->id]),
            'category_id' => fn () => $categories->random()->id,
        ]);

        foreach ($posts as $post) {
            Comment::factory(rand(1, 3))->create([
                'post_id' => $post->id,
                'user_id' => fn () => fake()->randomElement([$alice->id, $bob->id]),
            ]);
        }
    }
}
