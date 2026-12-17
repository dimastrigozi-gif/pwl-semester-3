<?php $__env->startSection('title', $t['title'] . ' — ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-5 py-8 md:px-8 md:py-12">
        <a href="<?php echo e(route('home')); ?>#turnamen" class="inline-flex items-center gap-1.5 text-[12px] text-arena-mute transition-colors hover:text-arena-ink">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" /></svg>
            Semua turnamen
        </a>

        
        <div class="mt-6 overflow-hidden rounded-xl bg-arena-ink text-white shadow-[0_50px_90px_-45px_rgba(44,38,34,0.65)]">
            <div class="grid gap-0 md:grid-cols-[280px_1fr]">
                <div class="relative aspect-[16/10] w-full overflow-hidden md:aspect-auto md:h-full">
                    <img src="<?php echo e($t['poster']); ?>" alt="<?php echo e($t['title']); ?>" class="h-full w-full object-cover"
                        onerror="this.onerror=null;this.src='<?php echo e(asset($t['fallback'])); ?>';">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#171310] via-transparent to-transparent md:bg-gradient-to-r"></div>
                </div>

                <div class="p-6 md:p-8">
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if($t['status'] === 'live'): ?>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-arena-terra px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-white">
                                <span class="relative flex h-1.5 w-1.5">
                                    <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-white opacity-75"></span>
                                    <span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-white"></span>
                                </span>
                                Live / Sedang Berjalan
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-arena-amber px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-[#2C2622]">
                                Promosi
                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="mt-4 font-heading text-[1.8rem] font-semibold leading-tight tracking-[-0.03em] md:text-[2.2rem]">
                        <?php echo e($t['title']); ?>

                    </h1>
                    <p class="mt-2 font-mono text-[10.5px] uppercase tracking-[0.14em] text-white/60"><?php echo e($t['category']); ?></p>

                    <div class="mt-5 flex flex-wrap items-end gap-x-10 gap-y-4 border-t border-white/10 pt-5">
                        <div>
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-white/50">Pool prize</p>
                            <p class="money mt-1 text-[17px] font-medium text-white"><?php echo e($t['pool']); ?></p>
                        </div>
                        <div>
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-white/50">Format</p>
                            <p class="mt-1 text-[13px] font-medium">Sistem gugur · upper &amp; lower</p>
                        </div>
                        <div>
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-white/50">Pemain</p>
                            <p class="mt-1 text-[13px] font-medium">Belum ada</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        
        <div class="mt-8 flex gap-2 border-b border-arena-line">
            <button type="button" data-tab="pemain"
                class="border-b-2 border-arena-terra px-4 pb-3 text-[13px] font-medium text-arena-ink transition-colors">
                Daftar Pemain
            </button>
            <button type="button" data-tab="bracket"
                class="border-b-2 border-transparent px-4 pb-3 text-[13px] font-medium text-arena-mute transition-colors hover:text-arena-ink">
                Bracket
            </button>
        </div>

        
        <div data-panel="pemain" class="mt-6">
            <div class="overflow-hidden rounded-xl border border-arena-line bg-white">
                <table class="w-full text-left">
                    <thead>
                        <tr class="border-b border-arena-line bg-arena-cream/50 font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">
                            <th class="px-4 py-3 font-medium">No</th>
                            <th class="px-4 py-3 font-medium">Nama Tim</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td colspan="3" class="px-4 py-10 text-center text-[12.5px] text-arena-mute">
                                Belum ada pemain terdaftar. Pemain akan muncul setelah pendaftaran dibuka.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div data-panel="bracket" class="mt-6 hidden">
            <div class="rounded-xl border border-arena-line bg-white p-5 md:p-6">
                <p class="eyebrow">Upper Bracket · Quarter Final</p>
                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <?php for($i = 1; $i <= 4; $i++): ?>
                        <div class="rounded-lg border border-arena-line bg-arena-cream/40 p-3">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Match <?php echo e($i); ?></p>
                            <div class="mt-2 space-y-1.5">
                                <div class="flex items-center justify-between rounded-md bg-white px-3 py-2 text-[12.5px]">
                                    <span class="text-arena-mute">TBD</span>
                                    <span class="font-mono text-[10px] text-arena-mute">VS</span>
                                </div>
                                <div class="flex items-center justify-between rounded-md bg-white px-3 py-2 text-[12.5px]">
                                    <span class="text-arena-mute">TBD</span>
                                    <span class="font-mono text-[10px] text-arena-mute">VS</span>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

                <p class="eyebrow mt-8">Lower Bracket</p>
                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <?php for($i = 1; $i <= 2; $i++): ?>
                        <div class="rounded-lg border border-arena-line bg-arena-cream/40 p-3">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Lower Match <?php echo e($i); ?></p>
                            <div class="mt-2 space-y-1.5">
                                <div class="flex items-center justify-between rounded-md bg-white px-3 py-2 text-[12.5px]">
                                    <span class="text-arena-mute">TBD</span>
                                    <span class="font-mono text-[10px] text-arena-mute">VS</span>
                                </div>
                                <div class="flex items-center justify-between rounded-md bg-white px-3 py-2 text-[12.5px]">
                                    <span class="text-arena-mute">TBD</span>
                                    <span class="font-mono text-[10px] text-arena-mute">VS</span>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>

                <div class="mt-6 rounded-lg border border-dashed border-arena-line bg-arena-cream/40 p-5 text-center">
                    <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Grand Final</p>
                    <p class="mt-2 text-[13px] font-medium text-arena-ink">TBD vs TBD</p>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-tab]'));
            var panels = Array.prototype.slice.call(document.querySelectorAll('[data-panel]'));
            if (!buttons.length) return;

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var target = btn.dataset.tab;

                    buttons.forEach(function (b) {
                        var active = b === btn;
                        b.className = active
                            ? 'border-b-2 border-arena-terra px-4 pb-3 text-[13px] font-medium text-arena-ink transition-colors'
                            : 'border-b-2 border-transparent px-4 pb-3 text-[13px] font-medium text-arena-mute transition-colors hover:text-arena-ink';
                    });

                    panels.forEach(function (panel) {
                        panel.classList.toggle('hidden', panel.dataset.panel !== target);
                    });
                });
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/public/tournaments/show.blade.php ENDPATH**/ ?>