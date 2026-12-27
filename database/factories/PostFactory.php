<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class PostFactory extends Factory
{
    public function definition(): array
    {
        $title = fake()->sentence(6);
        $isPublished = fake()->boolean(75);

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title) . '-' . fake()->unique()->numberBetween(100, 9999),
            'body' => fake()->paragraphs(4, true),
            'status' => $isPublished ? Post::STATUS_PUBLISHED : Post::STATUS_DRAFT,
            'published_at' => $isPublished ? fake()->dateTimeBetween('-30 days', 'now') : null,
        ];
    }
}
