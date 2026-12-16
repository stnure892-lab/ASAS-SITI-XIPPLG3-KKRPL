@extends('layouts.admin')
@section('title', 'Login Admin - Jurusan PPLG')

@section('content')
<section class="hero-bg flex-grow flex items-center justify-center px-6 py-12">
    <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md p-8 border border-white/20">
        
        <!-- Logo & Judul -->
        <div class="text-center mb-6">
            <div class="inline-flex items-center gap-1.5 mb-3">
                <span class="w-4 h-9 rounded-full logo-gradient inline-block -rotate-12 shadow"></span>
                <span class="w-6 h-6 rounded-full logo-gradient inline-block -mt-3 shadow"></span>
            </div>
            <h1 class="text-2xl font-bold text-[#162B78]">Login Admin PPLG</h1>
            <p class="text-xs text-slate-500 mt-1">Masuk untuk mengelola dan mengubah data guru</p>
        </div>

        <!-- Pesan Error Validasi -->
        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 mb-4 flex items-center gap-2">
                <svg class="w-4 h-4 shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <!-- Pesan Sukses (misal setelah logout) -->
        @if(session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs rounded-lg p-3 mb-4">
                {{ session('status') }}
            </div>
        @endif

        <!-- Form Login -->
        <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
            @csrf

            <!-- Input Email -->
            <div>
                <label for="email" class="block text-xs font-semibold text-slate-700 mb-1.5">Email Admin</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="admin@pplg.sch.id" required autofocus
                       class="w-full px-4 py-2.5 text-sm text-slate-800 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0] focus:border-transparent transition">
            </div>

            <!-- Input Password + Toggle Lihat Password -->
            <div>
                <label for="password" class="block text-xs font-semibold text-slate-700 mb-1.5">Password</label>
                <div class="relative">
                    <input type="password" id="password" name="password"
                           placeholder="Masukkan password" required
                           class="w-full px-4 py-2.5 pr-11 text-sm text-slate-800 rounded-lg border border-slate-300 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0] focus:border-transparent transition">
                    <button type="button" onclick="togglePassword()"
                            class="absolute right-3 top-2.5 text-slate-400 hover:text-slate-600 focus:outline-none"
                            title="Tampilkan/Sembunyikan Password">
                        <svg id="eyeIcon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Tombol Submit -->
            <button type="submit"
                    class="w-full bg-[#162B78] hover:bg-[#1e3a9e] text-white font-semibold py-2.5 rounded-lg shadow-md transition text-sm cursor-pointer">
                Masuk ke Panel Admin
            </button>
        </form>

        <!-- Info Akun Default untuk Pengujian -->
        <div class="mt-6 pt-4 border-t border-slate-100 text-center text-[11px] text-slate-400">
            Akun Default: <span class="font-semibold text-slate-600">admin@pplg.sch.id</span> &bull; Pass: <span class="font-semibold text-slate-600">admin123</span>
        </div>
    </div>
</section>

<script>
    function togglePassword() {
        const input = document.getElementById('password');
        input.type = input.type === 'password' ? 'text' : 'password';
    }
</script>
@endsection