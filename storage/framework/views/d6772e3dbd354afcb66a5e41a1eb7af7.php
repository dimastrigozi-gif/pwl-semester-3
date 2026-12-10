<?php $__env->startSection('title', 'Dashboard Penyelenggara — ArenaHub'); ?>
<?php $__env->startSection('description', 'Kelola turnamen, pantau kuota, dan acak bracket.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $games = [
            'Mobile Legends' => ['short' => 'ML', 'accent' => '#C4453C'],
            'Valorant' => ['short' => 'VAL', 'accent' => '#6B8F71'],
            'eFootball' => ['short' => 'EFB', 'accent' => '#C99A3C'],
        ];
        $totalPrize = array_sum(array_column($turnamen, 'pool_prize'));
        $escrow = array_sum(array_map(fn ($t) => $t['status'] !== 'selesai' ? (int) $t['pool_prize'] : 0, $turnamen));
        $teams = array_sum(array_column($turnamen, 'participants'));
        $finished = array_values(array_filter($turnamen, fn ($t) => $t['status'] === 'selesai'));
        $authName = auth()->user()?->name ?? (session('user')['name'] ?? 'Penyelenggara');
        $firstName = explode(' ', trim($authName))[0];
    ?>

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Dashboard Penyelenggara</p>
                <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">Halo, <?php echo e($firstName); ?></h1>
                <p class="mt-2 text-[13px] text-arena-mute"><?php echo e(count($turnamen)); ?> turnamen digelar · <?php echo e($teams); ?> tim terdaftar</p>
            </div>
            <div class="flex gap-2">
                <a href="<?php echo e(route('organizer.dashboard')); ?>" class="rounded-lg border border-arena-line bg-white px-4 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25">Muat ulang</a>
                <a href="<?php echo e(route('organizer.buat-turnamen')); ?>" class="inline-flex items-center gap-2 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Buat Turnamen
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-3.5 sm:grid-cols-3">
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total pool prize</p>
                <p class="money mt-2 text-[1.35rem] font-medium">Rp <?php echo e(number_format($totalPrize, 0, ',', '.')); ?></p>
            </div>
            <div class="rounded-xl border border-arena-sage/30 bg-arena-sage/10 p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Dana di escrow</p>
                <p class="money mt-2 text-[1.35rem] font-medium">Rp <?php echo e(number_format($escrow, 0, ',', '.')); ?></p>
            </div>
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Tim terdaftar</p>
                <p class="money mt-2 text-[1.35rem] font-medium"><?php echo e($teams); ?> tim</p>
            </div>
        </div>

        <div class="mt-6 rounded-xl border border-arena-line bg-white p-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow">Pendapatan komisi</p>
                    <p class="mt-1.5 text-[12px] text-arena-mute">Komisi bersih dari turnamen yang sudah selesai.</p>
                </div>
                <p class="money text-[1.5rem] font-medium">Rp <?php echo e(number_format($stats['komisi'] ?? 0, 0, ',', '.')); ?></p>
            </div>
            <?php if(count($finished) === 0): ?>
                <p class="mt-4 border-t border-arena-line pt-4 text-[12px] text-arena-mute">Belum ada turnamen selesai. Komisi dicairkan setelah juara 1 ditetapkan.</p>
            <?php else: ?>
                <div class="mt-4 divide-y divide-arena-line border-t border-arena-line">
                    <?php $__currentLoopData = $finished; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <span class="truncate text-[12.5px]"><?php echo e($t['title']); ?></span>
                            <span class="money shrink-0 text-[12.5px]">Rp <?php echo e(number_format($t['pool_prize'], 0, ',', '.')); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-6"><?php if (isset($component)) { $__componentOriginal1b66ba7a163b2f262955dedcd40747e2 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal1b66ba7a163b2f262955dedcd40747e2 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.dashboard-nav','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('dashboard-nav'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal1b66ba7a163b2f262955dedcd40747e2)): ?>
<?php $attributes = $__attributesOriginal1b66ba7a163b2f262955dedcd40747e2; ?>
<?php unset($__attributesOriginal1b66ba7a163b2f262955dedcd40747e2); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal1b66ba7a163b2f262955dedcd40747e2)): ?>
<?php $component = $__componentOriginal1b66ba7a163b2f262955dedcd40747e2; ?>
<?php unset($__componentOriginal1b66ba7a163b2f262955dedcd40747e2); ?>
<?php endif; ?></div>

        <div class="mt-8 space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $turnamen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $game = $games[$t['game']] ?? ['short' => 'AH', 'accent' => '#7A7068'];
                    $full = (int) $t['participants'] >= (int) $t['quota'];
                ?>
                <div class="rounded-xl border border-arena-line bg-white p-5 transition-colors hover:border-arena-ink/15">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3.5">
                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-lg font-mono text-[11px] font-semibold"
                                style="background-color: <?php echo e($game['accent']); ?>14; color: <?php echo e($game['accent']); ?>;"><?php echo e($game['short']); ?></div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-[14.5px] font-medium"><?php echo e($t['title']); ?></h2>
                                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $t['status']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t['status'])]); ?>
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
                                    <?php echo e($t['game']); ?> · <?php echo e($t['participants']); ?>/<?php echo e($t['quota']); ?> tim · <?php echo e($t['date']); ?> · <?php echo e(ucfirst($t['package'])); ?>

                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Pool prize</p>
                            <p class="money text-[14px] font-medium">Rp <?php echo e(number_format($t['pool_prize'], 0, ',', '.')); ?></p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-arena-line pt-4">
                        <?php if($t['status'] === 'menunggu_verifikasi'): ?>
                            <p class="mr-auto text-[12px] text-arena-mute">Menunggu verifikasi admin. Turnamen tayang setelah pembayaran diverifikasi.</p>
                        <?php elseif($t['status'] === 'mencari_peserta'): ?>
                            <p class="mr-auto text-[12px] text-arena-mute"><?php echo e($full ? 'Kuota penuh. Bracket siap diacak.' : 'Menunggu '.((int) $t['quota'] - (int) $t['participants']).' tim lagi.'); ?></p>
                        <?php elseif($t['status'] === 'berjalan'): ?>
                            <p class="mr-auto text-[12px] text-arena-mute">Turnamen berjalan. Isi room ID untuk setiap match.</p>
                        <?php else: ?>
                            <p class="mr-auto text-[12px] text-arena-mute">Turnamen selesai. Hadiah sudah dicairkan admin.</p>
                        <?php endif; ?>

                        <?php if($t['status'] !== 'menunggu_verifikasi'): ?>
                            <a href="<?php echo e(route('organizer.bracket', $t['id'])); ?>" class="<?php echo e($t['status'] === 'mencari_peserta' && $full ? 'inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-3.5 py-2 text-[12px] font-medium text-white transition-colors hover:bg-[#AF3A32]' : 'inline-flex items-center gap-1.5 rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25'); ?>">
                                <?php echo e($t['status'] === 'mencari_peserta' && $full ? 'Acak Bracket & Mulai Turnamen' : 'Buka Bracket'); ?>

                            </a>
                        <?php endif; ?>

                        <a href="<?php echo e(route('detail-turnamen', $t['id'])); ?>" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-[12px] font-medium text-arena-ink/70 transition-colors hover:bg-arena-cream hover:text-arena-ink">
                            Lihat Detail
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" /></svg>
                        </a>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center">
                    <p class="text-[14px] font-medium">Belum ada turnamen yang dibuat</p>
                    <p class="mx-auto mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-arena-mute">Mulai dari paket reguler gratis biaya promosi, atau pilih Promosi agar turnamen tampil di spotlight.</p>
                    <a href="<?php echo e(route('organizer.buat-turnamen')); ?>" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream">Buat Turnamen Baru</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\organizer\dashboard.blade.php ENDPATH**/ ?>