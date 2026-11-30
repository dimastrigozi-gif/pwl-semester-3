<?php $__env->startSection('title', 'Turnamen Saya - ArenaHub'); ?>

<?php
    $statusStyle = [
        'menunggu_verifikasi' => 'bg-amber-50 text-amber-700',
        'mencari_peserta' => 'bg-sage-50 text-sage-700',
        'berjalan' => 'bg-blue-50 text-blue-700',
        'selesai' => 'bg-charcoal/10 text-charcoal-500',
    ];
    $statusLabel = [
        'menunggu_verifikasi' => 'Menunggu Verifikasi',
        'mencari_peserta' => 'Mencari Peserta',
        'berjalan' => 'Berjalan',
        'selesai' => 'Selesai',
    ];
?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="font-sora text-2xl font-extrabold md:text-3xl">Turnamen Saya</h1>
                <p class="mt-1 text-sm text-charcoal-500">Semua turnamen yang kamu kelola.</p>
            </div>
            <a href="<?php echo e(route('organizer.buat-turnamen')); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white hover:bg-terracotta-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Buat Turnamen
            </a>
        </div>

        <?php if(count($turnamen) === 0): ?>
            <div class="mt-6 rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-sora text-lg font-bold">Belum ada turnamen</p>
                <p class="mt-1 text-sm text-charcoal-500">Mulai dengan membuat turnamen pertamamu.</p>
            </div>
        <?php else: ?>
            <div class="mt-6 space-y-3">
                <?php $__currentLoopData = $turnamen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php $pct = $t['quota'] > 0 ? min(100, round($t['participants'] / $t['quota'] * 100)) : 0; ?>
                    <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                        <div class="flex flex-col gap-4 md:flex-row md:items-center md:justify-between">
                            <div class="flex items-start gap-3">
                                <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-cream font-sora text-xs font-bold text-terracotta">
                                    <?php echo e(strtoupper(substr($t['game'], 0, 2))); ?>

                                </span>
                                <div>
                                    <p class="font-sora text-sm font-bold"><?php echo e($t['title']); ?></p>
                                    <p class="mt-0.5 text-xs text-charcoal-400"><?php echo e($t['game']); ?> &middot; <?php echo e($t['date']); ?></p>
                                </div>
                            </div>

                            <div class="flex flex-wrap items-center gap-3">
                                <span class="rounded-md px-2 py-1 text-[11px] font-semibold <?php echo e($statusStyle[$t['status']] ?? 'bg-cream text-charcoal-500'); ?>">
                                    <?php echo e($statusLabel[$t['status']] ?? $t['status']); ?>

                                </span>

                                <div class="w-32">
                                    <div class="flex items-center justify-between text-[11px]">
                                        <span class="text-charcoal-400">Peserta</span>
                                        <span class="font-semibold"><?php echo e($t['participants']); ?>/<?php echo e($t['quota']); ?></span>
                                    </div>
                                    <div class="mt-1 h-1.5 w-full overflow-hidden rounded-full bg-black/5">
                                        <div class="h-full rounded-full bg-terracotta" style="width: <?php echo e($pct); ?>%"></div>
                                    </div>
                                </div>

                                <button type="button" onclick="alert('Halaman kelola turnamen masih dalam pengembangan')"
                                    class="rounded-lg border border-black/10 px-3 py-1.5 text-xs font-semibold text-charcoal hover:bg-cream">
                                    Kelola
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\organizer\turnamen-saya.blade.php ENDPATH**/ ?>