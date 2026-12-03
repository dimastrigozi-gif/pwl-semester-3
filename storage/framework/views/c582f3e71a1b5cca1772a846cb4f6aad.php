<?php $__env->startSection('title', 'Dashboard Admin — ArenaHub'); ?>
<?php $__env->startSection('description', 'Verifikasi turnamen dan pantau kantong escrow.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $games = [
            'Mobile Legends' => ['short' => 'ML', 'accent' => '#C4453C'],
            'Valorant' => ['short' => 'VAL', 'accent' => '#6B8F71'],
            'eFootball' => ['short' => 'EFB', 'accent' => '#C99A3C'],
        ];
        $tournaments = $data['turnamen'] ?? [];
        $pending = count(array_filter($tournaments, fn ($t) => $t['status'] === 'menunggu_verifikasi'));
        $teams = array_sum(array_column($tournaments, 'participants'));
        $escrow = $data['saldo_escrow'] ?? 0;
        $filters = [
            'semua' => 'Semua',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'mencari_peserta' => 'Mencari Peserta',
            'berjalan' => 'Berjalan',
            'selesai' => 'Selesai',
        ];
    ?>

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Dashboard Admin</p>
                <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">Verifikasi & escrow</h1>
                <p class="mt-2 text-[13px] text-arena-mute"><?php echo e($pending); ?> menunggu verifikasi · <?php echo e(count($tournaments)); ?> turnamen terdaftar</p>
            </div>
        </div>

        <div class="mt-8"><?php if (isset($component)) { $__componentOriginal1b66ba7a163b2f262955dedcd40747e2 = $component; } ?>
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

        <div class="mt-6 grid gap-3.5 sm:grid-cols-3">
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total turnamen dikelola</p>
                <p class="money mt-2 text-[1.35rem] font-medium"><?php echo e(count($tournaments)); ?> turnamen</p>
            </div>
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total tim pendaftar</p>
                <p class="money mt-2 text-[1.35rem] font-medium"><?php echo e($teams); ?> tim</p>
            </div>
            <div class="rounded-xl border border-arena-sage/30 bg-arena-sage/10 p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total dana escrow disimpan</p>
                <p class="money mt-2 text-[1.35rem] font-medium">Rp <?php echo e(number_format($escrow, 0, ',', '.')); ?></p>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" data-admin-filter="<?php echo e($key); ?>"
                    class="<?php echo e($key === 'semua' ? 'rounded-full bg-arena-ink px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-cream' : 'rounded-full border border-arena-line bg-white px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-ink/60 transition-colors hover:border-arena-ink/25'); ?>">
                    <?php echo e($label); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <div class="mt-5 space-y-3">
            <?php $__empty_1 = true; $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $game = $games[$t['game']] ?? ['short' => 'AH', 'accent' => '#7A7068'];
                ?>
                <div data-admin-row data-status="<?php echo e($t['status']); ?>" class="rounded-xl border border-arena-line bg-white p-5">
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
                                    ArenaHub · <?php echo e(ucfirst($t['package'])); ?> · <?php echo e($t['participants']); ?>/<?php echo e($t['quota']); ?> tim · <?php echo e($t['created_at']); ?>

                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Biaya platform</p>
                                <p class="money text-[13px] font-medium">Rp <?php echo e(number_format($t['platform_fee'], 0, ',', '.')); ?></p>
                            </div>
                            <?php if($t['status'] === 'menunggu_verifikasi'): ?>
                                <form method="POST" action="<?php echo e(route('admin.verifikasi-turnamen', $t['id'])); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-3.5 py-2 text-[12px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                        Verifikasi &amp; Terbitkan
                                    </button>
                                </form>
                            <?php else: ?>
                                <a href="<?php echo e(route('detail-turnamen', $t['id'])); ?>" class="inline-flex rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25">Lihat</a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <div class="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center text-[13px] text-arena-mute">Tidak ada turnamen pada filter ini.</div>
            <?php endif; ?>
            <div id="admin-empty" class="hidden rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center text-[13px] text-arena-mute">Tidak ada turnamen pada filter ini.</div>
        </div>

        <div class="mt-10 rounded-xl border border-arena-line bg-white p-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow">Pencairan hadiah</p>
                    <p class="mt-1.5 text-[12px] text-arena-mute">Antrean: <?php echo e($data['antrean_pencairan'] ?? 0); ?> · bulan ini Rp <?php echo e(number_format($data['pencairan_bulan_ini'] ?? 0, 0, ',', '.')); ?></p>
                </div>
                <p class="money text-[1.4rem] font-medium">Rp <?php echo e(number_format($data['komisi_platform'] ?? 0, 0, ',', '.')); ?></p>
            </div>
            <div class="mt-4 space-y-2">
                <?php $__empty_1 = true; $__currentLoopData = $data['pencairan'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $p): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-arena-line px-4 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-[12.5px] font-medium"><?php echo e($p['turnamen']); ?></p>
                            <p class="truncate text-[11px] text-arena-mute"><?php echo e($p['pemenang']); ?> · <?php echo e($p['tanggal']); ?></p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="money text-[12.5px]">Rp <?php echo e(number_format($p['jumlah'], 0, ',', '.')); ?></span>
                            <?php if($p['status'] !== 'Dibayar'): ?>
                                <form method="POST" action="<?php echo e(route('admin.cairkan-pencairan', $p['id'])); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="rounded-lg bg-arena-ink px-3 py-1.5 text-[11.5px] font-medium text-arena-cream">Cairkan</button>
                                </form>
                            <?php else: ?>
                                <span class="rounded-full bg-arena-sage/10 px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.12em] text-[#42664A]">Dibayar</span>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="rounded-lg border border-dashed border-arena-line p-4 text-center text-[12px] text-arena-mute">Belum ada antrean pencairan.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-admin-filter]'));
            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-admin-row]'));
            var empty = document.getElementById('admin-empty');
            if (!buttons.length) return;

            function setActive(target) {
                buttons.forEach(function (btn) {
                    var active = btn === target;
                    btn.className = active
                        ? 'rounded-full bg-arena-ink px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-cream'
                        : 'rounded-full border border-arena-line bg-white px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-ink/60 transition-colors hover:border-arena-ink/25';
                });
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var filter = btn.dataset.adminFilter;
                    var visible = 0;
                    rows.forEach(function (row) {
                        var show = filter === 'semua' || row.dataset.status === filter;
                        row.classList.toggle('hidden', !show);
                        if (show) visible++;
                    });
                    if (empty) empty.classList.toggle('hidden', visible !== 0);
                    setActive(btn);
                });
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\admin\dashboard.blade.php ENDPATH**/ ?>