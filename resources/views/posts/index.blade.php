@extends('layouts.app')
@section('title', 'Published Posts')
@section('content')
<form method="GET" action="{{ route('posts.index') }}" class="flex flex-wrap gap-3 mb-6">
    <input type="text" name="search" value="{{ request('search') }}" placeholder="Search posts..." class="border rounded px-3 py-2 bg-white flex-1 min-w-52">
    <select name="category" class="border rounded px-3 py-2 bg-white">
        <option value="">All Categories</option>
        @foreach ($categories as $category)
            <option value="{{ $category->slug }}" @selected(request('category') === $category->slug)>{{ $category->name }}</option>
        @endforeach
    </select>
    <button type="submit" class="bg-slate-900 text-white px-4 py-2 rounded hover:bg-slate-800">Filter</button>
</form>

<div class="space-y-4">
    @forelse ($posts as $post)
        <article class="bg-white p-5 rounded-lg border border-slate-200">
            <div class="text-xs text-slate-500 flex items-center gap-2 mb-1">
                <span class="font-medium text-slate-700">{{ $post->category->name }}</span>
                <span>•</span>
                <span>by {{ $post->author->name }}</span>
                <span>•</span>
                <span>{{ $post->comments_count }} comments</span>
            </div>
            <h2 class="text-xl font-bold mb-2">
                <a href="{{ route('posts.show', $post) }}" class="hover:underline">{{ $post->title }}</a>
            </h2>
            <p class="text-slate-600 text-sm">{{ \Illuminate\Support\Str::limit($post->body, 200) }}</p>
        </article>
    @empty
        <p class="text-slate-500">No published posts matched your filter.</p>
    @endforelse
</div>

<div class="mt-6">
    {{ $posts->links() }}
</div>
@endsection
