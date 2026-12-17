<?php $__env->startSection('title', 'Aktivitas — ArenaHub'); ?>
<?php $__env->startSection('description', 'Audit trail semua kejadian di platform ArenaHub.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $auditLogs = [
            [
                'id' => 1,
                'group' => 'HARI INI · 20 DES 2026',
                'category' => 'Turnamen',
                'iconType' => 'dana',
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'subtitle' => 'Buka Pendaftaran · Sisa 1 Slot (15/16 tim) · Escrow Rp 5.000.000',
                'time' => '16:36',
                'date' => '20 Des 2026',
                'paket' => 'PREMIUM',
                'status' => 'Buka Pendaftaran',
                'peserta' => '15/16 tim terdaftar',
                'poolPrize' => 'Rp 5.000.000',
                'totalBayar' => 'Rp 5.000.000',
                'metode' => 'Escrow ArenaHub (SmartPay)',
                'idTransaksi' => 'ID ARENAHUB •••• 8001',
            ],
            [
                'id' => 2,
                'group' => 'HARI INI · 21 DES 2026',
                'category' => 'Turnamen',
                'iconType' => 'turnamen',
                'title' => 'MLBB Legends Cup — Premium 8 Team',
                'subtitle' => 'Sedang berjalan di: Round 2 (Semifinal) · Live Now (8/8 tim)',
                'time' => '14:10',
                'date' => '21 Des 2026',
                'paket' => 'PREMIUM',
                'status' => 'Sedang Berjalan (Round 2 Semifinal)',
                'peserta' => '8/8 tim terdaftar',
                'poolPrize' => 'Rp 3.000.000',
                'totalBayar' => 'Rp 3.000.000',
                'metode' => 'Escrow ArenaHub (SmartPay)',
                'idTransaksi' => 'ID ARENAHUB •••• 8002',
            ],
            [
                'id' => 3,
                'group' => 'KEMARIN · 27 DES 2026',
                'category' => 'Turnamen',
                'iconType' => 'turnamen',
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'subtitle' => 'Buka Pendaftaran · Sisa 1 Slot (15/16 tim)',
                'time' => '10:05',
                'date' => '27 Des 2026',
                'paket' => 'PROMOSI',
                'status' => 'Buka Pendaftaran',
                'peserta' => '15/16 tim terdaftar',
                'poolPrize' => 'Rp 1.500.000',
                'totalBayar' => 'Rp 1.500.000',
                'metode' => 'Escrow ArenaHub (SmartPay)',
                'idTransaksi' => 'ID ARENAHUB •••• 8003',
            ],
            [
                'id' => 4,
                'group' => 'KEMARIN · 27 DES 2026',
                'category' => 'User',
                'iconType' => 'user',
                'title' => 'Verifikasi penyelenggara UKM Poliwangi disetujui',
                'subtitle' => 'Super Admin menyetujui pengajuan penyelenggara turnamen.',
                'time' => '09:20',
                'date' => '27 Des 2026',
                'paket' => 'PROMOSI',
                'status' => 'Terverifikasi',
                'peserta' => 'Penyelenggara',
                'poolPrize' => '-',
                'totalBayar' => 'Rp 500.000',
                'metode' => 'Escrow ArenaHub (SmartPay)',
                'idTransaksi' => 'ID ARENAHUB •••• 8004',
            ],
        ];

        $iconStyles = [
            'dana' => ['mark' => 'Rp', 'class' => 'bg-emerald-50 text-emerald-600'],
            'turnamen' => ['mark' => 'TR', 'class' => 'bg-amber-50 text-amber-600'],
            'user' => ['mark' => 'US', 'class' => 'bg-blue-50 text-blue-600'],
            'keamanan' => ['mark' => 'SK', 'class' => 'bg-red-50 text-red-600'],
        ];

        $grouped = [];
        foreach ($auditLogs as $log) {
            $grouped[$log['group']][] = $log;
        }

        $filters = ['Semua', 'Dana', 'Turnamen', 'User', 'Keamanan'];
        $dates = ['20 Des 2026', '21 Des 2026', '27 Des 2026'];

        $summary = [
            ['label' => 'Turnamen', 'count' => 128, 'bar' => 'bg-[#cc3333]', 'width' => '85%'],
            ['label' => 'User', 'count' => 96, 'bar' => 'bg-emerald-500', 'width' => '65%'],
            ['label' => 'Dana', 'count' => 41, 'bar' => 'bg-amber-400', 'width' => '40%'],
            ['label' => 'Keamanan', 'count' => 9, 'bar' => 'bg-slate-600', 'width' => '15%'],
        ];
    ?>

    <div>
        
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-bold tracking-widest text-[#cc3333] uppercase mb-1">AUDIT TRAIL</p>
                <h1 class="text-3xl font-bold text-slate-900">Aktivitas</h1>
                <p class="text-sm text-slate-500 mt-1">Jejak semua kejadian di platform, dari pendaftaran sampai pencairan dana.</p>
            </div>
            <div class="flex items-center gap-2">
                <div class="relative">
                    <button type="button" id="date-picker-btn"
                            class="bg-white border border-slate-200 px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                        Pilih tanggal
                    </button>
                    <div id="date-menu" class="hidden absolute right-0 z-20 mt-2 w-44 overflow-hidden rounded-xl border border-slate-200 bg-white shadow-lg">
                        <button type="button" class="date-option block w-full px-4 py-2.5 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50" data-date="all">Semua tanggal</button>
                        <?php $__currentLoopData = $dates; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $date): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button" class="date-option block w-full px-4 py-2.5 text-left text-xs font-semibold text-slate-700 hover:bg-slate-50" data-date="<?php echo e($date); ?>"><?php echo e($date); ?></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
                <button type="button" id="export-log-btn"
                        class="bg-white border border-slate-200 px-4 py-2 rounded-xl text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                    Ekspor log
                </button>
            </div>
        </div>

        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 mt-6">
            
            <div class="lg:col-span-8">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
                    
                    <div id="filter-tabs" class="flex flex-wrap gap-2 mb-2">
                        <?php $__currentLoopData = $filters; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $filter): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <button type="button"
                                    class="filter-pill <?php echo e($loop->first ? 'bg-slate-900 text-white px-4 py-1.5 rounded-full text-xs font-bold' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 px-4 py-1.5 rounded-full text-xs font-semibold'); ?>"
                                    data-filter="<?php echo e($filter); ?>"><?php echo e($filter); ?></button>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <div id="audit-feed">
                        <?php $__currentLoopData = $grouped; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $group => $logs): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div data-group>
                                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-widest mt-5 mb-3"><?php echo e($group); ?></p>
                                <?php $__currentLoopData = $logs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $log): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <?php $style = $iconStyles[$log['iconType']] ?? $iconStyles['turnamen']; ?>
                                    <div class="activity-item flex items-center justify-between gap-4 py-3.5 border-b border-slate-100 hover:bg-slate-50/60 transition-colors rounded-xl px-2"
                                         data-category="<?php echo e($log['category']); ?>"
                                         data-date="<?php echo e($log['date']); ?>">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <div class="w-10 h-10 rounded-xl flex items-center justify-center text-sm font-bold flex-shrink-0 <?php echo e($style['class']); ?>">
                                                <?php echo e($style['mark']); ?>

                                            </div>
                                            <div class="min-w-0">
                                                <p class="text-sm font-bold text-slate-900 truncate"><?php echo e($log['title']); ?></p>
                                                <p class="text-xs text-slate-500 mt-0.5 truncate"><?php echo e($log['subtitle']); ?></p>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end gap-1.5 flex-shrink-0">
                                            <span class="text-xs font-mono text-slate-400"><?php echo e($log['time']); ?></span>
                                            <button type="button"
                                                    class="activity-detail-btn bg-slate-100 hover:bg-[#cc3333] hover:text-white text-slate-700 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors cursor-pointer"
                                                    data-detail='<?php echo json_encode($log, 15, 512) ?>'>
                                                Detail aktivitas
                                            </button>
                                        </div>
                                    </div>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>

                    
                    <div id="audit-empty" class="hidden py-14 text-center">
                        <p class="text-sm font-semibold text-slate-600">Tidak ada aktivitas pada filter ini.</p>
                        <p class="mt-1 text-xs text-slate-400">Coba pilih kategori atau tanggal lain.</p>
                    </div>
                </div>
            </div>

            
            <div class="lg:col-span-4 flex flex-col gap-4">
                
                <div class="bg-[#1F1A17] text-white p-6 rounded-2xl shadow-md">
                    <p class="text-[10px] font-bold tracking-widest text-red-400 uppercase">PERLU PERHATIAN</p>
                    <p class="text-4xl font-extrabold mt-2">3</p>
                    <p class="text-xs text-slate-300 mt-2 leading-relaxed">kejadian butuh tindakan; 1 verifikasi, 1 login mencurigakan, 1 laporan peserta.</p>
                </div>

                
                <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-bold tracking-widest text-slate-400 uppercase">RINGKASAN 7 HARI</p>
                    <h2 class="text-base font-bold text-slate-900 mb-4">Jenis aktivitas</h2>
                    <div class="flex flex-col gap-3">
                        <?php $__currentLoopData = $summary; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <div class="flex items-center justify-between mb-1">
                                    <span class="text-xs font-semibold text-slate-700"><?php echo e($row['label']); ?></span>
                                    <span class="text-xs font-mono font-bold text-slate-900"><?php echo e($row['count']); ?></span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-slate-100 overflow-hidden">
                                    <div class="h-2 rounded-full <?php echo e($row['bar']); ?>" style="width: <?php echo e($row['width']); ?>"></div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    
    <div id="activity-modal" class="hidden fixed inset-0 z-50 bg-black/50 backdrop-blur-sm flex items-center justify-center p-4" aria-hidden="true">
        <div class="bg-white w-full max-w-md rounded-3xl shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
            
            <div class="p-5 border-b border-slate-100 flex justify-between items-center">
                <span class="w-6"></span>
                <h2 class="text-base font-bold text-slate-900">Detail Aktivitas</h2>
                <button type="button" id="activity-modal-close" class="text-slate-400 hover:text-slate-800 transition-colors" aria-label="Tutup">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.8"><path d="M6 6l12 12M18 6 6 18"/></svg>
                </button>
            </div>

            
            <div class="p-6 overflow-y-auto flex flex-col gap-4">
                
                <div class="flex items-start justify-between gap-4">
                    <div class="w-12 h-12 border-2 border-dashed border-red-300 rounded-xl flex items-center justify-center text-[9px] font-bold text-[#cc3333]">QRIS</div>
                    <div class="text-right">
                        <p id="detail-date" class="text-xs text-slate-500">-</p>
                        <p id="detail-id" class="text-xs text-slate-400 mt-0.5">-</p>
                    </div>
                </div>

                
                <div class="flex items-start gap-3">
                    <span class="w-8 h-8 rounded-full bg-emerald-500 text-white flex items-center justify-center flex-shrink-0">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="2.2"><path d="m5 12 4 4 10-10"/></svg>
                    </span>
                    <div>
                        <p class="text-base font-bold text-emerald-600">Transaksi berhasil!</p>
                        <p id="detail-subtitle" class="text-xs text-slate-600 mt-0.5">-</p>
                    </div>
                </div>

                
                <div class="bg-red-50/70 border border-red-100 rounded-xl p-4 flex justify-between items-center">
                    <span class="text-sm font-semibold text-slate-700">Total Bayar</span>
                    <span id="detail-amount" class="text-lg font-extrabold text-slate-900">-</span>
                </div>

                
                <div class="flex justify-between text-xs py-2 border-b border-slate-100">
                    <span class="text-slate-500">Metode Pembayaran</span>
                    <span id="detail-method" class="font-semibold text-slate-800 text-right">Escrow ArenaHub (SmartPay)</span>
                </div>

                
                <div class="bg-slate-50 rounded-2xl p-4 flex flex-col gap-2.5 text-xs">
                    <p class="font-bold text-slate-700 mb-1">Detail Transaksi</p>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500">Nama Turnamen</span>
                        <span id="detail-name" class="font-medium text-slate-800 text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500">Kategori</span>
                        <span id="detail-category" class="font-medium text-slate-800 text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500">Status</span>
                        <span id="detail-status" class="font-medium text-slate-800 text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500">Tim / Peserta</span>
                        <span id="detail-team" class="font-medium text-slate-800 text-right">-</span>
                    </div>
                    <div class="flex items-start justify-between gap-3">
                        <span class="text-slate-500">Pool Prize</span>
                        <span id="detail-pool" class="font-semibold text-slate-900 text-right">-</span>
                    </div>
                </div>
            </div>

            
            <div class="p-5 border-t border-slate-100">
                <button type="button" id="detail-view-tournament"
                        class="w-full bg-[#cc3333] hover:bg-red-700 text-white font-bold py-3 rounded-xl text-sm uppercase tracking-wide transition-colors">
                    LIHAT TURNAMEN
                </button>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var items = Array.prototype.slice.call(document.querySelectorAll('.activity-item'));
            var groups = Array.prototype.slice.call(document.querySelectorAll('[data-group]'));
            var empty = document.getElementById('audit-empty');
            var activeCategory = 'Semua';
            var activeDate = 'all';

            var activePill = 'bg-slate-900 text-white px-4 py-1.5 rounded-full text-xs font-bold';
            var idlePill = 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50 px-4 py-1.5 rounded-full text-xs font-semibold';

            function applyFilters() {
                var total = 0;
                groups.forEach(function (group) {
                    var visible = 0;
                    group.querySelectorAll('.activity-item').forEach(function (item) {
                        var catOk = activeCategory === 'Semua' || item.getAttribute('data-category') === activeCategory;
                        var dateOk = activeDate === 'all' || item.getAttribute('data-date') === activeDate;
                        var show = catOk && dateOk;
                        item.classList.toggle('hidden', !show);
                        if (show) visible++;
                    });
                    group.classList.toggle('hidden', visible === 0);
                    total += visible;
                });
                if (empty) empty.classList.toggle('hidden', total !== 0);
            }

            // Category pills
            document.querySelectorAll('.filter-pill').forEach(function (pill) {
                pill.addEventListener('click', function () {
                    activeCategory = pill.getAttribute('data-filter');
                    document.querySelectorAll('.filter-pill').forEach(function (other) {
                        other.className = 'filter-pill ' + (other === pill ? activePill : idlePill);
                    });
                    applyFilters();
                });
            });

            // Date picker
            var dateBtn = document.getElementById('date-picker-btn');
            var dateMenu = document.getElementById('date-menu');
            if (dateBtn && dateMenu) {
                dateBtn.addEventListener('click', function (event) {
                    event.stopPropagation();
                    dateMenu.classList.toggle('hidden');
                });
                document.addEventListener('click', function (event) {
                    if (!dateMenu.contains(event.target) && !dateBtn.contains(event.target)) {
                        dateMenu.classList.add('hidden');
                    }
                });
                document.querySelectorAll('.date-option').forEach(function (option) {
                    option.addEventListener('click', function () {
                        activeDate = option.getAttribute('data-date');
                        dateBtn.textContent = option.textContent;
                        dateMenu.classList.add('hidden');
                        applyFilters();
                    });
                });
            }

            // Export visible log
            var exportBtn = document.getElementById('export-log-btn');
            if (exportBtn) {
                exportBtn.addEventListener('click', function () {
                    var lines = ['Audit Trail ArenaHub'];
                    items.forEach(function (item) {
                        if (item.classList.contains('hidden')) return;
                        var btn = item.querySelector('.activity-detail-btn');
                        if (!btn) return;
                        try {
                            var d = JSON.parse(btn.getAttribute('data-detail'));
                            lines.push([d.date, d.time, d.title, d.subtitle].join(' | '));
                        } catch (e) {}
                    });
                    var blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' });
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'audit-trail-arenahub.txt';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                });
            }

            // Modal
            var modal = document.getElementById('activity-modal');
            var closeBtn = document.getElementById('activity-modal-close');

            function setText(id, value) {
                var el = document.getElementById(id);
                if (el) el.textContent = value;
            }

            function openModal(data) {
                setText('detail-date', data.date + ' • ' + data.time);
                setText('detail-id', data.idTransaksi);
                setText('detail-subtitle', 'Pembayaran turnamen ke ' + data.title + '.');
                setText('detail-amount', data.totalBayar);
                setText('detail-method', data.metode);
                setText('detail-name', data.title);
                setText('detail-category', data.paket);
                setText('detail-status', data.status);
                setText('detail-team', data.peserta);
                setText('detail-pool', data.poolPrize);
                if (modal) {
                    modal.classList.remove('hidden');
                    modal.setAttribute('aria-hidden', 'false');
                    document.body.style.overflow = 'hidden';
                }
            }

            function closeModal() {
                if (modal) {
                    modal.classList.add('hidden');
                    modal.setAttribute('aria-hidden', 'true');
                    document.body.style.overflow = '';
                }
            }

            document.querySelectorAll('.activity-detail-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var raw = btn.getAttribute('data-detail');
                    if (!raw) return;
                    try { openModal(JSON.parse(raw)); } catch (e) {}
                });
            });

            if (closeBtn) closeBtn.addEventListener('click', closeModal);
            if (modal) {
                modal.addEventListener('click', function (event) {
                    if (event.target === modal) closeModal();
                });
            }
            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
            });

            var viewBtn = document.getElementById('detail-view-tournament');
            if (viewBtn) {
                viewBtn.addEventListener('click', function () {
                    window.location.href = '<?php echo e(route('admin.tournaments')); ?>';
                });
            }

            applyFilters();
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/superadmin/activities/index.blade.php ENDPATH**/ ?>