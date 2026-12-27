@extends('layouts.app')
@section('title', 'Create Post')
@section('content')
<div class="max-w-2xl mx-auto bg-white p-6 rounded-lg border border-slate-200">
    <h1 class="text-xl font-bold mb-4">Create Post</h1>
    <form method="POST" action="{{ route('posts.store') }}">
        @include('posts._form', ['submitLabel' => 'Save Post'])
    </form>
</div>
@endsection
