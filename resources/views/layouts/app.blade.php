<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'TAU-SEN 305 Blog')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-900 min-h-screen flex flex-col">
    <nav class="bg-white border-b border-slate-200">
        <div class="max-w-5xl mx-auto px-4 py-3 flex items-center justify-between gap-4">
            <a href="{{ route('posts.index') }}" class="font-bold text-lg text-slate-900">Sen305 Blog</a>
            <div class="flex items-center gap-4 text-sm">
                <a href="{{ route('posts.index') }}" class="text-slate-600 hover:text-slate-900">Feed</a>
                @auth
                    <a href="{{ route('posts.mine') }}" class="text-slate-600 hover:text-slate-900">My Posts</a>
                    <a href="{{ route('posts.create') }}" class="bg-slate-900 text-white px-3 py-1.5 rounded hover:bg-slate-800">New Post</a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="text-slate-600 hover:text-red-600">Logout ({{ auth()->user()->name }})</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-slate-600 hover:text-slate-900">Login</a>
                    <a href="{{ route('register') }}" class="bg-slate-900 text-white px-3 py-1.5 rounded hover:bg-slate-800">Register</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="max-w-5xl w-full mx-auto px-4 py-8 flex-1">
        @if (session('status'))
            <div class="mb-6 rounded bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
