<?php $__env->startSection('title', '404 - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-3xl px-4 py-24 text-center">
        <p class="font-sora text-6xl font-extrabold text-terracotta">404</p>
        <p class="mt-3 font-sora text-xl font-bold">Halaman tidak ditemukan</p>
        <p class="mt-1 text-sm text-charcoal-500">Sepertinya halaman yang kamu cari sudah tidak ada.</p>
        <a href="<?php echo e(route('home')); ?>" class="mt-6 inline-block rounded-lg bg-terracotta px-5 py-2.5 text-sm font-semibold text-white hover:bg-terracotta-700">
            Kembali ke Home
        </a>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\404.blade.php ENDPATH**/ ?>