<?php $__env->startSection('title', 'Paket Penyelenggara — ArenaHub'); ?>
<?php $__env->startSection('description', 'Promosi Rp 500.000 atau Premium Rp 2.000.000. Bayar per turnamen, tanpa langganan.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $plans = [
            [
                'key' => 'promosi',
                'name' => 'Promosi',
                'price' => 500000,
                'tagline' => 'Tampil di spotlight dan dapat perhatian komunitas.',
                'features' => [
                    'Turnamen tayang di bagian spotlight',
                    'Poster vertikal 3:4 otomatis',
                    'Kantong escrow & verifikasi admin',
                    'Bracket otomatis upper / lower',
                    'Pool prize 8 tim Rp 1.100.000 · 16 tim Rp 1.500.000',
                ],
                'highlight' => false,
            ],
            [
                'key' => 'premium',
                'name' => 'Premium',
                'price' => 2000000,
                'tagline' => 'Untuk komunitas yang ingin tampil seperti liga resmi.',
                'features' => [
                    'Semua fitur paket Promosi',
                    'Deskripsi brosur & referensi desain khusus',
                    'Prioritas verifikasi admin',
                    'Halaman turnamen tanpa branding penyelenggara lain',
                    'Pool prize 8 tim Rp 3.000.000 · 16 tim Rp 5.000.000',
                ],
                'highlight' => true,
            ],
        ];
    ?>

    <div class="mx-auto max-w-5xl px-5 md:px-8">
        <section class="pt-14 text-center md:pt-20">
            <p class="eyebrow">Paket Penyelenggara</p>
            <h1 class="mx-auto mt-4 max-w-2xl text-[2.3rem] font-semibold leading-[1.05] tracking-[-0.035em] md:text-[3rem]">
                Bayar per turnamen. Tanpa langganan, tanpa koin.
            </h1>
            <p class="mx-auto mt-5 max-w-lg text-[14px] leading-relaxed text-arena-mute">
                Biaya platform dibayar di awal, sekali per turnamen. Uang pendaftaran peserta tetap utuh
                100% di kantong escrow untuk hadiah.
            </p>
        </section>

        <section class="mt-12 grid gap-4 md:grid-cols-2">
            <?php $__currentLoopData = $plans; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $plan): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="<?php echo e($plan['highlight'] ? 'relative flex flex-col rounded-xl bg-arena-ink p-7 text-arena-cream md:p-8' : 'relative flex flex-col rounded-xl border border-arena-line bg-white p-7 md:p-8'); ?>">
                    <?php if($plan['highlight']): ?>
                        <span class="absolute right-6 top-6 inline-flex items-center gap-1.5 rounded-full bg-arena-terra px-2.5 py-1 font-mono text-[9px] uppercase tracking-[0.14em] text-white">
                            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m12 3 1.9 5.8H20l-4.9 3.6 1.9 5.8L12 14.6l-5 3.6 1.9-5.8L4 8.8h6.1L12 3Z" /></svg>
                            Populer
                        </span>
                    <?php endif; ?>

                    <p class="<?php echo e($plan['highlight'] ? 'font-mono text-[10px] uppercase tracking-[0.2em] text-arena-cream/50' : 'font-mono text-[10px] uppercase tracking-[0.2em] text-arena-mute'); ?>"><?php echo e($plan['name']); ?></p>
                    <p class="money mt-4 text-[2rem] font-medium leading-none">Rp <?php echo e(number_format($plan['price'], 0, ',', '.')); ?></p>
                    <p class="<?php echo e($plan['highlight'] ? 'mt-3 text-[13px] leading-relaxed text-arena-cream/60' : 'mt-3 text-[13px] leading-relaxed text-arena-mute'); ?>"><?php echo e($plan['tagline']); ?></p>

                    <ul class="mt-6 flex-1 space-y-3">
                        <?php $__currentLoopData = $plan['features']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li class="flex gap-2.5">
                                <svg class="<?php echo e($plan['highlight'] ? 'mt-0.5 h-4 w-4 shrink-0 text-arena-sage' : 'mt-0.5 h-4 w-4 shrink-0 text-arena-terra'); ?>" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" /></svg>
                                <span class="<?php echo e($plan['highlight'] ? 'text-[12.5px] leading-relaxed text-arena-cream/80' : 'text-[12.5px] leading-relaxed text-arena-ink/75'); ?>"><?php echo e($feature); ?></span>
                            </li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>

                    <a href="<?php echo e(route('organizer.buat-turnamen', ['paket' => $plan['key']])); ?>"
                        class="<?php echo e($plan['highlight'] ? 'mt-7 inline-flex items-center justify-center rounded-lg bg-arena-cream px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-colors hover:bg-white' : 'mt-7 inline-flex items-center justify-center rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]'); ?>">
                        Pilih <?php echo e($plan['name']); ?>

                    </a>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

        <section class="mt-10 rounded-xl border border-arena-line bg-white p-6 md:p-8">
            <p class="eyebrow">Jalur reguler</p>
            <div class="mt-4 flex flex-col justify-between gap-4 md:flex-row md:items-center">
                <div>
                    <p class="text-[15px] font-medium">Reguler · Rp 50.000 per turnamen</p>
                    <p class="mt-1.5 max-w-lg text-[12.5px] leading-relaxed text-arena-mute">
                        Tetap bisa menggelar turnamen tanpa biaya promosi. Tidak tampil di spotlight, tapi
                        escrow, verifikasi admin, dan bracket otomatis tetap berjalan. Pool prize 8 tim Rp
                        250.000 · 16 tim Rp 330.000.
                    </p>
                </div>
                <a href="<?php echo e(route('organizer.buat-turnamen')); ?>" class="inline-flex shrink-0 items-center justify-center rounded-lg border border-arena-ink/15 px-5 py-3 text-[13px] font-medium transition-colors hover:border-arena-ink/35">
                    Mulai Reguler
                </a>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/public/paket-penyelenggara.blade.php ENDPATH**/ ?>