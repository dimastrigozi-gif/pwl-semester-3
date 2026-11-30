<?php $__env->startSection('title', $t['title'] . ' - ArenaHub'); ?>

<?php
    $gradients = [
        'mlbb' => 'from-[#C4453C] to-[#7A2A24]',
        'valorant' => 'from-[#2C2622] to-[#4C4039]',
        'efootball' => 'from-[#6B8F71] to-[#3F5A45]',
    ];
    $gradient = $gradients[$t['game_id']] ?? $gradients['mlbb'];
    $percent = $t['quota'] > 0 ? min(100, round($t['participants'] / $t['quota'] * 100)) : 0;
    $selesai = $t['status'] === 'selesai';
?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-4 py-8">
        <a href="<?php echo e(route('cari-turnamen')); ?>" class="inline-flex items-center gap-1.5 text-sm text-charcoal-500 hover:text-terracotta">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke Turnamen
        </a>

        <div class="mt-4 grid grid-cols-1 gap-6 lg:grid-cols-3">
            
            <div class="space-y-6 lg:col-span-2">
                <div class="overflow-hidden rounded-xl border border-black/5 bg-white shadow-sm">
                    <div class="relative h-44 bg-gradient-to-br <?php echo e($gradient); ?>">
                        <div class="absolute inset-0 opacity-25"
                            style="background-image: radial-gradient(circle at 20% 25%, #fff 0, transparent 35%), radial-gradient(circle at 80% 80%, #fff 0, transparent 32%);"></div>

                        <span class="absolute left-4 top-4 inline-flex items-center gap-1.5 rounded-md bg-black/25 px-2.5 py-1 text-[11px] font-semibold uppercase tracking-wide text-white backdrop-blur">
                            <span class="h-1.5 w-1.5 rounded-full bg-sage-100"></span> Online Only
                        </span>

                        <span class="absolute right-4 top-4 rounded-md bg-white/90 px-2.5 py-1 text-xs font-semibold text-charcoal">
                            <?php echo e($t['game']); ?>

                        </span>

                        <span class="absolute bottom-4 left-5 font-sora text-4xl font-extrabold tracking-tight text-white/90">
                            <?php echo e(strtoupper(substr($t['game'], 0, 3))); ?>

                        </span>

                        <span class="absolute bottom-4 right-4 rounded-md px-2.5 py-1 text-[11px] font-semibold <?php echo e($selesai ? 'bg-sage text-white' : 'bg-white/90 text-charcoal'); ?>">
                            <?php echo e($t['status_label']); ?>

                        </span>
                    </div>

                    <div class="p-5 md:p-6">
                        <h1 class="font-sora text-2xl font-extrabold leading-tight md:text-3xl"><?php echo e($t['title']); ?></h1>

                        <div class="mt-5 grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div class="flex items-center gap-3 rounded-lg bg-cream px-3 py-2.5">
                                <span class="grid h-8 w-8 place-items-center rounded-md bg-white text-terracotta">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-charcoal-400">Tanggal</p>
                                    <p class="text-sm font-semibold"><?php echo e($t['date_label']); ?></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 rounded-lg bg-cream px-3 py-2.5">
                                <span class="grid h-8 w-8 place-items-center rounded-md bg-white text-sage-700">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-charcoal-400">Waktu</p>
                                    <p class="text-sm font-semibold"><?php echo e($t['time']); ?> WIB</p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 rounded-lg bg-cream px-3 py-2.5">
                                <span class="grid h-8 w-8 place-items-center rounded-md bg-white text-charcoal">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-charcoal-400">Lokasi</p>
                                    <p class="text-sm font-semibold"><?php echo e($t['location']); ?></p>
                                </div>
                            </div>

                            <div class="flex items-center gap-3 rounded-lg bg-cream px-3 py-2.5">
                                <span class="grid h-8 w-8 place-items-center rounded-md bg-white text-terracotta">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                                    </svg>
                                </span>
                                <div>
                                    <p class="text-xs text-charcoal-400">Peserta</p>
                                    <p class="text-sm font-semibold"><?php echo e($t['participants']); ?>/<?php echo e($t['quota']); ?> tim</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-5">
                            <div class="flex items-center justify-between text-xs text-charcoal-500">
                                <span>Kuota terisi</span>
                                <span class="font-semibold"><?php echo e($percent); ?>%</span>
                            </div>
                            <div class="mt-1.5 h-2 w-full overflow-hidden rounded-full bg-black/5">
                                <div class="h-full rounded-full bg-terracotta" style="width: <?php echo e($percent); ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="font-sora text-lg font-bold">Deskripsi</h2>
                    <p class="mt-2 text-sm leading-relaxed text-charcoal-500"><?php echo e($t['description']); ?></p>
                </div>

                <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm md:p-6">
                    <h2 class="font-sora text-lg font-bold">Peraturan</h2>
                    <ul class="mt-3 space-y-2">
                        <?php $__currentLoopData = $t['rules']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rule): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex items-start gap-2 text-sm text-charcoal-500">
                                <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-sage"></span>
                                <?php echo e($rule); ?>

                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            </div>

            
            <aside class="space-y-6">
                <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-charcoal-400">Biaya Pendaftaran</p>
                    <p class="mt-1 font-sora text-3xl font-extrabold text-charcoal">
                        <?php echo e($t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis'); ?>

                    </p>

                    <div class="mt-3 flex items-center justify-between rounded-lg bg-terracotta-50 px-3 py-2">
                        <span class="text-xs font-medium text-terracotta">Total Hadiah</span>
                        <span class="font-sora text-sm font-bold text-terracotta">Rp <?php echo e(number_format($t['prize_pool'], 0, ',', '.')); ?></span>
                    </div>

                    <a href="<?php echo e(route('pendaftaran', $t['id'])); ?>"
                        class="mt-4 flex w-full items-center justify-center rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                        Daftar Sekarang
                    </a>
                    <a href="<?php echo e(route('jadwal')); ?>"
                        class="mt-2 flex w-full items-center justify-center rounded-lg border border-black/10 bg-white px-4 py-2.5 text-sm font-semibold text-charcoal transition hover:bg-cream">
                        Lihat Jadwal
                    </a>

                    <p class="mt-3 flex items-center justify-center gap-1.5 text-xs text-charcoal-400">
                        <svg class="h-3.5 w-3.5 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Pembayaran aman lewat escrow
                    </p>
                </div>

                
                <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                    <div class="flex items-center gap-2">
                        <span class="grid h-9 w-9 place-items-center rounded-lg bg-sage-50 text-sage-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                            </svg>
                        </span>
                        <div>
                            <h2 class="font-sora text-sm font-bold uppercase tracking-wide">Rencana Pembagian Hadiah</h2>
                            <p class="text-xs text-charcoal-400">Dana dikunci di wadah escrow</p>
                        </div>
                    </div>

                    <div class="mt-4 rounded-lg bg-charcoal px-3 py-2.5 text-center">
                        <p class="text-[11px] uppercase tracking-wide text-cream/60">Total Hadiah</p>
                        <p class="font-sora text-xl font-extrabold text-white">Rp <?php echo e(number_format($t['prize_pool'], 0, ',', '.')); ?></p>
                    </div>

                    <div class="mt-3 divide-y divide-black/5">
                        <?php $__currentLoopData = $t['prizes']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prize): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-start justify-between gap-3 py-2.5">
                                <div>
                                    <p class="text-sm font-semibold"><?php echo e($prize['label']); ?></p>
                                    <p class="text-xs text-charcoal-400"><?php echo e($prize['percent']); ?>% dari total</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-terracotta">Rp <?php echo e(number_format($prize['amount'], 0, ',', '.')); ?></p>

                                    <?php if($selesai && $prize['winner']): ?>
                                        <p class="mt-0.5 inline-flex items-center gap-1 text-[11px] font-medium text-sage-700">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                                            </svg>
                                            <?php echo e($prize['winner']); ?>

                                        </p>
                                    <?php else: ?>
                                        <p class="mt-0.5 inline-flex items-center gap-1 text-[11px] text-charcoal-400">
                                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                            </svg>
                                            Tersembunyi
                                        </p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    <p class="mt-3 rounded-lg bg-cream px-3 py-2 text-[11px] leading-relaxed text-charcoal-500">
                        Nama pemenang hanya ditampilkan setelah turnamen dinyatakan selesai. Dana escrow dicairkan otomatis sesuai rincian di atas.
                    </p>
                </div>
            </aside>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\detail-turnamen.blade.php ENDPATH**/ ?>