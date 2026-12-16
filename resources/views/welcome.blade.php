<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'PPLG - Pengembangan Perangkat Lunak dan Gim' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-slate-100 text-slate-800">
    <header class="bg-[#1b2b65] text-white shadow">
        <div class="max-w-6xl mx-auto px-6 py-3 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2 font-bold text-lg">
                <span class="px-2 py-1 rounded bg-emerald-400 text-[#1b2b65]">PPLG</span>
                <span class="hidden sm:inline text-xs font-normal text-blue-100">
                    Pengembangan Perangkat Lunak dan Gim
                </span>
            </a>

            <nav class="flex items-center gap-2 text-sm">
                <a href="{{ route('home') }}"
                   class="px-3 py-1.5 rounded-full {{ request()->routeIs('home') ? 'bg-sky-500 text-white' : 'hover:bg-white/10' }}">
                    Dashboard
                </a>
                <a href="{{ route('teachers.public') }}"
                   class="px-3 py-1.5 rounded-full {{ request()->routeIs('teachers.public') ? 'bg-sky-500 text-white' : 'hover:bg-white/10' }}">
                    Data Guru
                </a>
                <a href="{{ route('about') }}"
                   class="px-3 py-1.5 rounded-full {{ request()->routeIs('about') ? 'bg-sky-500 text-white' : 'hover:bg-white/10' }}">
                    About
                </a>

                @auth
                    <a href="{{ route('admin.guru.index') }}"
                       class="px-3 py-1.5 rounded-full bg-emerald-500 text-white hover:bg-emerald-600">
                        Kelola Guru
                    </a>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="px-3 py-1.5 rounded-full bg-rose-500 text-white hover:bg-rose-600">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}"
                       class="px-3 py-1.5 rounded-full border border-white/40 hover:bg-white hover:text-[#1b2b65] transition">
                        Login
                    </a>
                @endauth
            </nav>
        </div>
    </header>

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-[#1b2b65] text-white text-center text-xs py-2.5">
        @pengembanganperangkatlunakdangim
    </footer>
</body>
</html>