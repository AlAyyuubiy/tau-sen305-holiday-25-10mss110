@extends('layouts.app')
@section('title', $post->title)
@section('content')
<article class="bg-white p-6 rounded-lg border border-slate-200 mb-6">
    <div class="text-xs text-slate-500 mb-2">
        {{ $post->category->name }} • by {{ $post->author->name }} • {{ strtoupper($post->status) }}
    </div>
    <h1 class="text-2xl font-bold mb-4">{{ $post->title }}</h1>
    <div class="prose max-w-none text-slate-700 whitespace-pre-line">{{ $post->body }}</div>

    @can('update', $post)
        <div class="mt-6 pt-4 border-t flex items-center gap-4 text-sm">
            <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:underline">Edit Post</a>
            <form method="POST" action="{{ route('posts.destroy', $post) }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="text-red-600 hover:underline">Delete Post</button>
            </form>
        </div>
    @endcan
</article>

<section class="bg-white p-6 rounded-lg border border-slate-200">
    <h2 class="text-lg font-bold mb-4">Comments ({{ $post->comments->count() }})</h2>

    @auth
        <form method="POST" action="{{ route('posts.comments.store', $post) }}" class="mb-6 space-y-3">
            @csrf
            <textarea name="body" rows="3" required placeholder="Add a comment..." class="w-full border rounded px-3 py-2"></textarea>
            <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded text-sm">Post Comment</button>
        </form>
    @else
        <p class="text-sm text-slate-500 mb-6"><a href="{{ route('login') }}" class="underline">Log in</a> to leave a comment.</p>
    @endauth

    <div class="space-y-3">
        @forelse ($post->comments as $comment)
            <div class="p-3 rounded bg-slate-50 border border-slate-200 flex items-start justify-between gap-4">
                <div>
                    <div class="text-xs text-slate-500 mb-1">{{ $comment->author->name }} • {{ $comment->created_at->diffForHumans() }}</div>
                    <p class="text-sm text-slate-800">{{ $comment->body }}</p>
                </div>
                @can('delete', $comment)
                    <form method="POST" action="{{ route('comments.destroy', $comment) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="text-xs text-red-600 hover:underline">Delete</button>
                    </form>
                @endcan
            </div>
        @empty
            <p class="text-sm text-slate-500">No comments yet.</p>
        @endforelse
    </div>
</section>
@endsection
