<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PPLG - Pengembangan Perangkat Lunak dan Gim')</title>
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

    <!-- Navbar Publik (Hanya 3 Menu Sesuai Figma) -->
    <header class="bg-[#162B78] text-white shadow-md sticky top-0 z-50">
        <div class="max-w-6xl mx-auto px-6 py-3.5 flex items-center justify-between">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                <div class="flex items-center gap-1">
                    <span class="w-3.5 h-8 rounded-full logo-gradient inline-block -rotate-12"></span>
                    <span class="w-5 h-5 rounded-full logo-gradient inline-block -mt-3"></span>
                </div>
                <div class="leading-tight">
                    <span class="font-bold text-lg tracking-wide block">PPLG</span>
                    <span class="text-[10px] text-cyan-200 block">Pengembangan Perangkat Lunak dan Gim</span>
                </div>
            </a>

            <nav class="flex items-center gap-2 sm:gap-4 text-sm font-medium">
                <a href="{{ route('dashboard') }}"
                   class="flex items-center gap-1.5 px-4 py-1.5 rounded-full transition {{ request()->routeIs('dashboard') ? 'bg-[#1D9BF0] text-white shadow' : 'text-white/90 hover:text-white' }}">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path d="M10.707 2.293a1 1 0 00-1.414 0l-7 7a1 1 0 001.414 1.414L4 10.414V17a1 1 0 001 1h2a1 1 0 001-1v-2a1 1 0 011-1h2a1 1 0 011 1v2a1 1 0 001 1h2a1 1 0 001-1v-6.586l.293.293a1 1 0 001.414-1.414l-7-7z"/></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('public.guru') }}"
                   class="flex items-center gap-1.5 px-4 py-1.5 rounded-full transition {{ request()->routeIs('