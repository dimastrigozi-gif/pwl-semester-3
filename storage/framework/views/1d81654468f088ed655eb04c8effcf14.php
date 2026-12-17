<?php $__env->startSection('title', 'Jadwal - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-4xl px-4 py-10">
        <h1 class="font-heading text-2xl font-extrabold md:text-3xl">Jadwal Pertandingan</h1>
        <p class="mt-1 text-sm text-arena-mute">Jadwal turnamen online yang akan datang. Semua waktu dalam WIB.</p>

        <?php if(count($jadwal) === 0): ?>
            <div class="mt-6 rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-heading text-lg font-bold">Jadwal belum tersedia</p>
                <p class="mt-1 text-sm text-arena-mute">Daftar turnamen dulu untuk melihat jadwal pertandinganmu.</p>
            </div>
        <?php else: ?>
            <div class="mt-6 space-y-3">
                <?php $__currentLoopData = $jadwal; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex flex-col gap-3 rounded-xl border border-arena-line bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex items-start gap-3">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-lg bg-arena-cream text-arena-terra">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                </svg>
                            </span>
                            <div>
                                <p class="font-heading text-sm font-bold"><?php echo e($j['title']); ?></p>
                                <p class="mt-0.5 text-xs text-arena-mute"><?php echo e($j['game']); ?> &middot; <?php echo e($j['round']); ?></p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 sm:flex-col sm:items-end">
                            <span class="rounded-md bg-arena-sage/10 px-2 py-1 text-[11px] font-semibold text-[#42664A]">Online Only</span>
                            <span class="text-sm font-semibold"><?php echo e($j['date']); ?> &middot; <?php echo e($j['time']); ?> WIB</span>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/participant/tournaments/schedule.blade.php ENDPATH**/ ?>