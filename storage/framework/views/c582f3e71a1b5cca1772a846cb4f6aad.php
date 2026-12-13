<?php $__env->startSection('title', 'Dashboard Admin — ArenaHub'); ?>
<?php $__env->startSection('description', 'Verifikasi turnamen dan pantau kantong escrow.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $tabs = ['SEMUA', 'MENUNGGU VERIFIKASI', 'MENCARI PESERTA', 'BERJALAN', 'DANA SIAP DICAIRKAN', 'SELESAI'];

        $dummyTournaments = [
            [
                'id' => 1,
                'title' => 'MLBB Legends Cup',
                'organizer' => 'ArenaHub',
                'package' => 'PREMIUM',
                'slots' => '15/16',
                'poolPrize' => 'Rp 5.000.000',
                'status' => 'MENUNGGU VERIFIKASI',
            ],
            [
                'id' => 2,
                'title' => 'TURNAMEN UKM RPB CUP',
                'organizer' => 'UKM Poliwangi',
                'package' => 'PROMOSI',
                'slots' => '15/16',
                'poolPrize' => 'Rp 1.500.000',
                'status' => 'MENCARI PESERTA',
            ],
            [
                'id' => 3,
                'title' => 'MLBB Legends Cup',
                'organizer' => 'ArenaHub',
                'package' => 'PREMIUM',
                'slots' => '6/8',
                'poolPrize' => 'Rp 3.000.000',
                'status' => 'MENCARI PESERTA',
            ],
            [
                'id' => 4,
                'title' => 'eFootball Pro League',
                'organizer' => 'Komunitas PES',
                'package' => 'REGULER',
                'slots' => '16/16',
                'poolPrize' => 'Rp 600.000',
                'status' => 'BERJALAN',
                'currentRound' => 'Round 2 (Semifinal)',
            ],
            [
                'id' => 5,
                'title' => 'Turnamen Reguler 16 Tim',
                'organizer' => 'ArenaHub',
                'package' => 'REGULER',
                'slots' => '16/16',
                'poolPrize' => 'Rp 330.000',
                'status' => 'DANA SIAP DICAIRKAN',
            ],
            [
                'id' => 6,
                'title' => 'MLBB Sultan Cup',
                'organizer' => 'Sultan Esport',
                'package' => 'PROMOSI',
                'slots' => '8/8',
                'poolPrize' => 'Rp 1.100.000',
                'status' => 'SELESAI',
            ],
        ];

        $tournamentCount = count($dummyTournaments);
        $teamCount = array_sum(array_map(fn ($t) => (int) explode('/', $t['slots'])[0], $dummyTournaments));
        $escrowTotal = array_sum(array_map(fn ($t) => (int) preg_replace('/\D/', '', $t['poolPrize']), $dummyTournaments));

        $packageFees = [
            'REGULER' => 50000,
            'PROMOSI' => 500000,
            'PREMIUM' => 2000000,
        ];

        $adminFeeRevenue = $teamCount * 5000;
        $packageRevenue = array_sum(array_map(fn ($t) => $packageFees[$t['package']] ?? 0, $dummyTournaments));
        $totalRevenue = $adminFeeRevenue + $packageRevenue;

        $pending = count(array_filter($dummyTournaments, fn ($t) => $t['status'] === 'MENUNGGU VERIFIKASI'));
    ?>

    <div class="min-h-screen bg-[#F7F5F0] py-10 md:py-14">
        <div class="mx-auto max-w-6xl px-5 md:px-8">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Dashboard Admin</p>
                    <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] text-slate-900 md:text-[2.2rem]">Verifikasi &amp; escrow</h1>
                    <p class="mt-2 text-[13px] text-slate-500"><span id="pending-count" data-base="<?php echo e($pending); ?>"><?php echo e($pending); ?></span> menunggu verifikasi · <?php echo e($tournamentCount); ?> turnamen terdaftar</p>
                </div>
            </div>

            <div class="flex flex-col lg:flex-row gap-6 mt-8 w-full">
                <div class="w-full lg:w-1/3 flex flex-col gap-4">
                    <div class="flex flex-col gap-4">
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-end w-full">
                                <div>
                                    <p class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">Total Turnamen</p>
                                    <h3 class="text-3xl font-extrabold text-slate-900"><?php echo e($tournamentCount); ?></h3>
                                </div>
                                <a href="/admin/activities" class="text-xs font-semibold text-slate-400 hover:text-[#cc3333] transition-colors flex items-center gap-1 pb-1">
                                    Detail <span class="text-sm">→</span>
                                </a>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-end w-full">
                                <div>
                                    <p class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">Total Tim</p>
                                    <h3 class="text-3xl font-extrabold text-slate-900">50</h3>
                                </div>
                                <a href="/admin/activities" class="text-xs font-semibold text-slate-400 hover:text-[#cc3333] transition-colors flex items-center gap-1 pb-1">
                                    Detail <span class="text-sm">→</span>
                                </a>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-end w-full">
                                <div>
                                    <p class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">Total Escrow</p>
                                    <h3 class="text-3xl font-extrabold text-slate-900">Rp 22.280.000</h3>
                                </div>
                                <a href="/admin/activities" class="text-xs font-semibold text-slate-400 hover:text-[#cc3333] transition-colors flex items-center gap-1 pb-1">
                                    Detail <span class="text-sm">→</span>
                                </a>
                            </div>
                        </div>
                        <div class="bg-white rounded-2xl border border-slate-200 p-5 shadow-sm hover:shadow-md transition-shadow">
                            <div class="flex justify-between items-end w-full">
                                <div>
                                    <p class="text-xs font-bold tracking-widest text-slate-400 uppercase mb-1">TOTAL PENDAPATAN ADMIN</p>
                                    <h3 class="text-3xl font-extrabold text-slate-900">Rp 5.760.000</h3>
                                </div>
                                <a href="/admin/activities" class="text-xs font-semibold text-slate-400 hover:text-[#cc3333] transition-colors flex items-center gap-1 pb-1">
                                    Detail <span class="text-sm">→</span>
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="flex flex-col gap-2 w-full mt-4">
                        <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $tab): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" data-admin-filter="<?php echo e($tab); ?>"
                                class="<?php echo e($loop->first ? 'w-full text-left px-4 py-3 rounded-xl bg-slate-900 text-white font-semibold text-sm shadow-md transition-all' : 'w-full text-left px-4 py-3 rounded-xl text-slate-600 font-medium text-sm hover:bg-slate-50 hover:text-slate-900 transition-all'); ?>">
                                <?php echo e($tab); ?>

                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <div class="w-full lg:w-2/3 flex flex-col gap-4">
                    <div id="admin-tournament-list" class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden w-full">
                <?php $__currentLoopData = $dummyTournaments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        [$filled, $total] = array_map('intval', explode('/', $t['slots']));
                        $progress = $total > 0 ? ($filled / $total) * 100 : 0;
                        $statusBorder = match ($t['status']) {
                            'BERJALAN' => 'border-l-[#cc3333]',
                            'SELESAI' => 'border-l-slate-400',
                            'MENUNGGU VERIFIKASI' => 'border-l-amber-400',
                            'DANA SIAP DICAIRKAN' => 'border-l-[#cc3333]',
                            default => 'border-l-blue-400',
                        };
                    ?>
                    <div data-admin-row data-status="<?php echo e($t['status']); ?>" class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-6 border-b border-slate-100 hover:bg-slate-50 transition-colors last:border-b-0 border-l-4 <?php echo e($statusBorder); ?>">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h2 class="text-lg font-bold text-slate-900"><?php echo e($t['title']); ?></h2>
                                <span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-600"><?php echo e($t['package']); ?></span>
                            </div>
                            <p class="mt-1 text-sm text-slate-500"><?php echo e($t['organizer']); ?></p>
                        </div>

                        <div class="flex flex-col gap-1 md:w-1/3">
                            <p class="text-xs text-slate-500">
                                Slot <span class="font-semibold text-slate-900"><?php echo e($t['slots']); ?> tim</span>
                                · Pool prize <span class="font-semibold text-slate-900"><?php echo e($t['poolPrize']); ?></span>
                            </p>

                            <?php if($t['status'] === 'MENUNGGU VERIFIKASI'): ?>
                                <span class="inline-flex w-fit items-center rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-600">
                                    MENUNGGU VERIFIKASI
                                </span>
                            <?php elseif($t['status'] === 'MENCARI PESERTA'): ?>
                                <div class="mt-1">
                                    <div class="flex items-center justify-between gap-2">
                                        <span class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Kuota peserta</span>
                                        <span class="font-mono text-[10px] font-bold text-slate-900"><?php echo e($t['slots']); ?></span>
                                    </div>
                                    <div class="mt-1 h-1.5 w-full rounded-full bg-slate-200">
                                        <div class="h-1.5 rounded-full bg-[#cc3333] transition-all" style="width: <?php echo e($progress); ?>%"></div>
                                    </div>
                                </div>
                            <?php elseif($t['status'] === 'BERJALAN'): ?>
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-100 px-2.5 py-0.5 text-[10px] font-bold text-red-600 animate-pulse">
                                        <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                        LIVE NOW
                                    </span>
                                    <span class="text-[11px] text-slate-600">Sedang berjalan di: <?php echo e($t['currentRound']); ?></span>
                                </div>
                            <?php elseif($t['status'] === 'DANA SIAP DICAIRKAN'): ?>
                                <span class="inline-flex w-fit items-center rounded-full border border-red-200 bg-red-50 px-2.5 py-0.5 text-[10px] font-bold text-red-600">
                                    DANA SIAP DICAIRKAN
                                </span>
                                <p class="text-[11px] text-slate-600">Turnamen selesai. Menunggu pembagian dana Escrow.</p>
                            <?php elseif($t['status'] === 'SELESAI'): ?>
                                <span class="inline-flex w-fit items-center rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-600">
                                    SELESAI
                                </span>
                                <p class="text-[11px] text-slate-500">Turnamen telah selesai.</p>
                            <?php endif; ?>
                        </div>

                        <div class="flex flex-wrap items-center gap-2 md:w-auto">
                            <?php if($t['status'] === 'MENUNGGU VERIFIKASI'): ?>
                                <button type="button" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">
                                    Lihat Profil EO
                                </button>
                                <button type="button" class="rounded-lg bg-[#cc3333] px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">
                                    Setujui Turnamen
                                </button>
                            <?php elseif($t['status'] === 'MENCARI PESERTA'): ?>
                                <button type="button" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                                    Lihat Detail
                                </button>
                            <?php elseif($t['status'] === 'BERJALAN'): ?>
                                <button type="button" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                                    Lihat Detail Turnamen
                                </button>
                            <?php elseif($t['status'] === 'DANA SIAP DICAIRKAN'): ?>
                                <button type="button" class="rounded-lg bg-[#cc3333] px-4 py-2 text-sm font-bold text-white transition hover:bg-red-700">
                                    Bagi Dana &amp; Cairkan
                                </button>
                            <?php elseif($t['status'] === 'SELESAI'): ?>
                                <button type="button" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">
                                    Lihat Detail Turnamen
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var listEl = document.getElementById('admin-tournament-list');
            if (!listEl) return;

            var key = 'tournaments';

            function readStore() {
                var list;
                try {
                    list = JSON.parse(localStorage.getItem(key) || '[]');
                } catch (e) {
                    list = [];
                }
                return Array.isArray(list) ? list : [];
            }

            function esc(value) {
                return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
                    return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                });
            }

            function progressWidth(slots) {
                var parts = String(slots || '').split('/');
                var filled = parseInt(parts[0], 10) || 0;
                var total = parseInt(parts[1], 10) || 0;
                return total > 0 ? (filled / total) * 100 : 0;
            }

            function borderFor(status) {
                if (status === 'BERJALAN' || status === 'DANA SIAP DICAIRKAN') return 'border-l-[#cc3333]';
                if (status === 'SELESAI') return 'border-l-slate-400';
                if (status === 'MENUNGGU VERIFIKASI') return 'border-l-amber-400';
                return 'border-l-blue-400';
            }

            function statusBlock(t) {
                var status = t.status;
                var slots = esc(t.slots || '0/0');
                if (status === 'MENUNGGU VERIFIKASI') {
                    return '<span class="inline-flex w-fit items-center rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-600">MENUNGGU VERIFIKASI</span>';
                }
                if (status === 'MENCARI PESERTA') {
                    return '<div class="mt-1"><div class="flex items-center justify-between gap-2"><span class="text-[10px] font-semibold uppercase tracking-wide text-slate-500">Kuota peserta</span><span class="font-mono text-[10px] font-bold text-slate-900">' + slots + '</span></div><div class="mt-1 h-1.5 w-full rounded-full bg-slate-200"><div class="h-1.5 rounded-full bg-[#cc3333] transition-all" style="width: ' + progressWidth(t.slots) + '%"></div></div></div>';
                }
                return '<span class="inline-flex w-fit items-center rounded-full border border-slate-200 bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-600">' + esc(status || 'TURNEMEN') + '</span>';
            }

            function actionsBlock(t) {
                var id = esc(t.id);
                if (t.status === 'MENUNGGU VERIFIKASI') {
                    return '<button type="button" class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50">Lihat Profil EO</button>'
                        + '<button type="button" data-approve="' + id + '" class="rounded-lg bg-[#cc3333] px-4 py-2 text-sm font-semibold text-white transition hover:bg-red-700">Setujui Turnamen</button>';
                }
                return '<button type="button" class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-slate-700">Lihat Detail</button>';
            }

            function buildRow(t) {
                return '<div data-admin-row data-status="' + esc(t.status) + '" class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-6 border-b border-slate-100 hover:bg-slate-50 transition-colors last:border-b-0 border-l-4 ' + borderFor(t.status) + '">'
                    + '<div class="min-w-0 flex-1">'
                    + '<div class="flex flex-wrap items-center gap-2">'
                    + '<h2 class="text-lg font-bold text-slate-900">' + esc(t.title || 'Tanpa judul') + '</h2>'
                    + '<span class="rounded-full border border-slate-200 bg-slate-50 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-600">' + esc(t.package || 'REGULER') + '</span>'
                    + '</div>'
                    + '<p class="mt-1 text-sm text-slate-500">' + esc(t.organizer || 'ArenaHub') + '</p>'
                    + '</div>'
                    + '<div class="flex flex-col gap-1 md:w-1/3">'
                    + '<p class="text-xs text-slate-500">Slot <span class="font-semibold text-slate-900">' + esc(t.slots || '0/0') + ' tim</span> · Pool prize <span class="font-semibold text-slate-900">' + esc(t.poolPrize || 'Rp 0') + '</span></p>'
                    + statusBlock(t)
                    + '</div>'
                    + '<div class="flex flex-wrap items-center gap-2 md:w-auto">' + actionsBlock(t) + '</div>'
                    + '</div>';
            }

            function updatePendingCount() {
                var el = document.getElementById('pending-count');
                if (!el) return;
                var base = parseInt(el.getAttribute('data-base'), 10) || 0;
                var local = readStore().filter(function (t) { return t && t.status === 'MENUNGGU VERIFIKASI'; }).length;
                el.textContent = base + local;
            }

            function render() {
                var stored = readStore().sort(function (a, b) {
                    return (b.id || 0) - (a.id || 0);
                });
                if (stored.length) {
                    listEl.insertAdjacentHTML('afterbegin', stored.map(buildRow).join(''));
                }
                updatePendingCount();
            }

            render();

            listEl.addEventListener('click', function (event) {
                var btn = event.target.closest('[data-approve]');
                if (!btn) return;
                var id = btn.getAttribute('data-approve');
                var approved = null;
                var list = readStore().map(function (t) {
                    if (String(t.id) === String(id)) {
                        t.status = 'MENCARI PESERTA';
                        approved = t;
                    }
                    return t;
                });
                localStorage.setItem(key, JSON.stringify(list));

                // Feedback loop: buat notifikasi untuk Penyelenggara
                if (approved) {
                    var notifs = [];
                    try {
                        notifs = JSON.parse(localStorage.getItem('notifications') || '[]');
                    } catch (e) {
                        notifs = [];
                    }
                    if (!Array.isArray(notifs)) notifs = [];

                    notifs.push({
                        id: Date.now(),
                        role: 'PENYELENGGARA',
                        title: 'Turnamen Disetujui',
                        message: 'Selamat! Turnamen ' + (approved.title || 'Anda') + ' telah disetujui oleh Super Admin dan sekarang berstatus Mencari Peserta.',
                        isRead: false,
                        time: new Date().toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit' }),
                    });
                    localStorage.setItem('notifications', JSON.stringify(notifs));
                }

                window.location.reload();
            });
        })();
    </script>
    <script>
        (function () {
            var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-admin-filter]'));
            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-admin-row]'));
            if (!buttons.length) return;

            function setActive(target) {
                buttons.forEach(function (btn) {
                    var active = btn === target;
                    btn.className = active
                        ? 'w-full text-left px-4 py-3 rounded-xl bg-slate-900 text-white font-semibold text-sm shadow-md transition-all'
                        : 'w-full text-left px-4 py-3 rounded-xl text-slate-600 font-medium text-sm hover:bg-slate-50 hover:text-slate-900 transition-all';
                });
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var filter = btn.dataset.adminFilter;
                    rows.forEach(function (row) {
                        var show = filter === 'SEMUA' || row.dataset.status === filter;
                        row.classList.toggle('hidden', !show);
                    });
                    setActive(btn);
                });
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\admin\dashboard.blade.php ENDPATH**/ ?>