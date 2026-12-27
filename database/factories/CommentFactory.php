<?php

namespace Database\Factories;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    public function definition(): array
    {
        $faker = fake('en_US');

        $comments = [
            'Clear breakdown—reusing the same policy across Blade and API controllers avoids duplicate ownership checks.',
            'Good call keeping draft posts out of the public feed until published_at is set.',
            'Testing the 401 and 403 responses alongside 201 creation makes the Postman collection much easier to verify.',
            'Eager loading author and category relations keeps the post index queries clean.',
        ];

        return [
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'body' => $faker->randomElement($comments),
        ];
    }
}
