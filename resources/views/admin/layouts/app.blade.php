<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Library Admin</title>
    @vite('resources/css/app.css')
</head>
<body class="min-h-screen bg-[#F8F2E8] text-[#183B32] antialiased">
<div class="flex min-h-screen flex-col md:flex-row">

    <aside class="bg-[#BCE9E0] p-4 md:w-64 md:shrink-0 md:p-6">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3">
            {{-- Logo: three book spines on a shelf --}}
            <span class="flex h-10 items-end gap-1 border-b-4 border-[#183B32] px-1" aria-hidden="true">
                <span class="h-7 w-2 rounded-t-sm bg-[#155B47]"></span>
                <span class="h-9 w-2 rounded-t-sm bg-white"></span>
                <span class="h-6 w-2 rotate-12 rounded-t-sm bg-[#155B47]"></span>
            </span>
            <span class="font-serif text-xl font-bold">Library Admin</span>
        </a>

        <nav class="mt-4 flex flex-wrap gap-2 md:mt-10 md:flex-col" aria-label="Main">
            <a href="{{ route('admin.dashboard') }}" class="rounded-xl px-4 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#155B47] text-white shadow-sm' : 'hover:bg-white/60' }}">Dashboard</a>
            <a href="{{ route('admin.books.index') }}" class="rounded-xl px-4 py-2.5 font-medium transition {{ request()->routeIs('admin.books.*') ? 'bg-[#155B47] text-white shadow-sm' : 'hover:bg-white/60' }}">Books</a>
            <a href="{{ route('admin.users.index') }}" class="rounded-xl px-4 py-2.5 font-medium transition {{ request()->routeIs('admin.users.*') ? 'bg-[#155B47] text-white shadow-sm' : 'hover:bg-white/60' }}">Users</a>
            <a href="{{ route('admin.borrows.index') }}" class="rounded-xl px-4 py-2.5 font-medium transition {{ request()->routeIs('admin.borrows.*') ? 'bg-[#155B47] text-white shadow-sm' : 'hover:bg-white/60' }}">Borrows</a>
            <form method="POST" action="{{ route('admin.logout') }}" class="md:mt-6">
                @csrf
                <button type="submit" class="w-full cursor-pointer rounded-xl px-4 py-2.5 text-left font-medium transition hover:bg-white/60">Logout</button>
            </form>
        </nav>
    </aside>

    <div class="min-w-0 flex-1">
        <header class="flex flex-wrap items-center justify-between gap-3 border-b border-[#183B32]/10 bg-white/70 px-6 py-4 lg:px-10">
            <div>
                <h1 class="font-serif text-2xl font-bold">@yield('title')</h1>
                <p class="text-sm text-[#8A9690]">Welcome back, {{ auth('web')->user()->name ?? 'Administrator' }}</p>
            </div>
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="cursor-pointer rounded-xl border border-[#155B47]/30 px-4 py-2 text-sm font-semibold text-[#155B47] transition hover:bg-[#E3F5EF]">Logout</button>
            </form>
        </header>

        <main class="p-6 lg:p-10">
            @if (session('success'))
                <div role="status" class="mb-6 rounded-xl border border-[#155B47]/20 bg-[#E3F5EF] px-5 py-3 font-medium text-[#155B47]">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3 text-red-800">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>
