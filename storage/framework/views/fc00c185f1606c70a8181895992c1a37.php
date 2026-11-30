<?php $__env->startSection('title', 'Status Pembayaran - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-2xl px-4 py-10">
        <div class="rounded-2xl border border-black/5 bg-white p-6 text-center shadow-sm sm:p-8">
            <span class="mx-auto grid h-20 w-20 place-items-center rounded-full bg-terracotta-50 text-terracotta">
                <svg class="h-10 w-10" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3.5 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </span>

            <h1 class="mt-5 font-sora text-2xl font-extrabold text-charcoal">Menunggu Verifikasi Admin</h1>
            <p class="mx-auto mt-3 max-w-xl text-sm leading-relaxed text-charcoal-500">
                Terima kasih! Turnamen Anda telah diajukan. Silakan selesaikan pembayaran biaya platform.
                Tim ArenaHub akan memverifikasi pembayaran Anda dalam 1x24 jam. Turnamen akan otomatis terbit
                setelah pembayaran dikonfirmasi.
            </p>

            <div class="mx-auto mt-4 flex max-w-xl items-start gap-2 rounded-lg bg-sage-50 px-3 py-2 text-left text-xs leading-relaxed text-sage-700">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                </svg>
                <span>Notifikasi telah dikirim ke Dashboard Penyelenggara dan Dashboard Admin.</span>
            </div>

            <div class="mt-6 rounded-xl border border-[#E8E0D6] bg-cream p-4 text-left">
                <p class="text-sm font-bold text-charcoal">Ringkasan Turnamen</p>
                <dl class="mt-3 space-y-2 text-sm">
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-charcoal-500">Judul</dt>
                        <dd class="text-right font-semibold text-charcoal"><?php echo e($title); ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-charcoal-500">Game</dt>
                        <dd class="text-right font-semibold text-charcoal"><?php echo e($gameName); ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <dt class="text-charcoal-500">Paket</dt>
                        <dd class="text-right font-semibold text-charcoal"><?php echo e($paketLabel); ?></dd>
                    </div>
                    <div class="flex items-start justify-between gap-3 border-t border-black/5 pt-2">
                        <dt class="text-charcoal-500">Slot Tim</dt>
                        <dd class="text-right font-semibold text-charcoal"><?php echo e($quota); ?> Tim</dd>
                    </div>
                </dl>
            </div>

            <a href="<?php echo e(route('organizer.dashboard')); ?>"
                class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700 sm:w-auto">
                Kembali ke Dashboard
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\organizer\status-pembayaran.blade.php ENDPATH**/ ?>