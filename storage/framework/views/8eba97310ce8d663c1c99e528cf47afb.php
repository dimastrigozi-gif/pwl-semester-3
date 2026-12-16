<?php $__env->startSection('title', 'Kelola Turnamen — ArenaHub'); ?>
<?php $__env->startSection('description', 'Kelola dan pantau seluruh turnamen ArenaHub.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $tabs = [
            ['key' => 'semua', 'label' => 'Semua'],
            ['key' => 'menunggu', 'label' => 'Menunggu'],
            ['key' => 'mencari_peserta', 'label' => 'Mencari Peserta'],
            ['key' => 'berjalan', 'label' => 'Berjalan'],
            ['key' => 'dana_siap', 'label' => 'Dana Siap'],
            ['key' => 'selesai', 'label' => 'Selesai'],
        ];

        $tournaments = [
            [
                'id' => 1,
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'badge' => 'PREMIUM',
                'badge_class' => 'bg-slate-100 text-slate-500',
                'filter' => 'mencari_peserta',
                'border' => 'border-l-green-500',
                'subtitle' => null,
                'info' => 'Online · 15/16 tim · Sabtu, 20 Desember 2026',
                'footer_type' => 'open',
                'remaining' => 'SISA 1 SLOT',
                'pool' => 'Rp 5.000.000',
            ],
            [
                'id' => 2,
                'title' => 'MLBB Legends Cup — Premium 8 Team',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'badge' => 'PREMIUM',
                'badge_class' => 'bg-slate-100 text-slate-500',
                'filter' => 'berjalan',
                'border' => 'border-l-red-500',
                'subtitle' => 'Sedang berjalan di: Round 2 (Semifinal)',
                'info' => 'Online · 8/8 tim · Minggu, 21 Desember 2026',
                'footer_type' => 'live',
                'remaining' => null,
                'pool' => 'Rp 3.000.000',
            ],
            [
                'id' => 3,
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'mark' => 'EFB',
                'mark_class' => 'bg-amber-50 text-amber-700',
                'badge' => 'PROMOSI',
                'badge_class' => 'bg-amber-50 text-amber-700',
                'filter' => 'mencari_peserta',
                'border' => 'border-l-green-500',
                'subtitle' => null,
                'info' => 'Online · 15/16 tim · Sabtu, 27 Desember 2026',
                'footer_type' => 'open',
                'remaining' => 'SISA 1 SLOT',
                'pool' => 'Rp 1.500.000',
            ],
            [
                'id' => 4,
                'title' => 'TURNAMEN MLBB POLIWANGI CUP',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'badge' => 'PROMOSI',
                'badge_class' => 'bg-amber-50 text-amber-700',
                'filter' => 'mencari_peserta',
                'border' => 'border-l-green-500',
                'subtitle' => null,
                'info' => 'Online · 4/8 tim · Minggu, 28 Desember 2026',
                'footer_type' => 'open',
                'remaining' => null,
                'pool' => 'Rp 1.100.000',
            ],
            [
                'id' => 5,
                'title' => 'Turnamen Reguler 16 Tim',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'badge' => 'REGULER',
                'badge_class' => 'bg-slate-100 text-slate-500',
                'filter' => 'berjalan',
                'border' => 'border-l-red-500',
                'subtitle' => 'Sedang berjalan di: Round 2 (Semifinal)',
                'info' => 'Online · 16/16 tim · Sabtu, 3 Januari 2027',
                'footer_type' => 'live',
                'remaining' => null,
                'pool' => 'Rp 330.000',
            ],
            [
                'id' => 6,
                'title' => 'Turnamen Reguler 8 Tim',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'badge' => 'REGULER',
                'badge_class' => 'bg-slate-100 text-slate-500',
                'filter' => 'dana_siap',
                'border' => 'border-l-slate-300',
                'subtitle' => null,
                'info' => 'Online · 8/8 tim · Minggu, 4 Januari 2027',
                'footer_type' => 'done',
                'remaining' => null,
                'pool' => 'Rp 250.000',
            ],
        ];
    ?>

    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola Turnamen</h1>
            <p class="mt-1 text-xs text-gray-500">Pantau status, peserta, dan pool prize seluruh turnamen ArenaHub.</p>
        </div>
    </div>

    
    <div class="mb-5 flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter status turnamen">
        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <button type="button"
                    data-filter-tab="<?php echo e($tab['key']); ?>"
                    role="tab"
                    aria-selected="<?php echo e($loop->first ? 'true' : 'false'); ?>"
                    class="rounded-full border px-4 py-2 text-[12px] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 <?php echo e($loop->first ? 'border-[#13111c] bg-[#13111c] font-semibold text-white shadow-sm' : 'border-slate-200 bg-white font-medium text-slate-600 hover:bg-slate-50'); ?>">
                <?php echo e($tab['label']); ?>

            </button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>

    
    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        <?php $__currentLoopData = $tournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tournament): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <?php
                $searchText = implode(' ', [
                    $tournament['title'],
                    $tournament['badge'],
                    $tournament['info'],
                    $tournament['subtitle'] ?? '',
                    $tournament['remaining'] ?? '',
                    $tournament['pool'],
                ]);
            ?>
            <article data-tournament-card
                     data-status="<?php echo e($tournament['filter']); ?>"
                     data-search="<?php echo e($searchText); ?>"
                     class="group flex flex-col justify-between rounded-2xl border border-slate-200 border-l-4 <?php echo e($tournament['border']); ?> bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex min-w-0 items-start gap-3">
                            <div class="grid h-11 w-11 flex-shrink-0 place-items-center rounded-xl <?php echo e($tournament['mark_class']); ?> text-[13px] font-extrabold tracking-tight">
                                <?php echo e($tournament['mark']); ?>

                            </div>
                            <div class="min-w-0">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.08em] <?php echo e($tournament['badge_class']); ?>">
                                    <?php echo e($tournament['badge']); ?>

                                </span>
                                <h2 class="mt-1.5 text-[15px] font-bold leading-snug text-slate-900">
                                    <?php echo e($tournament['title']); ?>

                                </h2>
                                <?php if($tournament['subtitle']): ?>
                                    <p class="mt-1 text-[11px] font-medium text-red-500"><?php echo e($tournament['subtitle']); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <a href="<?php echo e(route('admin.turnamen-detail', ['id' => $tournament['id'], 'status' => $tournament['filter']])); ?>"
                           class="flex-shrink-0 rounded-lg p-1 text-lg leading-none text-slate-400 transition-colors hover:bg-slate-100 hover:text-[#cc3333] group-hover:text-slate-700"
                           aria-label="Buka detail turnamen <?php echo e($tournament['title']); ?>">↗</a>
                    </div>

                    <p class="mt-3 flex items-center gap-1.5 text-[11px] text-slate-500">
                        <svg viewBox="0 0 24 24" fill="none" class="h-3.5 w-3.5 flex-shrink-0" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3c2.5 2.7 3.8 5.8 3.8 9S14.5 18.3 12 21c-2.5-2.7-3.8-5.8-3.8-9S9.5 5.7 12 3Z"/></svg>
                        <span><?php echo e($tournament['info']); ?></span>
                    </p>
                </div>

                <div class="mt-4 flex flex-wrap items-end justify-between gap-3 border-t border-slate-100 pt-3">
                    <div class="flex flex-wrap items-center gap-2">
                        <?php if($tournament['footer_type'] === 'open'): ?>
                            <span class="inline-flex items-center rounded-full border border-green-300 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.06em] text-green-600">
                                BUKA PENDAFTARAN
                            </span>
                        <?php elseif($tournament['footer_type'] === 'live'): ?>
                            <span class="inline-flex items-center rounded-full border border-red-100 bg-red-50 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.06em] text-red-500">
                                + LIVE NOW
                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center rounded-full border border-slate-200 bg-slate-100 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.06em] text-slate-500">
                                SELESAI
                            </span>
                        <?php endif; ?>

                        <?php if($tournament['remaining']): ?>
                            <span class="text-[10px] font-bold uppercase tracking-[0.04em] text-red-500"><?php echo e($tournament['remaining']); ?></span>
                        <?php endif; ?>
                    </div>

                    <div class="text-right">
                        <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-slate-400">POOL PRIZE</p>
                        <p class="mt-0.5 text-sm font-extrabold text-slate-900"><?php echo e($tournament['pool']); ?></p>
                    </div>
                </div>
            </article>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <div id="tournament-empty" class="col-span-full hidden rounded-2xl border border-dashed border-slate-300 bg-white/70 p-10 text-center">
            <p id="tournament-empty-title" class="text-sm font-semibold text-slate-600">Tidak ada turnamen di kategori ini.</p>
            <p id="tournament-empty-subtitle" class="mt-1 text-xs text-slate-400">Coba pilih tab lain atau ubah kata kunci pencarian.</p>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-filter-tab]'));
            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-tournament-card]'));
            var search = document.getElementById('admin-search');
            var empty = document.getElementById('tournament-empty');
            var emptyTitle = document.getElementById('tournament-empty-title');
            var emptySubtitle = document.getElementById('tournament-empty-subtitle');
            if (!tabs.length || !cards.length) return;

            var activeStatus = 'semua';

            var emptyMessages = {
                menunggu: 'Belum ada turnamen yang menunggu',
                selesai: 'Turnamen belum yang dicairkan',
            };

            var genericEmptyTitle = 'Tidak ada turnamen di kategori ini.';
            var genericEmptySubtitle = 'Coba pilih tab lain atau ubah kata kunci pencarian.';

            function syncTabs() {
                tabs.forEach(function (tab) {
                    var isActive = tab.getAttribute('data-filter-tab') === activeStatus;
                    tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    tab.classList.toggle('border-[#13111c]', isActive);
                    tab.classList.toggle('bg-[#13111c]', isActive);
                    tab.classList.toggle('text-white', isActive);
                    tab.classList.toggle('font-semibold', isActive);
                    tab.classList.toggle('shadow-sm', isActive);
                    tab.classList.toggle('border-slate-200', !isActive);
                    tab.classList.toggle('bg-white', !isActive);
                    tab.classList.toggle('text-slate-600', !isActive);
                    tab.classList.toggle('font-medium', !isActive);
                });
            }

            function applyFilter() {
                var query = (search && search.value ? search.value : '').trim().toLowerCase();
                var visible = 0;

                cards.forEach(function (card) {
                    var matchStatus = activeStatus === 'semua' || card.getAttribute('data-status') === activeStatus;
                    var haystack = (card.getAttribute('data-search') || '').toLowerCase();
                    var matchQuery = query === '' || haystack.indexOf(query) !== -1;
                    var show = matchStatus && matchQuery;

                    card.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                if (empty) {
                    var customMessage = query === '' ? emptyMessages[activeStatus] : '';
                    if (emptyTitle) emptyTitle.textContent = customMessage || genericEmptyTitle;
                    if (emptySubtitle) {
                        emptySubtitle.textContent = genericEmptySubtitle;
                        emptySubtitle.classList.toggle('hidden', Boolean(customMessage));
                    }
                    empty.classList.toggle('hidden', visible !== 0);
                }
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    activeStatus = tab.getAttribute('data-filter-tab');
                    syncTabs();
                    applyFilter();
                });
            });

            if (search) search.addEventListener('input', applyFilter);

            syncTabs();
            applyFilter();
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin-panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/admin/tournaments.blade.php ENDPATH**/ ?>