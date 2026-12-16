<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel - PPLG')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
        .hero-bg {
            background: radial-gradient(circle at 65% 45%, #5b2c91 0%, #2b1d70 45%, #12216b 100%);
        }
        .light-tech-bg {
            background: linear-gradient(135deg, #eef6fc 0%, #d9edf8 50%, #e7f4fb 100%);
        }
        .logo-gradient {
            background: linear-gradient(135deg, #10b981 0%, #06b6d4 100%);
        }
    </style>
</head>
<body class="min-h-screen flex flex-col justify-between bg-slate-50">

    <!-- Navbar Khusus Admin -->
    <header class="bg-[#162B78] text-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-3.5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="flex items-center gap-1">
                    <span class="w-3.5 h-8 rounded-full logo-gradient inline-block -rotate-12"></span>
                    <span class="w-5 h-5 rounded-full logo-gradient inline-block -mt-3"></span>
                </div>
                <div class="leading-tight">
                    <span class="font-bold text-lg tracking-wide block">PPLG ADMIN</span>
                    <span class="text-[10px] text-cyan-200 block">Manajemen Data Jurusan PPLG</span>
                </div>
            </div>

          @auth
            <div class="flex items-center gap-3 text-sm">
                <a href="{{ route('admin.guru.index') }}"
                   class="px-4 py-1.5 rounded-full transition {{ request()->routeIs('admin.guru.*') ? 'bg-[#1D9BF0] text-white font-medium shadow' : 'text-white/90 hover:text-white' }}">
                    Data Guru
                </a>
                <a href="{{ route('admin.about.edit') }}"
                   class="px-4 py-1.5 rounded-full transition {{ request()->routeIs('admin.about.*') ? 'bg-[#1D9BF0] text-white font-medium shadow' : 'text-white/90 hover:text-white' }}">
                    About
                </a>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit"
                            class="px-4 py-1.5 rounded-full bg-red-500 hover:bg-red-600 text-white text-xs font-semibold transition cursor-pointer">
                        Logout
                    </button>
                </form>
            </div>
            @endauth
        </div>
    </header>

    <!-- Konten Admin -->
    <main class="flex-grow flex flex-col">
        @yield('content')
    </main>

    <!-- Footer Admin -->
    <footer class="bg-[#162B78] text-white text-center py-3 text-xs tracking-wide">
        &copy; Panel Admin PPLG - {{ date('Y') }}
    </footer>

</body>
</html>