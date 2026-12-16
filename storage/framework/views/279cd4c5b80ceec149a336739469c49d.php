
<?php $__env->startSection('title', 'Kelola Data Guru - Admin PPLG'); ?>

<?php $__env->startSection('content'); ?>
<section class="light-tech-bg flex-grow py-10 px-6">
    <div class="max-w-6xl mx-auto">

        <!-- Header, Pencarian & Tambah Guru -->
        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4 mb-6">
            <div>
                <h1 class="text-xl font-bold text-[#162B78]">Kelola Data Guru PPLG</h1>
                <p class="text-xs text-slate-500">Tambah, ubah, atau hapus data guru yang tampil di halaman publik</p>
            </div>

            <div class="flex flex-wrap items-center gap-3">
                <!-- Form Cari -->
                <form action="<?php echo e(route('admin.guru.index')); ?>" method="GET" class="relative">
                    <input type="text" name="search" value="<?php echo e($search ?? ''); ?>"
                           placeholder="Cari guru..."
                           class="bg-white rounded-full pl-4 pr-9 py-2 text-xs text-slate-700 shadow-sm border border-slate-200 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
                    <button type="submit" class="absolute right-3 top-2 text-slate-400 hover:text-[#162B78] cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="8"/><path d="M21 21l-4.35-4.35"/>
                        </svg>
                    </button>
                </form>

                <!-- Tombol Tambah Guru -->
                <button type="button" id="btnTambahGuru"
                        class="bg-[#1D9BF0] hover:bg-[#1585d1] text-white text-xs font-semibold px-4 py-2.5 rounded-full shadow transition cursor-pointer">
                    + Tambah Guru
                </button>
            </div>
        </div>

        <!-- Notifikasi Sukses -->
        <?php if(session('success')): ?>
            <div class="bg-emerald-100 border border-emerald-300 text-emerald-800 text-xs font-medium px-4 py-3 rounded-lg mb-5">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        <!-- Notifikasi Error Validasi -->
        <?php if($errors->any()): ?>
            <div class="bg-red-100 border border-red-300 text-red-700 text-xs font-medium px-4 py-3 rounded-lg mb-5">
                <ul class="list-disc pl-4 space-y-1">
                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <li><?php echo e($error); ?></li>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Tabel Data Guru -->
        <div class="overflow-x-auto rounded-lg shadow-md border border-cyan-200">
            <table class="w-full text-sm text-center border-collapse">
                <thead>
                    <tr class="bg-[#162B78] text-white font-semibold">
                        <th class="py-3 px-4 border-r border-blue-800 w-14">No</th>
                        <th class="py-3 px-4 border-r border-blue-800">NIP</th>
                        <th class="py-3 px-4 border-r border-blue-800">Nama Guru</th>
                        <th class="py-3 px-4 border-r border-blue-800">Mata Pelajaran</th>
                        <th class="py-3 px-4 border-r border-blue-800">Alamat</th>
                        <th class="py-3 px-4 w-44">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-[#BBE7F5] text-slate-800 font-medium">
                    <?php $__empty_1 = true; $__currentLoopData = $gurus; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $guru): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <tr class="border-t border-[#93CFE3] hover:bg-[#a9dff1] transition">
                        <td class="py-3 px-4 border-r border-[#93CFE3] font-bold"><?php echo e($index + 1); ?></td>
                        <td class="py-3 px-4 border-r border-[#93CFE3]"><?php echo e($guru->nip); ?></td>
                        <td class="py-3 px-4 border-r border-[#93CFE3]"><?php echo e($guru->nama); ?></td>
                        <td class="py-3 px-4 border-r border-[#93CFE3]"><?php echo e($guru->mata_pelajaran); ?></td>
                        <td class="py-3 px-4 border-r border-[#93CFE3]"><?php echo e($guru->alamat); ?></td>
                        <td class="py-3 px-4">
                            <div class="inline-flex items-center justify-center gap-2">
                                <button type="button"
                                        class="btn-edit bg-amber-500 hover:bg-amber-600 text-white text-xs px-3 py-1.5 rounded-md font-semibold cursor-pointer leading-none"
                                        data-url="<?php echo e(route('admin.guru.update', $guru->id)); ?>"
                                        data-nip="<?php echo e($guru->nip); ?>"
                                        data-nama="<?php echo e($guru->nama); ?>"
                                        data-mapel="<?php echo e($guru->mata_pelajaran); ?>"
                                        data-alamat="<?php echo e($guru->alamat); ?>">
                                    Ubah
                                </button>

                                <form action="<?php echo e(route('admin.guru.destroy', $guru->id)); ?>" method="POST" class="m-0 inline-flex"
                                      onsubmit="return confirm('Yakin ingin menghapus data guru ini?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white text-xs px-3 py-1.5 rounded-md font-semibold cursor-pointer leading-none">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <tr>
                        <td colspan="6" class="py-6 text-slate-600">Belum ada data guru.</td>
                    </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<!-- Modal Tambah Guru -->
<div id="modalTambah" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-[#162B78]">Tambah Guru</h2>
            <button type="button" data-close="modalTambah" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>
        <form action="<?php echo e(route('admin.guru.store')); ?>" method="POST" class="space-y-3 text-sm">
            <?php echo csrf_field(); ?>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">NIP</label>
                <input type="text" name="nip" placeholder="Contoh: 0084683823" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Guru</label>
                <input type="text" name="nama" placeholder="Contoh: Budi Santoso, S.Kom" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mata Pelajaran</label>
                <input type="text" name="mata_pelajaran" placeholder="Contoh: Basis Data" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <input type="text" name="alamat" placeholder="Contoh: Tasikmalaya" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" data-close="modalTambah" class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-xs font-semibold cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#162B78] hover:bg-[#1e3a9e] text-white text-xs font-semibold cursor-pointer">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Ubah Guru -->
<div id="modalEdit" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 px-4">
    <div class="bg-white rounded-xl max-w-md w-full p-6 shadow-xl">
        <div class="flex items-center justify-between mb-4">
            <h2 class="text-lg font-bold text-[#162B78]">Ubah Data Guru</h2>
            <button type="button" data-close="modalEdit" class="text-slate-400 hover:text-slate-600 text-xl font-bold cursor-pointer">&times;</button>
        </div>
        <form id="formEdit" method="POST" class="space-y-3 text-sm">
            <?php echo csrf_field(); ?>
            <?php echo method_field('PUT'); ?>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">NIP</label>
                <input type="text" id="edit_nip" name="nip" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Nama Guru</label>
                <input type="text" id="edit_nama" name="nama" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Mata Pelajaran</label>
                <input type="text" id="edit_mapel" name="mata_pelajaran" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1">Alamat</label>
                <input type="text" id="edit_alamat" name="alamat" required
                       class="w-full border border-slate-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-[#1D9BF0]">
            </div>
            <div class="flex justify-end gap-2 pt-3">
                <button type="button" data-close="modalEdit" class="px-4 py-2 rounded-lg bg-slate-200 hover:bg-slate-300 text-xs font-semibold cursor-pointer">Batal</button>
                <button type="submit" class="px-4 py-2 rounded-lg bg-[#162B78] hover:bg-[#1e3a9e] text-white text-xs font-semibold cursor-pointer">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalTambah = document.getElementById('modalTambah');
    const modalEdit = document.getElementById('modalEdit');
    const formEdit = document.getElementById('formEdit');

    function showModal(modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }

    function hideModal(modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }

    document.getElementById('btnTambahGuru').addEventListener('click', function () {
        showModal(modalTambah);
    });

    document.querySelectorAll('.btn-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            formEdit.action = this.dataset.url;
            document.getElementById('edit_nip').value = this.dataset.nip;
            document.getElementById('edit_nama').value = this.dataset.nama;
            document.getElementById('edit_mapel').value = this.dataset.mapel;
            document.getElementById('edit_alamat').value = this.dataset.alamat;
            showModal(modalEdit);
        });
    });

    document.querySelectorAll('[data-close]').forEach(function (button) {
        button.addEventListener('click', function () {
            hideModal(document.getElementById(this.dataset.close));
        });
    });
});
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\laragon\www\asas-sitixipplg3\resources\views/admin/guru/index.blade.php ENDPATH**/ ?>