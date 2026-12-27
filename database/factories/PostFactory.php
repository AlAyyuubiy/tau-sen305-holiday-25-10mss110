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
        $faker = fake('en_US');

        $topics = [
            'Understanding JWT Guard Authentication in Laravel 13',
            'Designing Clean Eloquent Relationships for Multi-User Blogs',
            'Enforcing Resource Ownership with Laravel Policies',
            'Structuring RESTful API Resources with Consistent Status Codes',
            'Pagination, Search Scopes, and Query Filtering in SQLite',
            'Testing Auth Flows and Ownership Guards with PHPUnit',
            'Handling Validation Errors and Draft Privacy in APIs',
            'Organizing Blade Views and Form Requests for Maintainability',
        ];

        $title = $faker->randomElement($topics) . ' (' . $faker->unique()->numberBetween(101, 999) . ')';
        $isPublished = $faker->boolean(75);

        $paragraphs = [
            'In multi-user web applications, separating authentication from authorization keeps controllers predictable and easy to audit. Bearer tokens verify who sent the request, while policies confirm whether that user actually owns the target record.',
            'When building /api/v1 endpoints, consistent JSON resource wrappers prevent accidental field leaks and make HTTP status codes—such as 200, 201, 401, 403, 404, and 422—immediately clear to API consumers.',
            'Query scopes help keep filtering logic out of route closures. Combining category slug lookups with keyword searches makes public feeds fast while keeping unpublished drafts hidden from unauthorized readers.',
            'Automated feature tests with RefreshDatabase catch regressions early, especially around token refresh, logout invalidation, and cross-user comment deletion attempts.',
        ];

        return [
            'user_id' => User::factory(),
            'category_id' => Category::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'body' => implode("\n\n", $faker->randomElements($paragraphs, $faker->numberBetween(2, 4))),
            'status' => $isPublished ? Post::STATUS_PUBLISHED : Post::STATUS_DRAFT,
            'published_at' => $isPublished ? $faker->dateTimeBetween('-30 days', 'now') : null,
        ];
    }
}
