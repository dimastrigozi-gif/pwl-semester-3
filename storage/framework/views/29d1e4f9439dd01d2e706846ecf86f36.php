<?php $__env->startSection('title', 'Laporan - ArenaHub'); ?>
<?php $__env->startSection('description', 'Laporan sistem dan ringkasan data ArenaHub.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $periods = ['today' => 'Hari ini', '7d' => '7 Hari', '30d' => '30 Hari'];
        $tabs = ['ringkasan' => 'Ringkasan', 'pendaftaran' => 'Pendaftaran', 'pembayaran' => 'Pembayaran', 'pertandingan' => 'Pertandingan'];
        $roleTotal = max(1, collect($roles)->sum('count'));
    ?>

    <div id="report-page" data-default-period="7d" data-default-tab="ringkasan" class="space-y-6">
        
        <section class="relative overflow-hidden rounded-3xl bg-[#18181B] px-6 py-7 text-white shadow-sm md:px-8 md:py-8">
            <div class="pointer-events-none absolute -right-10 -top-10 h-44 w-44 rounded-full bg-[#F59E0B]/90"></div>
            <div class="pointer-events-none absolute right-10 top-10 h-28 w-28 rounded-full bg-[#DC2626]/90 mix-blend-screen"></div>
            <div class="pointer-events-none absolute right-24 -bottom-8 h-24 w-24 rounded-full border border-white/10"></div>

            <div class="relative flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <p class="text-[11px] font-bold uppercase tracking-[0.24em] text-[#F59E0B]">Laporan Sistem</p>
                    <h1 class="mt-3 text-3xl font-extrabold tracking-tight text-white md:text-4xl">Pantau seluruh data ArenaHub</h1>
                    <p class="mt-3 max-w-xl text-sm leading-relaxed text-slate-300">Ringkasan dari tabel pada ERD. Pilih periode dan entitas untuk mengganti tampilan.</p>
                </div>

                <div class="flex flex-col items-start gap-3 lg:items-end">
                    <div class="inline-flex items-center gap-1 rounded-full border border-white/10 bg-white/5 p-1 backdrop-blur-sm">
                        <?php $__currentLoopData = $periods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" data-period="<?php echo e($key); ?>"
                                    class="period-btn rounded-full px-4 py-2 text-xs font-semibold transition-all duration-200 <?php echo e($key === '7d' ? 'bg-[#F59E0B] text-[#18181B] shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white'); ?>">
                                <?php echo e($label); ?>

                            </button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                    <button type="button" id="export-report-btn"
                            class="inline-flex items-center gap-2 rounded-full bg-[#DC2626] px-5 py-2.5 text-xs font-semibold text-white shadow-lg shadow-red-900/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-red-500 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-300">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M5 19h14"/></svg>
                        Ekspor laporan
                    </button>
                </div>
            </div>
        </section>

        
        <div class="flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter entitas laporan">
            <?php $__currentLoopData = $tabs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <button type="button" data-entity-tab="<?php echo e($key); ?>" role="tab" aria-selected="<?php echo e($key === 'ringkasan' ? 'true' : 'false'); ?>"
                        class="entity-tab rounded-full px-4 py-2 text-[12px] font-semibold transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-200 <?php echo e($key === 'ringkasan' ? 'bg-[#DC2626] text-white shadow-sm shadow-red-200' : 'border border-stone-200 bg-white text-stone-600 hover:bg-stone-50'); ?>">
                    <?php echo e($label); ?>

                </button>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <span id="report-period-label" class="ml-auto hidden text-[11px] font-medium text-slate-400 sm:inline-flex">Periode: 7 Hari</span>
        </div>

        
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <article class="group rounded-2xl border border-stone-200/70 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Pengguna</p>
                        <p class="mt-3 text-4xl font-extrabold tracking-tight text-stone-900" data-kpi="users"><?php echo e(number_format($stats['users'], 0, ',', '.')); ?></p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-600">+8% minggu ini</span>
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-500">users</span>
                        </div>
                    </div>
                    <div class="grid h-11 w-11 place-items-center rounded-2xl bg-red-50 text-[#DC2626]">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                    </div>
                </div>
            </article>

            <article class="group rounded-2xl border border-stone-200/70 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Turnamen</p>
                        <p class="mt-3 text-4xl font-extrabold tracking-tight text-stone-900" data-kpi="tournaments"><?php echo e(number_format($stats['tournaments'], 0, ',', '.')); ?></p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-600">+2 periode ini</span>
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-500">tournaments</span>
                        </div>
                    </div>
                    <div class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-50 text-amber-600">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                    </div>
                </div>
            </article>

            <article class="group rounded-2xl border border-stone-200/70 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Pendaftaran</p>
                        <p class="mt-3 text-4xl font-extrabold tracking-tight text-stone-900" data-kpi="registrations"><?php echo e(number_format($stats['registrations'], 0, ',', '.')); ?></p>
                        <div class="mt-3 flex items-center gap-2">
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-600">+18% minggu ini</span>
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-semibold text-slate-500">registrations</span>
                        </div>
                    </div>
                    <div class="grid h-11 w-11 place-items-center rounded-2xl bg-emerald-50 text-emerald-600">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M9 12l2 2 4-5"/><path d="M20 12a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                    </div>
                </div>
            </article>
        </div>

        
        <div class="grid grid-cols-1 gap-5 lg:grid-cols-12">
            <section class="rounded-2xl border border-stone-200/70 bg-white p-6 shadow-sm lg:col-span-7">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">7 Hari Terakhir</p>
                        <h2 class="mt-1 text-lg font-bold text-stone-900">Pengguna per role</h2>
                        <p class="mt-1 text-xs text-slate-500">Distribusi akun berdasarkan peran pada sistem.</p>
                    </div>
                    <span class="rounded-full bg-stone-100 px-3 py-1 text-[10px] font-semibold text-stone-600">Total <?php echo e(number_format($roleTotal, 0, ',', '.')); ?> akun</span>
                </div>

                <div class="mt-6 space-y-5">
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $pct = $roleTotal > 0 ? round(($role['count'] / $roleTotal) * 100) : 0;
                        ?>
                        <div>
                            <div class="mb-2 flex items-center justify-between gap-4 text-sm">
                                <div class="flex items-center gap-2">
                                    <span class="h-2.5 w-2.5 rounded-full <?php echo e($role['color']); ?>"></span>
                                    <span class="font-semibold text-stone-800"><?php echo e($role['label']); ?></span>
                                </div>
                                <div class="flex items-center gap-3">
                                    <span class="text-xs font-medium text-slate-400"><?php echo e($pct); ?>%</span>
                                    <span class="w-10 text-right font-mono text-sm font-bold text-stone-900"><?php echo e($role['count']); ?></span>
                                </div>
                            </div>
                            <div class="h-2 w-full overflow-hidden rounded-full bg-[#F1EFEA]">
                                <div class="h-2 rounded-full <?php echo e($role['color']); ?> transition-all duration-500" style="width: <?php echo e(max(4, $pct)); ?>%"></div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </section>

            <section class="relative overflow-hidden rounded-3xl bg-[#18181B] p-6 text-white shadow-sm lg:col-span-5">
                <div class="pointer-events-none absolute -right-6 -top-6 h-24 w-24 rounded-full bg-[#DC2626]/20"></div>
                <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#F59E0B]">Tabel Sumber</p>
                <h2 class="mt-2 text-xl font-bold leading-snug text-white">users, tournaments, registrations</h2>
                <p class="mt-3 text-sm leading-relaxed text-slate-300">Ringkasan lintas entitas untuk monitoring data sistem (FR-ADM-04).</p>

                <div class="mt-5 flex flex-wrap gap-2">
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-semibold text-slate-200">users</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-semibold text-slate-200">tournaments</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-semibold text-slate-200">registrations</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-semibold text-slate-200">payments</span>
                    <span class="rounded-full border border-white/10 bg-white/5 px-3 py-1 text-[10px] font-semibold text-slate-200">matches</span>
                </div>

                <div class="mt-6 grid grid-cols-2 gap-3 text-xs">
                    <div class="rounded-2xl bg-white/5 p-3 ring-1 ring-white/10">
                        <p class="text-slate-400">Pembayaran</p>
                        <p class="mt-1 text-lg font-bold text-white" data-kpi="payments"><?php echo e(number_format($stats['payments'], 0, ',', '.')); ?></p>
                    </div>
                    <div class="rounded-2xl bg-white/5 p-3 ring-1 ring-white/10">
                        <p class="text-slate-400">Pertandingan</p>
                        <p class="mt-1 text-lg font-bold text-white" data-kpi="matches"><?php echo e(number_format($stats['matches'], 0, ',', '.')); ?></p>
                    </div>
                </div>

                <button type="button" id="download-view-btn"
                        class="mt-6 inline-flex w-full items-center justify-center gap-2 rounded-xl bg-[#F59E0B] px-4 py-3 text-sm font-semibold text-[#18181B] transition-all duration-200 hover:-translate-y-0.5 hover:bg-amber-400 focus:outline-none focus-visible:ring-2 focus-visible:ring-amber-300">
                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M12 3v12"/><path d="m7 11 5 5 5-5"/><path d="M5 19h14"/></svg>
                    Unduh tampilan ini
                </button>
            </section>
        </div>

        
        <section class="rounded-2xl border border-stone-200/70 bg-white shadow-sm">
            <div class="flex flex-col gap-4 border-b border-stone-100 px-5 py-4 md:flex-row md:items-center md:justify-between md:px-6">
                <div>
                    <h2 class="text-base font-bold text-stone-900">Aktivitas terbaru</h2>
                    <p class="mt-0.5 text-xs text-slate-500">Log singkat aktivitas yang relevan dengan laporan.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <label class="flex items-center gap-2 rounded-xl border border-stone-200 bg-[#FBFAF7] px-3 py-2 text-xs text-slate-500">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 flex-shrink-0" stroke="currentColor" stroke-width="1.8"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                        <input id="report-table-search" type="search" placeholder="Cari aktivitas..." class="w-40 bg-transparent text-xs text-stone-700 placeholder:text-slate-400 focus:outline-none sm:w-52">
                    </label>
                    <button type="button" id="export-excel-btn"
                            class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-[#F7F6F2] px-4 py-2 text-xs font-semibold text-stone-700 transition-all duration-200 hover:bg-stone-100 focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-200">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                        Unduh Excel
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-stone-100 text-[11px] font-bold uppercase tracking-[0.08em] text-slate-400">
                            <th class="px-5 py-3 md:px-6">Waktu</th>
                            <th class="px-5 py-3 md:px-6">Pengguna</th>
                            <th class="px-5 py-3 md:px-6">Aktivitas</th>
                            <th class="px-5 py-3 md:px-6">Jenis</th>
                        </tr>
                    </thead>
                    <tbody id="report-activity-body" class="divide-y divide-stone-100">
                        <?php $__currentLoopData = $recentActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $badge = match ($row['tone']) {
                                    'emerald' => 'bg-emerald-50 text-emerald-700 ring-emerald-100',
                                    'slate' => 'bg-slate-100 text-slate-600 ring-slate-200',
                                    default => 'bg-amber-50 text-amber-700 ring-amber-100',
                                };
                            ?>
                            <tr class="report-row transition-colors duration-150 hover:bg-stone-50/80" data-type="<?php echo e(strtolower($row['type'])); ?>" data-search="<?php echo e(strtolower($row['time'].' '.$row['user'].' '.$row['activity'].' '.$row['type'])); ?>">
                                <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-slate-500 md:px-6"><?php echo e($row['time']); ?></td>
                                <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-stone-900 md:px-6"><?php echo e($row['user']); ?></td>
                                <td class="px-5 py-3.5 text-stone-600 md:px-6"><?php echo e($row['activity']); ?></td>
                                <td class="px-5 py-3.5 md:px-6">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-1 text-[10px] font-semibold ring-1 ring-inset <?php echo e($badge); ?>"><?php echo e($row['type']); ?></span>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div id="report-empty" class="hidden px-6 py-10 text-center">
                <p class="text-sm font-semibold text-stone-600">Tidak ada data untuk filter ini.</p>
                <p class="mt-1 text-xs text-slate-400">Coba ubah tab entitas atau kata kunci pencarian.</p>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var root = document.getElementById('report-page');
            if (!root) return;

            var periodButtons = Array.prototype.slice.call(document.querySelectorAll('[data-period]'));
            var entityTabs = Array.prototype.slice.call(document.querySelectorAll('[data-entity-tab]'));
            var rows = Array.prototype.slice.call(document.querySelectorAll('.report-row'));
            var search = document.getElementById('report-table-search');
            var empty = document.getElementById('report-empty');
            var periodLabel = document.getElementById('report-period-label');
            var exportBtn = document.getElementById('export-report-btn');
            var exportExcelBtn = document.getElementById('export-excel-btn');
            var downloadViewBtn = document.getElementById('download-view-btn');

            var activePeriod = root.getAttribute('data-default-period') || '7d';
            var activeTab = root.getAttribute('data-default-tab') || 'ringkasan';

            var kpiBase = {
                users: <?php echo e((int) $stats['users']); ?>,
                tournaments: <?php echo e((int) $stats['tournaments']); ?>,
                registrations: <?php echo e((int) $stats['registrations']); ?>,
                payments: <?php echo e((int) $stats['payments']); ?>,
                matches: <?php echo e((int) $stats['matches']); ?>

            };

            var periodFactor = { today: 0.18, '7d': 1, '30d': 3.6 };
            var periodNames = { today: 'Hari ini', '7d': '7 Hari', '30d': '30 Hari' };

            function fmt(n) {
                return new Intl.NumberFormat('id-ID').format(Math.max(0, Math.round(n)));
            }

            function syncPeriodButtons() {
                periodButtons.forEach(function (btn) {
                    var active = btn.getAttribute('data-period') === activePeriod;
                    btn.className = 'period-btn rounded-full px-4 py-2 text-xs font-semibold transition-all duration-200 ' +
                        (active ? 'bg-[#F59E0B] text-[#18181B] shadow-sm' : 'text-slate-200 hover:bg-white/10 hover:text-white');
                });
                if (periodLabel) periodLabel.textContent = 'Periode: ' + (periodNames[activePeriod] || activePeriod);
            }

            function syncTabs() {
                entityTabs.forEach(function (tab) {
                    var active = tab.getAttribute('data-entity-tab') === activeTab;
                    tab.setAttribute('aria-selected', active ? 'true' : 'false');
                    tab.className = 'entity-tab rounded-full px-4 py-2 text-[12px] font-semibold transition-all duration-200 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-200 ' +
                        (active ? 'bg-[#DC2626] text-white shadow-sm shadow-red-200' : 'border border-stone-200 bg-white text-stone-600 hover:bg-stone-50');
                });
            }

            function updateKpis() {
                var f = periodFactor[activePeriod] || 1;
                var map = {
                    users: kpiBase.users,
                    tournaments: kpiBase.tournaments,
                    registrations: kpiBase.registrations,
                    payments: kpiBase.payments,
                    matches: kpiBase.matches
                };
                // scale volume-like metrics by period, keep users/tournaments more stable
                map.registrations = Math.max(1, Math.round(kpiBase.registrations * f));
                map.payments = Math.max(1, Math.round(kpiBase.payments * f));
                map.matches = Math.max(1, Math.round(kpiBase.matches * f));
                map.tournaments = Math.max(1, Math.round(kpiBase.tournaments * (activePeriod === '30d' ? 1.8 : (activePeriod === 'today' ? 0.7 : 1))));
                map.users = Math.max(1, Math.round(kpiBase.users * (activePeriod === '30d' ? 1.15 : 1)));

                Object.keys(map).forEach(function (key) {
                    var el = document.querySelector('[data-kpi="' + key + '"]');
                    if (el) el.textContent = fmt(map[key]);
                });
            }

            function rowMatchesTab(row) {
                if (activeTab === 'ringkasan') return true;
                var type = row.getAttribute('data-type');
                if (activeTab === 'pendaftaran') return type === 'turnamen' || type === 'user';
                if (activeTab === 'pembayaran') return type === 'dana';
                if (activeTab === 'pertandingan') return type === 'turnamen';
                return true;
            }

            function applyTableFilter() {
                var q = (search && search.value ? search.value : '').trim().toLowerCase();
                var visible = 0;
                rows.forEach(function (row) {
                    var hay = row.getAttribute('data-search') || '';
                    var show = rowMatchesTab(row) && (q === '' || hay.indexOf(q) !== -1);
                    row.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                if (empty) empty.classList.toggle('hidden', visible !== 0);
            }

            function downloadCsv() {
                var lines = ['Waktu,Pengguna,Aktivitas,Jenis,Periode'];
                rows.forEach(function (row) {
                    if (row.classList.contains('hidden')) return;
                    var cells = row.querySelectorAll('td');
                    if (cells.length < 4) return;
                    var vals = [];
                    for (var i = 0; i < 4; i++) {
                        vals.push('"' + (cells[i].textContent || '').trim().replace(/"/g, '""') + '"');
                    }
                    vals.push('"' + (periodNames[activePeriod] || activePeriod) + '"');
                    lines.push(vals.join(','));
                });
                var blob = new Blob([lines.join('\n')], { type: 'text/csv;charset=utf-8;' });
                var url = URL.createObjectURL(blob);
                var a = document.createElement('a');
                a.href = url;
                a.download = 'laporan-arenahub-' + activeTab + '-' + activePeriod + '.csv';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
            }

            periodButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activePeriod = btn.getAttribute('data-period');
                    syncPeriodButtons();
                    updateKpis();
                });
            });

            entityTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    activeTab = tab.getAttribute('data-entity-tab');
                    syncTabs();
                    applyTableFilter();
                });
            });

            if (search) search.addEventListener('input', applyTableFilter);
            if (exportBtn) exportBtn.addEventListener('click', downloadCsv);
            if (exportExcelBtn) exportExcelBtn.addEventListener('click', downloadCsv);
            if (downloadViewBtn) downloadViewBtn.addEventListener('click', downloadCsv);

            syncPeriodButtons();
            syncTabs();
            updateKpis();
            applyTableFilter();
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin-panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\admin\laporan.blade.php ENDPATH**/ ?>