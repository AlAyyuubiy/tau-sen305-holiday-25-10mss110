<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PostController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $posts = Post::query()
            ->published()
            ->filter($request->query('category'), $request->query('search'))
            ->with(['author', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate(10)
            ->withQueryString();

        return PostResource::collection($posts);
    }

    public function show(Post $post): PostResource|JsonResponse
    {
        $user = Auth::guard('api')->user();

        if ($post->status !== Post::STATUS_PUBLISHED && $user?->id !== $post->user_id) {
            return response()->json(['message' => 'Not found.'], 404);
        }

        $post->load(['author', 'category', 'comments.author'])->loadCount('comments');

        return new PostResource($post);
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $data = $request->validated();
        $status = $data['status'] ?? Post::STATUS_DRAFT;

        $post = Post::create([
            'user_id' => Auth::guard('api')->id(),
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'body' => $data['body'],
            'status' => $status,
            'published_at' => $status === Post::STATUS_PUBLISHED ? now() : null,
        ]);

        $post->load(['author', 'category'])->loadCount('comments');

        return (new PostResource($post))
            ->response()
            ->setStatusCode(201);
    }

    public function update(UpdatePostRequest $request, Post $post): PostResource
    {
        Gate::forUser(Auth::guard('api')->user())->authorize('update', $post);

        $data = $request->validated();
        $status = $data['status'] ?? $post->status;

        $post->update([
            'category_id' => $data['category_id'] ?? $post->category_id,
            'title' => $data['title'] ?? $post->title,
            'body' => $data['body'] ?? $post->body,
            'status' => $status,
            'published_at' => $status === Post::STATUS_PUBLISHED
                ? ($post->published_at ?? now())
                : null,
        ]);

        $post->load(['author', 'category'])->loadCount('comments');

        return new PostResource($post);
    }

    public function destroy(Post $post): JsonResponse
    {
        Gate::forUser(Auth::guard('api')->user())->authorize('delete', $post);
        $post->delete();

        return response()->json(['message' => 'Post deleted.']);
    }

    private function uniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (Post::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
