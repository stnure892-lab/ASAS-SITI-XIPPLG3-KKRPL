
<?php $__env->startSection('title', ($about->judul ?? 'Tentang Pembuat') . ' - Jurusan PPLG'); ?>

<?php $__env->startSection('content'); ?>
<section class="light-tech-bg flex-grow flex items-center py-12 px-6">
    <div class="max-w-4xl mx-auto w-full grid md:grid-cols-12 gap-8 items-center">
        <div class="md:col-span-5 flex justify-center">
            <div class="w-56 h-60 bg-white rounded-xl shadow-md border border-slate-200 flex items-center justify-center overflow-hidden p-3">
                <?php if(!empty($about->foto)): ?>
                    <img src="<?php echo e(asset('storage/' . $about->foto)); ?>" alt="<?php echo e($about->nama); ?>" class="w-full h-full object-cover rounded-lg">
                <?php else: ?>
                    <svg class="w-40 h-40" viewBox="0 0 120 120" fill="none">
                        <circle cx="60" cy="60" r="56" fill="#F1F5F9"/>
                        <path d="M35 55C35 38 46 28 60 28C74 28 85 38 85 55V85H35V55Z" fill="#C49A84"/>
                        <circle cx="60" cy="56" r="18" fill="#FDE2D2"/>
                        <circle cx="54" cy="54" r="2" fill="#334155"/>
                        <circle cx="66" cy="54" r="2" fill="#334155"/>
                        <path d="M56 62Q60 65 64 62" stroke="#E11D48" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M32 105C32 88 44 80 60 80C76 80 88 88 88 105" fill="#1E293B"/>
                    </svg>
                <?php endif; ?>
            </div>
        </div>

        <div class="md:col-span-7">
            <div class="flex items-center gap-3 mb-4">
                <span class="w-9 h-9 rounded-full bg-[#1D70F0] text-white flex items-center justify-center font-bold text-lg shadow">i</span>
                <h1 class="text-2xl font-bold text-slate-800"><?php echo e($about->judul ?? 'Tentang Pembuat'); ?></h1>
            </div>

            <p class="text-sm text-slate-600 leading-relaxed mb-6">
                <?php echo e($about->deskripsi ?? 'Halo! Saya adalah pembuat website ini. Website ini dibuat sebagai tugas praktik ASAS KK PPLG 2026 untuk jurusan PPLG.'); ?>

            </p>

            <div class="bg-[#BBE7F5] rounded-xl p-5 shadow-sm border border-[#93CFE3] max-w-md text-sm text-slate-800 space-y-2.5">
                <div class="grid grid-cols-12">
                    <span class="col-span-4 font-medium text-slate-600">Nama</span>
                    <span class="col-span-1">:</span>
                    <span class="col-span-7 font-semibold"><?php echo e($about->nama ?? 'Siti Nuraidah'); ?></span>
                </div>
                <div class="grid grid-cols-12">
                    <span class="col-span-4 font-medium text-slate-600">Kelas</span>
                    <span class="col-span-1">:</span>
                    <span class="col-span-7 font-semibold"><?php echo e($about->kelas ?? 'XI PPLG 3'); ?></span>
                </div>
                <div class="grid grid-cols-12">
                    <span class="col-span-4 font-medium text-slate-600">Jurusan</span>
                    <span class="col-span-1">:</span>
                    <span class="col-span-7 font-semibold"><?php echo e($about->jurusan ?? 'PPLG'); ?></span>
                </div>
            </div>
        </div>
    </div>
</section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.public', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asas-sitixipplg3\resources\views/public/about.blade.php ENDPATH**/ ?>