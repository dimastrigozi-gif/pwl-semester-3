<?php $__env->startSection('title', 'Pembayaran - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-lg px-4 py-10">
        <h1 class="font-heading text-2xl font-extrabold">Pembayaran</h1>
        <p class="mt-1 text-sm text-arena-mute">Selesaikan pembayaran untuk mengunci slot timmu.</p>

        <?php if(session('success')): ?>
            <div class="mt-4 rounded-lg bg-arena-sage/10 px-3 py-2 text-sm text-[#42664A]"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if(! $registration): ?>
            <div class="mt-5 rounded-xl border border-dashed border-black/15 bg-white p-8 text-center shadow-sm">
                <p class="font-heading text-lg font-bold">Belum ada pendaftaran</p>
                <p class="mt-1 text-sm text-arena-mute">Daftarkan tim terlebih dahulu sebelum melakukan pembayaran.</p>
                <a href="<?php echo e(route('pendaftaran', $t['id'])); ?>" class="mt-4 inline-block rounded-lg bg-arena-terra px-4 py-2 text-sm font-semibold text-white hover:bg-[#AF3A32]">
                    Daftar Tim
                </a>
            </div>
        <?php else: ?>
            <div class="mt-5 rounded-xl border border-arena-line bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between border-b border-arena-line pb-3">
                    <div>
                        <p class="text-xs text-arena-mute">Turnamen</p>
                        <p class="font-heading text-sm font-bold"><?php echo e($t['title']); ?></p>
                        <p class="mt-0.5 text-xs text-arena-mute">Tim: <?php echo e($registration->team_name); ?></p>
                    </div>
                    <span class="rounded-md bg-arena-terra/5 px-2 py-1 text-[11px] font-semibold text-arena-terra">Online Only</span>
                </div>

                <div class="mt-3 space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-arena-mute">Biaya pendaftaran</span>
                        <span class="font-mono font-semibold">Rp <?php echo e(number_format($registration->amount, 0, ',', '.')); ?></span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-arena-mute">Biaya layanan</span>
                        <span class="font-mono font-semibold">Rp 2.500</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-arena-line pt-2">
                        <span class="font-semibold">Total</span>
                        <span class="font-mono text-lg font-extrabold text-arena-terra">Rp <?php echo e(number_format($registration->amount + 2500, 0, ',', '.')); ?></span>
                    </div>
                </div>

                <form method="POST" action="<?php echo e(route('pembayaran.proses', $t['id'])); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="registration_id" value="<?php echo e($registration->id); ?>">

                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-arena-mute">Metode Pembayaran</p>
                    <div class="mt-2 space-y-2">
                        <?php $__currentLoopData = ['QRIS', 'OVO / Dana', 'Transfer Bank']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $metode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <label class="flex cursor-pointer items-center justify-between rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm hover:border-arena-ink/30">
                                <span class="font-medium"><?php echo e($metode); ?></span>
                                <input type="radio" name="metode" value="<?php echo e($metode); ?>" class="accent-[#C4453C]" <?php echo e($i === 0 ? 'checked' : ''); ?>>
                            </label>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <div class="mt-4 flex items-start gap-2 rounded-lg bg-arena-sage/10 px-3 py-2.5 text-xs leading-relaxed text-[#42664A]">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        Dana ditahan di escrow ArenaHub dan baru diteruskan ke pemenang setelah turnamen selesai.
                    </div>

                    <button type="submit" class="mt-4 w-full rounded-lg bg-arena-terra px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#AF3A32]">
                        Bayar Sekarang
                    </button>
                </form>

                <p class="mt-2 text-center text-xs text-arena-mute">Simulasi pembayaran internal. Belum terhubung payment gateway.</p>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/participant/payments/create.blade.php ENDPATH**/ ?>