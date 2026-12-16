
<?php $__env->startSection('title', 'Kelola About - Admin PPLG'); ?>

<?php $__env->startSection('content'); ?>
<section class="light-tech-bg flex-grow py-10 px-6">
    <div class="max-w-4xl mx-auto">

        <div class="mb-6">
            <h1 class="text-xl font-bold text-[#162B78]">Kelola Halaman About (Tentang Pembuat)</h1>
            <p class="text-xs text-slate-500">Ubah foto, deskripsi, dan biodata pembuat yang tampil di halaman publik</p>
        </div>

        <?php if(session('success')): ?>
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 text-xs font-medium px-4 py-3 rounded-lg mb-5">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <?php if($errors->any()): ?>
            <div class="bg-red-100 border border-red-300 text-red-700 text-xs font-medium px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc pl-4 space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <form action="<?php echo e(route('admin.about.update')); ?>" method="POST" enctype="multipart/form-data"
              class="bg-white rounded-2xl shadow-md border border-cyan-200 p-6 md:p-8 grid md:grid-cols-12 gap-8 items-start">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>

            <!-- Kolom Kiri: Preview & Upload Foto -->
            <div class="md:col-span-4 flex flex-col items-center text-center">
                <div class="w-48 h-52 bg-slate-100 rounded-xl shadow-sm border border-slate-200 flex items-center justify-center overflow-hidden mb-3">
                    <?php if($about->foto): ?>
                        <img id="previewFoto" src="<?php echo e(asset('storage/' . $about->foto)); ?>" alt="Foto Pembuat" class="w-full h-full object-cover">
                    <?php else: ?>
                        <img id="previewFoto" src="" alt="Preview" class="w-full h-full object-cover hidden">
                        <svg id="defaultAvatar" class="w-32 h-32" viewBox="0 0 120 120" fill="none">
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

                <label class="cursor-pointer bg-[#1D9BF0] hover:bg-[#1585d1] text-white text-xs font-semibold px-4 py-2 rounded-full shadow transition">
                    Pilih Foto Baru
                    <input type="file" name="foto" accept="image/*" class="hidden" onchange="previewImage(event)">
                </label>
                <p class="text-[11px] text-slate-400 mt-2">Format JPG, PNG, WEBP (Maks. 2MB)</p>
            </div>

            <!-- Kolom Kanan: Form Biodata -->
            <div class="md:col-span-8 space-y-4 text-sm">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Judul Halaman</label>
                    <input type="text" name="judul" value="<?php echo e(old('judul', $about->judul)); ?>" required
                           class="w-full border border-slate-300 rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="deskripsi" rows="3" required
                              class="w-full border border-slate-300 rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]"><?php echo e(old('deskripsi', $about->deskripsi)); ?></textarea>
                </div>

                <div class="grid sm:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nama</label>
                        <input type="text" name="nama" value="<?php echo e(old('nama', $about->nama)); ?>" required
                               class="w-full border border-slate-300 rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Kelas</label>
                        <input type="text" name="kelas" value="<?php echo e(old('kelas', $about->kelas)); ?>" required
                               class="w-full border border-slate-300 rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Jurusan</label>
                        <input type="text" name="jurusan" value="<?php echo e(old('jurusan', $about->jurusan)); ?>" required
                               class="w-full border border-slate-300 rounded-lg px-3.5 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
                    </div>
                </div>

                <div class="pt-2 flex justify-end">
                    <button type="submit"
                            class="bg-[#162B78] hover:bg-[#1e3a9e] text-white text-xs font-semibold px-6 py-2.5 rounded-full shadow transition cursor-pointer">
                        Simpan Perubahan About
                    </button>
                </div>
            </div>
        </form>
    </div>
</section>

<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (!file) return;
    const preview = document.getElementById('previewFoto');
    const avatar = document.getElementById('defaultAvatar');
    preview.src = URL.createObjectURL(file);
    preview.classList.remove('hidden');
    if (avatar) avatar.classList.add('hidden');
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asas-sitixipplg3\resources\views/admin/about/edit.blade.php ENDPATH**/ ?>