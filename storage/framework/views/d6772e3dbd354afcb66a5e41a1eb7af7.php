<?php $__env->startSection('title', 'Dashboard Penyelenggara - ArenaHub'); ?>

<?php
    $organizerStatusStyle = [
        'menunggu_verifikasi' => 'bg-amber-50 text-amber-700',
        'mencari_peserta' => 'bg-sage-50 text-sage-700',
        'berjalan' => 'bg-blue-50 text-blue-700',
        'selesai' => 'bg-charcoal/10 text-charcoal-500',
    ];
    $organizerStatusLabel = [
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
                <p class="text-sm font-medium text-terracotta">Dashboard Penyelenggara</p>
                <h1 class="mt-1 font-sora text-2xl font-extrabold md:text-3xl">Kelola Turnamenmu</h1>
                <p class="mt-1 text-sm text-charcoal-500">Pantau event, peserta, dan saldo koin dalam satu tempat.</p>
            </div>
            <a href="<?php echo e(route('organizer.buat-turnamen')); ?>" class="inline-flex items-center justify-center gap-2 rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white hover:bg-terracotta-700">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                </svg>
                Buat Turnamen
            </a>
        </div>

        <?php if(session('success')): ?>
            <div class="mt-5 rounded-lg bg-sage-50 px-4 py-3 text-sm font-medium text-sage-700"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mt-5 rounded-lg bg-terracotta-50 px-4 py-3 text-sm font-medium text-terracotta"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="mt-6 grid grid-cols-1 gap-4 lg:grid-cols-3">
            
            <div class="rounded-xl bg-charcoal p-5 text-cream shadow-sm">
                <div class="flex items-center justify-between">
                    <span class="rounded-md bg-terracotta px-2.5 py-1 text-[11px] font-bold uppercase tracking-wide text-white"><?php echo e($paket['nama']); ?></span>
                    <span class="inline-flex items-center gap-1 text-[11px] text-sage-100">
                        <span class="h-1.5 w-1.5 rounded-full bg-sage-100"></span> Aktif
                    </span>
                </div>
                <p class="mt-4 text-xs text-cream/60">Berlaku sampai</p>
                <p class="font-sora text-sm font-bold"><?php echo e($paket['aktif_sampai']); ?></p>

                <div class="mt-4 rounded-lg bg-white/10 px-3 py-2.5">
                    <p class="text-[11px] uppercase tracking-wide text-cream/60">Sisa Koin</p>
                    <p class="font-sora text-2xl font-extrabold text-white"><?php echo e(number_format($paket['koin'], 0, ',', '.')); ?></p>
                </div>
                <button type="button" onclick="alert('Top up koin masih dalam pengembangan')"
                    class="mt-3 w-full rounded-lg border border-white/25 px-3 py-2 text-xs font-semibold text-white transition hover:bg-white/10">
                    Top Up Koin
                </button>
            </div>

            
            <div class="grid grid-cols-2 gap-4 lg:col-span-2">
                <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                    <p class="font-sora text-2xl font-extrabold"><?php echo e($stats['total']); ?></p>
                    <p class="mt-1 text-xs text-charcoal-500">Total Turnamen</p>
                </div>
                <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                    <p class="font-sora text-2xl font-extrabold"><?php echo e($stats['peserta']); ?></p>
                    <p class="mt-1 text-xs text-charcoal-500">Total Peserta</p>
                </div>
                <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                    <p class="font-sora text-2xl font-extrabold"><?php echo e($stats['pendaftaran']); ?></p>
                    <p class="mt-1 text-xs text-charcoal-500">Pendaftaran Masuk</p>
                </div>
                <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                    <p class="font-sora text-2xl font-extrabold text-sage-700"><?php echo e($stats['aktif']); ?></p>
                    <p class="mt-1 text-xs text-charcoal-500">Sedang Berlangsung</p>
                </div>
                <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm sm:col-span-2">
                    <p class="font-mono text-2xl font-extrabold text-terracotta">Rp <?php echo e(number_format($stats['komisi'] ?? 0, 0, ',', '.')); ?></p>
                    <p class="mt-1 text-xs text-charcoal-500">Komisi Terkumpul</p>
                </div>
            </div>
        </div>

        
        <div class="mt-8">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="font-sora text-xl font-bold">Turnamen yang Dikelola</h2>
                <a href="<?php echo e(route('organizer.turnamen-saya')); ?>" class="text-sm font-semibold text-terracotta hover:underline">Lihat Semua</a>
            </div>

            <?php if(count($turnamen) === 0): ?>
                <div class="rounded-xl border border-dashed border-black/15 bg-white p-12 text-center text-sm text-charcoal-500">
                    Belum ada turnamen.
                </div>
            <?php else: ?>
                <div class="space-y-3">
                    <?php $__currentLoopData = $turnamen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $pct = $t['quota'] > 0 ? min(100, round($t['participants'] / $t['quota'] * 100)) : 0; ?>
                        <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <div class="flex items-center gap-2">
                                        <span class="rounded-md bg-cream px-2 py-0.5 text-[11px] font-semibold text-charcoal-500"><?php echo e($t['game']); ?></span>
                                        <span class="rounded-md px-2 py-0.5 text-[11px] font-semibold <?php echo e($organizerStatusStyle[$t['status']] ?? 'bg-cream text-charcoal-500'); ?>">
                                            <?php echo e($organizerStatusLabel[$t['status']] ?? $t['status']); ?>

                                        </span>
                                    </div>
                                    <p class="mt-2 font-sora text-sm font-bold"><?php echo e($t['title']); ?></p>
                                    <p class="mt-0.5 text-xs text-charcoal-400"><?php echo e($t['date']); ?></p>
                                </div>
                                <div class="w-full sm:w-48">
                                    <div class="flex items-center justify-between text-xs">
                                        <span class="text-charcoal-400">Peserta</span>
                                        <span class="font-semibold"><?php echo e($t['participants']); ?>/<?php echo e($t['quota']); ?></span>
                                    </div>
                                    <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-black/5">
                                        <div class="h-full rounded-full bg-terracotta" style="width: <?php echo e($pct); ?>%"></div>
                                    </div>

                                    <?php if($t['status'] === 'mencari_peserta'): ?>
                                        <?php if($t['participants'] >= $t['quota']): ?>
                                            <a href="<?php echo e(route('organizer.bracket', $t['id'])); ?>"
                                                class="mt-2 block rounded-lg bg-sage px-3 py-1.5 text-center text-xs font-semibold text-white transition hover:bg-sage-700">
                                                Acak Bracket &amp; Mulai Turnamen
                                            </a>
                                        <?php else: ?>
                                            <button type="button" disabled
                                                class="mt-2 w-full cursor-not-allowed rounded-lg bg-black/5 px-3 py-1.5 text-xs font-semibold text-charcoal-400">
                                                Menunggu Peserta Penuh
                                            </button>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\organizer\dashboard.blade.php ENDPATH**/ ?>