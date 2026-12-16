
<?php $__env->startSection('title', 'Dashboard - Jurusan PPLG'); ?>
<?php $__env->startSection('hide_footer', true); ?>

<?php $__env->startSection('content'); ?>
<section class="hero-bg flex-grow flex flex-col justify-between text-white relative overflow-hidden">
    <div class="max-w-6xl mx-auto w-full px-6 py-12 md:py-16 grid md:grid-cols-2 items-center gap-10">
        <!-- Kiri: Teks Utama -->
        <div class="z-10">
            <h2 class="text-xl md:text-2xl font-bold mb-1">Selamat Datang Di Jurusan</h2>
            <h1 class="text-5xl md:text-7xl font-extrabold text-[#19C3F3] tracking-tight mb-4">PPLG</h1>
            <p class="font-semibold text-base md:text-lg mb-2">Pengembangan Perangkat Lunak Dan GIM</p>
            <p class="text-sm text-white/85 max-w-md leading-relaxed mb-7">
                Jurusan ini berfokus pada pengembangan aplikasi, website, dan gim modern berbasis teknologi terkini.
            </p>
            <a href="<?php echo e(route('about')); ?>"
               class="inline-flex items-center gap-2 bg-[#1D9BF0] hover:bg-[#1585d1] text-white font-semibold text-sm px-6 py-2.5 rounded-full shadow-lg transition">
                <span>Kenali Lebih Lanjut</span>
                <span>&rarr;</span>
            </a>
        </div>

        <!-- Kanan: Ilustrasi Huruf P Modern sesuai Figma -->
        <div class="flex justify-center items-center">
            <div class="relative w-64 h-64 md:w-72 md:h-72 flex items-center justify-center">
                <div class="w-16 h-56 rounded-2xl logo-gradient -rotate-12 shadow-2xl mr-4"></div>
                <div class="w-36 h-36 rounded-full logo-gradient -mt-20 shadow-2xl"></div>
            </div>
        </div>
    </div>

    <!-- 3 Kartu Bawah sesuai Desktop - 1 -->
    <div class="max-w-6xl mx-auto w-full px-6 pb-10 grid md:grid-cols-3 gap-5 z-10">
        <!-- Card 1 -->
        <a href="<?php echo e(route('about')); ?>" class="bg-white text-slate-800 rounded-xl p-4 shadow-lg flex items-center justify-between hover:-translate-y-1 transition">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-cyan-100 text-[#1D9BF0] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M12 14l9-5-9-5-9 5 9 5z"/><path d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-xs text-[#162B78]">Profil Jurusan</h3>
                    <p class="text-[11px] text-slate-500">Berisi informasi tentang jurusan PPLG</p>
                </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-[#19C3F3] text-white flex items-center justify-center text-xs font-bold shrink-0">&rarr;</span>
        </a>

        <!-- Card 2 -->
        <a href="<?php echo e(route('about')); ?>" class="bg-white text-slate-800 rounded-xl p-4 shadow-lg flex items-center justify-between hover:-translate-y-1 transition">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-cyan-100 text-[#1D9BF0] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8M12 17v4"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-xs text-[#162B78]">Keahlian</h3>
                    <p class="text-[11px] text-slate-500">Berisi informasi tentang keahlian PPLG</p>
                </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-[#19C3F3] text-white flex items-center justify-center text-xs font-bold shrink-0">&rarr;</span>
        </a>

        <!-- Card 3 -->
        <a href="<?php echo e(route('public.guru')); ?>" class="bg-white text-slate-800 rounded-xl p-4 shadow-lg flex items-center justify-between hover:-translate-y-1 transition">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-lg bg-cyan-100 text-[#1D9BF0] flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/><circle cx="9" cy="7" r="4"/></svg>
                </div>
                <div>
                    <h3 class="font-bold text-xs text-[#162B78]">Data Guru</h3>
                    <p class="text-[11px] text-slate-500">Berisi informasi guru pengajar jurusan PPLG</p>
                </div>
            </div>
            <span class="w-7 h-7 rounded-full bg-[#19C3F3] text-white flex items-center justify-center text-xs font-bold shrink-0">&rarr;</span>
        </a>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asas-sitixipplg3\resources\views/public/dashboard.blade.php ENDPATH**/ ?>