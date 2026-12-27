@extends('layouts.app')
@section('title', 'Edit Post')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg border border-slate-200">
    <h1 class="text-xl font-bold mb-4">Edit Post</h1>
    <form method="POST" action="{{ route('posts.update', $post) }}">
        @method('PUT')
        @include('posts._form', ['submitLabel' => 'Update Post'])
    </form>
</div>
@endsection
