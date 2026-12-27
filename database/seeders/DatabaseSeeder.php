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

        // Explicit draft owned by Alice to verify privacy and ownership checks
        $draft = Post::factory()->create([
            'user_id' => $alice->id,
            'category_id' => $categories->firstWhere('slug', 'laravel')?->id ?? $categories->first()->id,
            'title' => 'Draft: API Versioning and Token Rotation Notes',
            'body' => "Working notes before publishing.\n\nConfirm token refresh behavior and ensure unpublished drafts never appear in public /api/v1/posts listings.",
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);

        Comment::factory()->create([
            'post_id' => $draft->id,
            'user_id' => $alice->id,
            'body' => 'Reminder: double-check 403 behavior when another user tries to edit this draft.',
        ]);

        $featuredPosts = [
            [
                'user_id' => $alice->id,
                'category_slug' => 'laravel',
                'title' => 'Securing Laravel 13 REST APIs with JWT Guards',
                'body' => "Configuring the api guard with jwt-auth lets stateless clients authenticate with Bearer tokens while keeping session-based Blade routes intact.\n\nAlways verify both missing-token (401) and wrong-owner (403) cases during grading.",
                'status' => Post::STATUS_PUBLISHED,
            ],
            [
                'user_id' => $bob->id,
                'category_slug' => 'architecture',
                'title' => 'Why Ownership Policies Belong Outside Controllers',
                'body' => "Putting user_id comparisons inside PostPolicy and CommentPolicy keeps controllers focused on request orchestration and response formatting.\n\nIt also guarantees consistent authorization rules across web forms and JSON endpoints.",
                'status' => Post::STATUS_PUBLISHED,
            ],
            [
                'user_id' => $alice->id,
                'category_slug' => 'devops',
                'title' => 'Local SQLite Workflows with Laragon and PHP 8.3',
                'body' => "SQLite keeps local development and PHPUnit RefreshDatabase runs fast without extra service setup.\n\nPair migrate:fresh --seed with deterministic test accounts so reviewers can log in immediately.",
                'status' => Post::STATUS_PUBLISHED,
            ],
        ];

        $posts = collect($featuredPosts)->map(function (array $item) use ($categories): Post {
            $category = $categories->firstWhere('slug', $item['category_slug']) ?? $categories->first();

            return Post::factory()->create([
                'user_id' => $item['user_id'],
                'category_id' => $category->id,
                'title' => $item['title'],
                'body' => $item['body'],
                'status' => $item['status'],
                'published_at' => $item['status'] === Post::STATUS_PUBLISHED ? now()->subDays(2) : null,
            ]);
        });

        $factoryPosts = Post::factory(9)->create([
            'user_id' => fn () => fake('en_US')->randomElement([$alice->id, $bob->id]),
            'category_id' => fn () => $categories->random()->id,
        ]);

        foreach ($posts->concat($factoryPosts) as $post) {
            $count = random_int(1, 3);
            for ($i = 0; $i < $count; $i++) {
                Comment::factory()->create([
                    'post_id' => $post->id,
                    'user_id' => fn () => fake('en_US')->randomElement([$alice->id, $bob->id]),
                ]);
            }
        }
    }
}
