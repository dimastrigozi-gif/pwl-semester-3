<?php $__env->startSection('title', 'Status Pembayaran — ArenaHub'); ?>
<?php $__env->startSection('description', 'Pantau status verifikasi pembayaran turnamen kamu.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-2xl px-5 py-14 md:px-8 md:py-20">
        <div class="rounded-xl border border-arena-line bg-white p-8 text-center md:p-10">
            <div class="mx-auto grid h-14 w-14 place-items-center rounded-full bg-arena-amber/10">
                <svg class="h-6 w-6 text-arena-amber" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l3.5 2M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                </svg>
            </div>
            <h1 class="mt-5 text-[1.6rem] font-semibold tracking-[-0.03em]">Menunggu Verifikasi Admin</h1>
            <p class="mx-auto mt-3 max-w-md text-[13px] leading-relaxed text-arena-mute">
                Pembayaran biaya platform sudah kami terima. Admin akan memverifikasi dalam 1×24 jam,
                lalu turnamen otomatis tayang di halaman turnamen.
            </p>

            <div class="mt-8 space-y-3 rounded-xl border border-arena-line bg-arena-cream/50 p-5 text-left">
                <div class="flex items-baseline justify-between gap-4">
                    <span class="text-[12px] text-arena-mute">Turnamen</span>
                    <span class="text-right text-[12.5px] font-medium"><?php echo e($title); ?></span>
                </div>
                <div class="flex items-baseline justify-between gap-4">
                    <span class="text-[12px] text-arena-mute">Game</span>
                    <span class="text-right text-[12.5px] font-medium"><?php echo e($gameName); ?></span>
                </div>
                <div class="flex items-baseline justify-between gap-4">
                    <span class="text-[12px] text-arena-mute">Paket</span>
                    <span class="text-right text-[12.5px] font-medium"><?php echo e($paketLabel); ?></span>
                </div>
                <div class="flex items-baseline justify-between gap-4">
                    <span class="text-[12px] text-arena-mute">Slot</span>
                    <span class="text-right text-[12.5px] font-medium"><?php echo e($quota); ?> tim</span>
                </div>
                <div class="flex items-baseline justify-between gap-4">
                    <span class="text-[12px] text-arena-mute">Biaya platform</span>
                    <span class="money text-right text-[12.5px] font-medium">Rp <?php echo e(number_format($platformFee, 0, ',', '.')); ?></span>
                </div>
            </div>

            <div class="mt-8 flex flex-col justify-center gap-2.5 sm:flex-row">
                <a href="<?php echo e(route('organizer.dashboard')); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-arena-ink px-5 py-3 text-[13.5px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90">
                    Kembali ke Dashboard
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" /></svg>
                </a>
                <a href="<?php echo e(route('organizer.turnamen-saya')); ?>" class="inline-flex items-center justify-center rounded-lg border border-arena-line px-5 py-3 text-[13.5px] font-medium transition-colors hover:border-arena-ink/25">
                    Turnamen Saya
                </a>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\organizer\status-pembayaran.blade.php ENDPATH**/ ?>