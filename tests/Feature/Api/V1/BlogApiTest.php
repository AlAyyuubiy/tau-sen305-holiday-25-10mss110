<?php

namespace Tests\Feature\Api\V1;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BlogApiTest extends TestCase
{
    use RefreshDatabase;

    private function authHeadersFor(User $user): array
    {
        $token = auth('api')->login($user);

        return ['Authorization' => "Bearer {$token}"];
    }

    public function test_public_endpoints_filter_published_posts_only(): void
    {
        $author = User::factory()->create();
        $laravel = Category::create(['name' => 'Laravel', 'slug' => 'laravel']);
        $php = Category::create(['name' => 'PHP', 'slug' => 'php']);

        Post::factory()->create([
            'user_id' => $author->id,
            'category_id' => $laravel->id,
            'title' => 'Published Laravel Guide',
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now(),
        ]);

        Post::factory()->create([
            'user_id' => $author->id,
            'category_id' => $php->id,
            'title' => 'Secret Draft Post',
            'status' => Post::STATUS_DRAFT,
            'published_at' => null,
        ]);

        $this->getJson('/api/v1/categories')
            ->assertOk()
            ->assertJsonCount(2, 'data');

        $this->getJson('/api/v1/posts?category=laravel&search=Laravel')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.title', 'Published Laravel Guide');
    }

    public function test_jwt_register_login_me_refresh_and_logout(): void
    {
        $registerRes = $this->postJson('/api/v1/auth/register', [
            'name' => 'Test Student',
            'email' => 'student@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $registerRes->assertCreated()
            ->assertJsonStructure(['access_token', 'token_type', 'expires_in', 'user']);

        $loginRes = $this->postJson('/api/v1/auth/login', [
            'email' => 'student@example.com',
            'password' => 'Password123!',
        ]);

        $loginRes->assertOk();
        $token = $loginRes->json('access_token');

        $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/v1/auth/me')
            ->assertOk()
            ->assertJsonPath('user.email', 'student@example.com');

        $refreshRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/auth/refresh');

        $refreshRes->assertOk()
            ->assertJsonStructure(['access_token']);

        $newToken = $refreshRes->json('access_token');

        $this->withHeader('Authorization', "Bearer {$newToken}")
            ->postJson('/api/v1/auth/logout')
            ->assertOk();
    }

    public function test_protected_routes_require_jwt_and_enforce_ownership(): void
    {
        $alice = User::factory()->create();
        $bob = User::factory()->create();
        $category = Category::create(['name' => 'Laravel', 'slug' => 'laravel']);

        // Unauthenticated -> 401
        $this->postJson('/api/v1/posts', [])->assertStatus(401);

        // Validation error -> 422
        $this->withHeaders($this->authHeadersFor($alice))
            ->postJson('/api/v1/posts', [])
            ->assertStatus(422);

        // Alice creates a post -> 201
        $createRes = $this->withHeaders($this->authHeadersFor($alice))
            ->postJson('/api/v1/posts', [
                'category_id' => $category->id,
                'title' => 'Alice First Post',
                'body' => 'Body text',
                'status' => Post::STATUS_PUBLISHED,
            ]);

        $createRes->assertCreated();
        $postId = $createRes->json('data.id');

        // Bob tries to update Alice's post -> 403
        $this->withHeaders($this->authHeadersFor($bob))
            ->putJson("/api/v1/posts/{$postId}", ['title' => 'Hijacked'])
            ->assertStatus(403);

        // Bob comments -> 201, Alice tries to delete Bob's comment -> 403
        $commentRes = $this->withHeaders($this->authHeadersFor($bob))
            ->postJson("/api/v1/posts/{$postId}/comments", ['body' => 'Nice post!']);

        $commentRes->assertCreated();
        $commentId = $commentRes->json('data.id');

        $this->withHeaders($this->authHeadersFor($alice))
            ->deleteJson("/api/v1/comments/{$commentId}")
            ->assertStatus(403);

        // Alice deletes her own post -> 200
        $this->withHeaders($this->authHeadersFor($alice))
            ->deleteJson("/api/v1/posts/{$postId}")
            ->assertOk();

        // Missing post -> 404
        $this->getJson("/api/v1/posts/{$postId}")->assertStatus(404);
    }
}
