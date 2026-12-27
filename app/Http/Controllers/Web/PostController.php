<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name')->get();

        $posts = Post::query()
            ->published()
            ->filter($request->query('category'), $request->query('search'))
            ->with(['author', 'category'])
            ->withCount('comments')
            ->latest('published_at')
            ->paginate(6)
            ->withQueryString();

        return view('posts.index', compact('posts', 'categories'));
    }

    public function myPosts(): View
    {
        $posts = Post::query()
            ->where('user_id', auth()->id())
            ->with('category')
            ->withCount('comments')
            ->latest()
            ->paginate(10);

        return view('posts.mine', compact('posts'));
    }

    public function show(Post $post): View
    {
        if ($post->status !== Post::STATUS_PUBLISHED) {
            Gate::authorize('view', $post);
        }

        $post->load(['author', 'category', 'comments.author']);

        return view('posts.show', compact('post'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name')->get();

        return view('posts.create', compact('categories'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $status = $data['status'] ?? Post::STATUS_DRAFT;

        $post = Post::create([
            'user_id' => auth()->id(),
            'category_id' => $data['category_id'],
            'title' => $data['title'],
            'slug' => $this->uniqueSlug($data['title']),
            'body' => $data['body'],
            'status' => $status,
            'published_at' => $status === Post::STATUS_PUBLISHED ? now() : null,
        ]);

        return redirect()->route('posts.show', $post)->with('status', 'Post created.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);
        $categories = Category::orderBy('name')->get();

        return view('posts.edit', compact('post', 'categories'));
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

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

        return redirect()->route('posts.show', $post)->with('status', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);
        $post->delete();

        return redirect()->route('posts.index')->with('status', 'Post deleted.');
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
