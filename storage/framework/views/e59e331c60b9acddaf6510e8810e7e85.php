<?php $__env->startSection('title', 'Tentang - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-4xl px-4 py-12">
        <span class="inline-flex items-center gap-2 rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wide text-terracotta">
            <span class="h-1.5 w-1.5 rounded-full bg-terracotta"></span> Tentang Kami
        </span>

        <h1 class="mt-4 font-sora text-3xl font-extrabold md:text-4xl">ArenaHub</h1>
        <p class="mt-3 max-w-2xl text-sm leading-relaxed text-charcoal-500">
            ArenaHub adalah platform untuk mencari, mendaftar, dan memantau turnamen esport online. Dana hadiah dikunci di sistem escrow supaya peserta dan penyelenggara sama-sama aman.
        </p>

        <div class="mt-8 grid grid-cols-1 gap-4 md:grid-cols-2">
            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <h2 class="font-sora text-base font-bold">Tujuan</h2>
                <p class="mt-2 text-sm leading-relaxed text-charcoal-500">
                    Mempermudah peserta dan penyelenggara turnamen esport dalam satu tempat, dengan transaksi hadiah yang transparan.
                </p>
            </div>

            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <h2 class="font-sora text-base font-bold">Game yang Didukung</h2>
                <div class="mt-3 flex flex-wrap gap-2">
                    <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="rounded-lg bg-cream px-3 py-1.5 text-xs font-semibold text-charcoal"><?php echo e($g['name']); ?></span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
                <p class="mt-2 text-xs text-charcoal-400">Hanya tiga game ini yang tersedia di platform.</p>
            </div>

            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm md:col-span-2">
                <h2 class="font-sora text-base font-bold">Sistem Escrow</h2>
                <div class="mt-3 grid grid-cols-1 gap-3 sm:grid-cols-3">
                    <div class="rounded-lg bg-cream p-3">
                        <p class="font-sora text-sm font-bold text-terracotta">1. Dana Dikunci</p>
                        <p class="mt-1 text-xs leading-relaxed text-charcoal-500">Hadiah dan biaya pendaftaran masuk ke wadah dana escrow.</p>
                    </div>
                    <div class="rounded-lg bg-cream p-3">
                        <p class="font-sora text-sm font-bold text-terracotta">2. Turnamen Berjalan</p>
                        <p class="mt-1 text-xs leading-relaxed text-charcoal-500">Semua pertandingan online dengan pengawasan panitia.</p>
                    </div>
                    <div class="rounded-lg bg-cream p-3">
                        <p class="font-sora text-sm font-bold text-terracotta">3. Pencairan</p>
                        <p class="mt-1 text-xs leading-relaxed text-charcoal-500">Hadiah dibagikan otomatis setelah turnamen selesai.</p>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm md:col-span-2">
                <h2 class="font-sora text-base font-bold">Tentang Project</h2>
                <p class="mt-2 text-sm leading-relaxed text-charcoal-500">
                    Website ini dibuat untuk tugas mata kuliah Pemrograman Web Lanjut menggunakan Laravel, Blade, dan Tailwind CSS.
                </p>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\tentang.blade.php ENDPATH**/ ?>