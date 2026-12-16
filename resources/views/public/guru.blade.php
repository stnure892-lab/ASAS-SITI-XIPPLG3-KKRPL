@extends('layouts.public')
@section('title', 'Data Guru - Jurusan PPLG')

@section('content')
<section class="light-tech-bg flex-grow py-10 px-6">
    <div class="max-w-5xl mx-auto">
        <!-- Header Judul & Search Bar -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-[#6BC5E8] text-white flex items-center justify-center shadow">
                    <svg class="w-7 h-7" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"/></svg>
                </div>
                <div>
                    <h1 class="text-xl font-bold text-slate-800">Data Guru</h1>
                    <p class="text-xs text-slate-500">Daftar Guru Jurusan PPLG</p>
                </div>
            </div>

            <!-- Form Pencarian -->
            <form action="{{ route('public.guru') }}" method="GET" class="w-full sm:w-72">
                <div class="relative">
                    <input type="text" name="search" value="{{ $search ?? '' }}"
                           placeholder="Cari nama, NIP, mapel..."
                           class="w-full bg-white rounded-full pl-4 pr-10 py-2 text-xs text-slate-700 shadow-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
                    <button type="submit" class="absolute right-3 top-2 text-slate-400 hover:text-[#162B78]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/></svg>
                    </button>
                </div>
            </form>
        </div>

        <!-- Tabel Data Guru (Warna Biru Navy & Cyan Muda sesuai Figma) -->
        <div class="overflow-x-auto rounded-lg shadow-md border border-cyan-200">
            <table class="w-full text-sm text-center border-collapse">
                <thead>
                    <tr class="bg-[#162B78] text-white font-semibold">
                        <th class="py-3 px-4 border-r border-blue-800 w-16">No</th>
                        <th class="py-3 px-4 border-r border-blue-800">NIP</th>
                        <th class="py-3 px-4 border-r border-blue-800">Nama Guru</th>
                        <th class="py-3 px-4 border-r border-blue-800">Mata Pelajaran</th>
                        <th class="py-3 px-4">Alamat</th>
                    </tr>
                </thead>
                <tbody class="bg-[#BBE7F5] text-slate-800 font-medium">
                    @forelse($gurus as $index => $guru)
                    <tr class="border-t border-[#93CFE3] hover:bg-[#a9dff1] transition">
                        <td class="py-3.5 px-4 border-r border-[#93CFE3] font-bold">{{ $index + 1 }}</td>
                        <td class="py-3.5 px-4 border-r border-[#93CFE3]">{{ $guru->nip }}</td>
                        <td class="py-3.5 px-4 border-r border-[#93CFE3]">{{ $guru->nama }}</td>
                        <td class="py-3.5 px-4 border-r border-[#93CFE3]">{{ $guru->mata_pelajaran }}</td>
                        <td class="py-3.5 px-4">{{ $guru->alamat }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-6 text-slate-600">Data guru tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</section>
@endsection