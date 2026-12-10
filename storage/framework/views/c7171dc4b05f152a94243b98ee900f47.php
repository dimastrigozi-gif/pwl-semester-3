<?php $__env->startSection('title', 'Dashboard Peserta — ArenaHub'); ?>
<?php $__env->startSection('description', 'Turnamen yang kamu ikuti, status pembayaran, e-wallet, dan akses bracket.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $games = [
            'MLBB' => ['short' => 'ML', 'accent' => '#C4453C'],
            'VALORANT' => ['short' => 'VAL', 'accent' => '#6B8F71'],
            'EFOOTBALL' => ['short' => 'EFB', 'accent' => '#C99A3C'],
        ];
        $entries = $data['turnamen'] ?? [];
        $joined = count($entries);
        $spent = array_sum(array_column($entries, 'price'));
        $wallet = $data['ewallet']['nomor'] ?? $data['profil']['email'];
        $firstName = explode(' ', trim($data['profil']['nama']))[0];
    ?>

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Dashboard Peserta</p>
                <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">Halo, <?php echo e($firstName); ?></h1>
                <p class="mt-2 text-[13px] text-arena-mute"><?php echo e($joined); ?> turnamen diikuti · total biaya Rp <?php echo e(number_format($spent, 0, ',', '.')); ?></p>
            </div>
            <a href="<?php echo e(route('daftar-turnamen')); ?>" class="inline-flex items-center gap-2 rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22M18 2H6v7a6 6 0 0 0 12 0V2Z" /></svg>
                Cari Turnamen
            </a>
        </div>

        <div class="mt-8 grid gap-3.5 sm:grid-cols-3">
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Turnamen diikuti</p>
                <p class="money mt-2 text-[1.35rem] font-medium"><?php echo e($joined); ?> turnamen</p>
            </div>
            <div class="rounded-xl border border-arena-sage/30 bg-arena-sage/10 p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total biaya pendaftaran</p>
                <p class="money mt-2 text-[1.35rem] font-medium">Rp <?php echo e(number_format($spent, 0, ',', '.')); ?></p>
            </div>
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <div class="flex items-center gap-1.5 text-arena-mute">
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12V7H5a2 2 0 0 1 0-4h14v4M3 5v14a2 2 0 0 0 2 2h16v-5M18 12a2 2 0 0 0 0 4h4v-4Z" /></svg>
                    <p class="font-mono text-[9.5px] uppercase tracking-[0.16em]">E-wallet terdaftar</p>
                </div>
                <p class="mt-2 truncate text-[13.5px] font-medium"><?php echo e($wallet); ?></p>
            </div>
        </div>

        <div class="mt-8 space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $entries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $entry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $game = $games[$entry['game']] ?? ['short' => 'AH', 'accent' => '#7A7068'];
                    $canSeeBracket = in_array($entry['tournament_status'], ['berjalan', 'selesai'], true);
                ?>
                <div class="rounded-xl border border-arena-line bg-white p-5 transition-colors hover:border-arena-ink/15">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3.5">
                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-lg font-mono text-[11px] font-semibold"
                                style="background-color: <?php echo e($game['accent']); ?>14; color: <?php echo e($game['accent']); ?>;">
                                <?php echo e($game['short']); ?>

                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-[14.5px] font-medium"><?php echo e($entry['title']); ?></h2>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $entry['tournament_status'] ?? 'upcoming']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($entry['tournament_status'] ?? 'upcoming')]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                                </div>
                                <p class="mt-1 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
                                    Tim <?php echo e($entry['team_name'] ?: '—'); ?> · <?php echo e($entry['status']); ?> · <?php echo e($entry['date']); ?>

                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Biaya pendaftaran</p>
                            <p class="money text-[14px] font-medium"><?php echo e($entry['price'] > 0 ? 'Rp ' . number_format($entry['price'], 0, ',', '.') : 'Gratis'); ?></p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 border-t border-arena-line pt-4">
                        <p class="text-[12px] text-arena-mute">Pembayaran <span class="font-medium text-[#42664A]">Lunas · dana di escrow</span></p>
                        <p class="text-[12px] text-arena-mute">E-wallet <span class="font-medium text-arena-ink"><?php echo e($entry['contact'] ?: $wallet); ?></span></p>
                        <div class="ml-auto flex flex-wrap items-center gap-2">
                            <?php if($canSeeBracket): ?>
                                <a href="<?php echo e(route('organizer.bracket', $entry['tournament_id'])); ?>" class="inline-flex items-center gap-1.5 rounded-lg bg-arena-ink px-3.5 py-2 text-[12px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90">Lihat Bracket</a>
                            <?php endif; ?>
                            <a href="<?php echo e(route('detail-turnamen', $entry['tournament_id'])); ?>" class="inline-flex items-center gap-1.5 rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25">
                                Detail Turnamen
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" /></svg>
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center">
                    <p class="text-[14px] font-medium">Kamu belum mengikuti turnamen</p>
                    <p class="mx-auto mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-arena-mute">Pilih turnamen yang sedang mencari peserta, daftarkan tim, dan pantau bracket-nya di sini.</p>
                    <a href="<?php echo e(route('daftar-turnamen')); ?>" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream">Daftar Turnamen</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\peserta\dashboard.blade.php ENDPATH**/ ?>