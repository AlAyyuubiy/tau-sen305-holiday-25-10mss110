@extends('layouts.app')
@section('title', 'Login')
@section('content')
<div class="max-w-md mx-auto bg-white p-6 rounded-lg border border-slate-200">
    <h1 class="text-xl font-bold mb-4">Sign In</h1>
    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required class="w-full border rounded px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required class="w-full border rounded px-3 py-2">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-600">
            <input type="checkbox" name="remember"> Remember me
        </label>
        <button type="submit" class="w-full bg-slate-900 text-white py-2 rounded hover:bg-slate-800">Login</button>
    </form>
</div>
@endsection
