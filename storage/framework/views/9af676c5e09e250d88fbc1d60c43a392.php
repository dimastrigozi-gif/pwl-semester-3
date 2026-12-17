<?php $__env->startSection('title', 'Turnamen Saya - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-heading text-2xl font-extrabold md:text-3xl">Turnamen Saya</h1>
                <p class="mt-1 text-sm text-arena-mute">Daftar turnamen yang sudah kamu ikuti.</p>
            </div>
            <a href="<?php echo e(route('cari-turnamen')); ?>" class="rounded-lg bg-arena-terra px-4 py-2 text-sm font-semibold text-white hover:bg-[#AF3A32]">
                Cari Turnamen
            </a>
        </div>

        <?php if(count($turnamen) === 0): ?>
            <div class="mt-6 rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-heading text-lg font-bold">Belum ada turnamen</p>
                <p class="mt-1 text-sm text-arena-mute">Ikuti turnamen pertamamu sekarang.</p>
            </div>
        <?php else: ?>
            <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-2">
                <?php $__currentLoopData = $turnamen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="rounded-xl border border-arena-line bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <div>
                                <span class="rounded-md bg-arena-cream px-2 py-0.5 text-[11px] font-semibold text-arena-mute"><?php echo e($t['game']); ?></span>
                                <h2 class="mt-2 font-heading text-sm font-bold"><?php echo e($t['title']); ?></h2>
                                <p class="mt-1 text-xs text-arena-mute"><?php echo e($t['date']); ?></p>
                            </div>
                            <span class="shrink-0 rounded-md px-2 py-1 text-[11px] font-semibold
                                <?php echo e($t['status'] === 'Selesai' ? 'bg-arena-sage/10 text-[#42664A]' : ($t['status'] === 'Terdaftar' ? 'bg-arena-terra/5 text-arena-terra' : 'bg-arena-ink/5 text-arena-mute')); ?>">
                                <?php echo e($t['status']); ?>

                            </span>
                        </div>
                        <div class="mt-3 flex items-center justify-between border-t border-arena-line pt-3">
                            <span class="text-xs text-arena-mute">Hasil</span>
                            <span class="text-sm font-semibold <?php echo e($t['placement'] !== '-' ? 'text-[#42664A]' : 'text-arena-mute'); ?>"><?php echo e($t['placement']); ?></span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/participant/tournaments/index.blade.php ENDPATH**/ ?>