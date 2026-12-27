@extends('layouts.app')
@section('title', 'My Posts')
@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-bold">My Posts</h1>
    <a href="{{ route('posts.create') }}" class="bg-slate-900 text-white px-4 py-2 rounded text-sm">New Post</a>
</div>
<div class="space-y-3">
    @forelse ($posts as $post)
        <div class="bg-white p-4 rounded-lg border border-slate-200 flex items-center justify-between gap-4">
            <div>
                <a href="{{ route('posts.show', $post) }}" class="font-semibold hover:underline">{{ $post->title }}</a>
                <div class="text-xs text-slate-500 mt-0.5">{{ $post->category->name }} • {{ strtoupper($post->status) }}</div>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('posts.edit', $post) }}" class="text-blue-600 hover:underline">Edit</a>
                <form method="POST" action="{{ route('posts.destroy', $post) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:underline">Delete</button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-slate-500">You haven't written any posts yet.</p>
    @endforelse
</div>
<div class="mt-6">{{ $posts->links() }}</div>
@endsection
