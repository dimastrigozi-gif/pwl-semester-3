<?php $__env->startSection('title', 'Aktivitas — ArenaHub'); ?>
<?php $__env->startSection('description', 'Riwayat aktivitas dan transaksi turnamen ArenaHub.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $items = [
            [
                'id' => 1,
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'category' => 'PREMIUM',
                'date_label' => 'Sabtu, 20 Desember 2026',
                'date_short' => '20 Des 2026',
                'time' => '16:36',
                'month' => 'Desember',
                'status' => 'Buka Pendaftaran · Sisa 1 Slot (15/16 tim)',
                'status_color' => 'text-emerald-600',
                'amount' => 'Rp 5.000.000',
                'method' => 'Escrow ArenaHub (SmartPay)',
                'detail_status' => 'Buka Pendaftaran',
                'team_info' => '15/16 tim terdaftar',
            ],
            [
                'id' => 2,
                'title' => 'MLBB Legends Cup — Premium 8 Team',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'category' => 'PREMIUM',
                'date_label' => 'Minggu, 21 Desember 2026',
                'date_short' => '21 Des 2026',
                'time' => '14:10',
                'month' => 'Desember',
                'status' => 'Sedang berjalan di: Round 2 (Semifinal) · Live Now (8/8 tim)',
                'status_color' => 'text-red-500',
                'amount' => 'Rp 3.000.000',
                'method' => 'Escrow ArenaHub (SmartPay)',
                'detail_status' => 'Berjalan',
                'team_info' => '8/8 tim (penuh)',
            ],
            [
                'id' => 3,
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'mark' => 'EFB',
                'mark_class' => 'bg-amber-50 text-amber-700',
                'category' => 'PROMOSI',
                'date_label' => 'Sabtu, 27 Desember 2026',
                'date_short' => '27 Des 2026',
                'time' => '10:05',
                'month' => 'Desember',
                'status' => 'Buka Pendaftaran · Sisa 1 Slot (15/16 tim)',
                'status_color' => 'text-emerald-600',
                'amount' => 'Rp 1.500.000',
                'method' => 'Escrow ArenaHub (SmartPay)',
                'detail_status' => 'Buka Pendaftaran',
                'team_info' => '15/16 tim terdaftar',
            ],
            [
                'id' => 4,
                'title' => 'TURNAMEN MLBB POLIWANGI CUP',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'category' => 'PROMOSI',
                'date_label' => 'Minggu, 28 Desember 2026',
                'date_short' => '28 Des 2026',
                'time' => '09:30',
                'month' => 'Desember',
                'status' => 'Buka Pendaftaran (4/8 tim)',
                'status_color' => 'text-emerald-600',
                'amount' => 'Rp 1.100.000',
                'method' => 'Escrow ArenaHub (SmartPay)',
                'detail_status' => 'Buka Pendaftaran',
                'team_info' => '4/8 tim terdaftar',
            ],
            [
                'id' => 5,
                'title' => 'Turnamen Reguler 16 Tim',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'category' => 'REGULER',
                'date_label' => 'Sabtu, 3 Januari 2027',
                'date_short' => '3 Jan 2027',
                'time' => '13:45',
                'month' => 'Januari',
                'status' => 'Sedang berjalan di: Round 2 (Semifinal) · Live Now (16/16 tim)',
                'status_color' => 'text-red-500',
                'amount' => 'Rp 330.000',
                'method' => 'Escrow ArenaHub (SmartPay)',
                'detail_status' => 'Berjalan',
                'team_info' => '16/16 tim (penuh)',
            ],
            [
                'id' => 6,
                'title' => 'Turnamen Reguler 8 Tim',
                'mark' => 'ML',
                'mark_class' => 'bg-pink-50 text-pink-600',
                'category' => 'REGULER',
                'date_label' => 'Minggu, 4 Januari 2027',
                'date_short' => '4 Jan 2027',
                'time' => '16:36',
                'month' => 'Januari',
                'status' => 'Selesai (8/8 tim)',
                'status_color' => 'text-slate-500',
                'amount' => 'Rp 250.000',
                'method' => 'Escrow ArenaHub (SmartPay)',
                'detail_status' => 'Selesai',
                'team_info' => '8/8 tim (selesai)',
            ],
        ];
    ?>

    <div>
        
        <div class="mb-4 flex flex-wrap items-start justify-between gap-3">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Aktivitas</h1>
                <p class="mt-1 text-xs text-gray-500">Riwayat aktivitas dan transaksi turnamen ArenaHub.</p>
            </div>
            <button type="button" id="activity-export" class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 bg-white text-gray-500 shadow-sm transition-colors hover:bg-slate-50 hover:text-gray-800" aria-label="Ekspor aktivitas" title="Ekspor">
                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.8">
                    <path d="M12 3v12"/>
                    <path d="m7 11 5 5 5-5"/>
                    <path d="M5 19h14"/>
                </svg>
            </button>
        </div>

        
        <div class="mb-5 flex items-center gap-3">
            <label class="flex flex-1 items-center gap-3 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-sm text-gray-500 shadow-sm">
                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 flex-shrink-0 text-gray-400" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                <input type="search" id="activity-search" placeholder="Cari turnamen atau aktivitas..." class="w-full bg-transparent text-sm text-gray-700 placeholder:text-gray-400 focus:outline-none">
            </label>
            <button type="button" id="activity-filter-btn" class="grid h-10 w-10 flex-shrink-0 place-items-center rounded-full border border-slate-200 bg-white text-gray-500 shadow-sm transition-colors hover:bg-slate-50 hover:text-gray-800" aria-label="Filter" title="Filter">
                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.8">
                    <path d="M4 5h16M7 12h10M10 19h4"/>
                </svg>
            </button>
        </div>

        
        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm ">
            <div id="activity-list">
                <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <article class="activity-item border-b border-slate-100"
                            
                             data-search="<?php echo e(strtolower($item['title'].' '.$item['category'].' '.$item['status'].' '.$item['amount'].' '.$item['date_label'])); ?>">
                        <div class="px-4 md:px-6 py-4 flex items-start gap-3 sm:gap-4">
                            <div class="grid h-11 w-11 flex-shrink-0 place-items-center rounded-xl <?php echo e($item['mark_class']); ?> text-[12px] font-extrabold tracking-tight">
                                <?php echo e($item['mark']); ?>

                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <h2 class="text-[14px] sm:text-[15px] font-bold text-slate-900 leading-snug"><?php echo e($item['title']); ?></h2>
                                        <p class="mt-1 text-[11px] text-slate-500"><?php echo e($item['date_short']); ?> &bull; <?php echo e($item['time']); ?></p>
                                    </div>
                                    <div class="flex-shrink-0 text-right">
                                        <p class="text-[13px] sm:text-sm font-bold text-slate-900 whitespace-nowrap"><?php echo e($item['amount']); ?></p>
                                        <p class="mt-1 text-[10px] font-semibold <?php echo e($item['status_color']); ?>"><?php echo e($item['category']); ?></p>
                                    </div>
                                </div>

                                <p class="mt-2 text-[11px] text-slate-500 leading-relaxed"><?php echo e($item['status']); ?></p>

                                <button type="button"
                                        class="activity-detail-btn mt-3 flex w-full items-center justify-between gap-3 rounded-lg border border-slate-200 bg-slate-50 px-3 py-2.5 text-left transition-colors hover:bg-slate-100"
                                        data-detail='<?php echo json_encode($item, 15, 512) ?>'>
                                    <span class="text-[12px] font-semibold text-[#cc3333]">Lihat detail</span>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-slate-400" stroke="currentColor" stroke-width="1.8"><path d="m9 6 6 6-6 6"/></svg>
                                </button>
                            </div>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <div id="activity-empty" class="hidden px-6 py-14 text-center">
                <div class="mx-auto grid h-12 w-12 place-items-center rounded-full bg-slate-100 text-slate-400">
                    <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6" stroke="currentColor" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                </div>
                <p class="mt-3 text-sm font-semibold text-slate-600">Aktivitas tidak ditemukan.</p>
                <p class="mt-1 text-xs text-slate-400">Coba bulan lain atau ubah kata kunci pencarian.</p>
            </div>
        </div>
    </div>

    
    <div id="activity-modal" class="fixed inset-0 z-50 hidden" aria-hidden="true">
        <div id="activity-modal-backdrop" class="absolute inset-0 bg-slate-900/45"></div>
        <div class="relative flex min-h-full items-end sm:items-center justify-center p-0 sm:p-4">
            <div class="relative w-full sm:max-w-[460px] bg-[#F3F6FA] sm:rounded-2xl rounded-t-2xl shadow-2xl max-h-[92vh] overflow-y-auto">
                
                <div class="sticky top-0 z-10 flex items-center justify-between bg-[#F3F6FA]/95 px-5 py-4 backdrop-blur sm:rounded-t-2xl">
                    <div class="w-9"></div>
                    <p class="text-sm font-semibold text-slate-700">Detail Aktivitas</p>
                    <button type="button" id="activity-modal-close" class="grid h-9 w-9 place-items-center rounded-full text-slate-500 hover:bg-slate-200/70 transition-colors" aria-label="Tutup">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.8"><path d="M6 6l12 12M18 6 6 18"/></svg>
                    </button>
                </div>

                <div class="px-5 pb-6">
                    
                    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                        <div class="px-5 pt-5 pb-4">
                            
                            <div class="flex items-start justify-between gap-4">
                                <div class="relative grid h-14 w-14 place-items-center rounded-xl border-2 border-slate-200 bg-slate-50">
                                    <span class="absolute -top-1 -left-1 h-3 w-3 border-t-2 border-l-2 border-[#cc3333] rounded-tl-sm"></span>
                                    <span class="absolute -top-1 -right-1 h-3 w-3 border-t-2 border-r-2 border-[#cc3333] rounded-tr-sm"></span>
                                    <span class="absolute -bottom-1 -left-1 h-3 w-3 border-b-2 border-l-2 border-[#cc3333] rounded-bl-sm"></span>
                                    <span class="absolute -bottom-1 -right-1 h-3 w-3 border-b-2 border-r-2 border-[#cc3333] rounded-br-sm"></span>
                                    <span class="text-[10px] font-extrabold tracking-wide text-[#cc3333]">QRIS</span>
                                </div>
                                <div class="text-right">
                                    <p id="detail-date" class="text-[11px] text-slate-500">-</p>
                                    <p id="detail-id" class="mt-1 text-[11px] font-medium text-slate-400">ID ARENAHUB ••••0000</p>
                                </div>
                            </div>

                            <div class="mt-5 flex items-start gap-3">
                                <span class="mt-0.5 grid h-7 w-7 flex-shrink-0 place-items-center rounded-full bg-emerald-500 text-white">
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="2"><path d="m5 12 4 4 10-10"/></svg>
                                </span>
                                <div>
                                    <p class="text-[15px] font-bold text-emerald-600">Transaksi berhasil!</p>
                                    <p id="detail-subtitle" class="mt-1 text-[13px] text-slate-600">Pembayaran turnamen ke -</p>
                                </div>
                            </div>

                            
                            <div class="mt-4 flex items-center justify-between gap-3 rounded-xl border border-red-100 bg-red-50/60 px-4 py-3">
                                <span class="text-sm font-medium text-slate-700">Total Bayar</span>
                                <span class="flex items-center gap-1.5 text-sm font-extrabold text-slate-900">
                                    <span id="detail-amount">Rp 0</span>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-slate-400" stroke="currentColor" stroke-width="1.8"><path d="m9 6 6 6-6 6"/></svg>
                                </span>
                            </div>

                            <div class="mt-4 flex items-center justify-between gap-3 py-2">
                                <span class="text-[13px] text-slate-500">Metode Pembayaran</span>
                                <span id="detail-method" class="text-[13px] font-semibold text-slate-800 text-right">-</span>
                            </div>

                            <div class="border-t border-dashed border-slate-200"></div>

                            
                            <button type="button" id="detail-toggle" class="flex w-full items-center justify-between gap-3 py-3 text-left">
                                <span class="text-[13px] font-semibold text-slate-800">Detail Transaksi</span>
                                <svg id="detail-toggle-icon" viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-slate-400 transition-transform" stroke="currentColor" stroke-width="1.8"><path d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div id="detail-extra" class="hidden pb-3">
                                <div class="space-y-2.5 rounded-xl bg-slate-50 px-4 py-3 text-[12px]">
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

                            <button type="button" id="detail-view-tournament" class="mt-2 flex w-full items-center justify-center rounded-xl bg-[#cc3333] px-4 py-3 text-sm font-bold tracking-wide text-white shadow-sm hover:bg-[#b52d2d] transition-colors">
                                LIHAT TURNAMEN
                            </button>
                        </div>

                        
                        <div class="relative h-5 bg-white">
                            <div class="absolute inset-x-0 bottom-0 h-5" style="background: radial-gradient(circle at 10px -5px, transparent 12px, #F3F6FA 13px); background-size: 20px 20px; background-position: 0 0;"></div>
                        </div>
                    </div>

                    
                    <div class="mx-4 -mt-1 rounded-b-xl border border-t-0 border-slate-200 bg-white/80 px-4 py-3">
                        <div class="flex items-center justify-between text-[10px] text-slate-400">
                            <span>ArenaHub &bull; Bukti aktivitas turnamen</span>
                            <span id="detail-receipt-id">#AH-0000</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var items = Array.prototype.slice.call(document.querySelectorAll('.activity-item'));
            var search = document.getElementById('activity-search');
            var empty = document.getElementById('activity-empty');

            function applyFilter() {
                var query = (search && search.value ? search.value : '').trim().toLowerCase();
                var visible = 0;
                items.forEach(function (item) {
                    var haystack = (item.getAttribute('data-search') || '').toLowerCase();
                    var show = query === '' || haystack.indexOf(query) !== -1;
                    item.classList.toggle('hidden', !show);
                    if (show) visible++;
                });
                if (empty) empty.classList.toggle('hidden', visible !== 0);
            }

            if (search) search.addEventListener('input', applyFilter);

            // Export (download visible list as plain text)
            var exportBtn = document.getElementById('activity-export');
            if (exportBtn) {
                exportBtn.addEventListener('click', function () {
                    var lines = ['Aktivitas ArenaHub'];
                    items.forEach(function (item) {
                        if (item.classList.contains('hidden')) return;
                        var btn = item.querySelector('.activity-detail-btn');
                        if (!btn) return;
                        try {
                            var d = JSON.parse(btn.getAttribute('data-detail'));
                            lines.push([d.date_label, d.time, d.title, d.status, d.amount].join(' | '));
                        } catch (e) {}
                    });
                    var blob = new Blob([lines.join('\n')], { type: 'text/plain;charset=utf-8' });
                    var url = URL.createObjectURL(blob);
                    var a = document.createElement('a');
                    a.href = url;
                    a.download = 'aktivitas-arenahub.txt';
                    document.body.appendChild(a);
                    a.click();
                    document.body.removeChild(a);
                    URL.revokeObjectURL(url);
                });
            }

            // Modal
            var modal = document.getElementById('activity-modal');
            var backdrop = document.getElementById('activity-modal-backdrop');
            var closeBtn = document.getElementById('activity-modal-close');
            var detailToggle = document.getElementById('detail-toggle');
            var detailExtra = document.getElementById('detail-extra');
            var detailToggleIcon = document.getElementById('detail-toggle-icon');

            function setText(id, value) {
                var el = document.getElementById(id);
                if (el) el.textContent = value;
            }

            function openModal(data) {
                setText('detail-date', (data.date_short || data.date_label) + ' • ' + data.time);
                setText('detail-id', 'ID ARENAHUB ••••' + String(8000 + Number(data.id || 0)).slice(-4));
                setText('detail-subtitle', 'Pembayaran turnamen ke ' + data.title + '.');
                setText('detail-amount', data.amount);
                setText('detail-method', data.method);
                setText('detail-name', data.title);
                setText('detail-category', data.category);
                setText('detail-status', data.detail_status);
                setText('detail-team', data.team_info);
                setText('detail-pool', data.amount);
                setText('detail-receipt-id', '#AH-' + String(data.id || 0).padStart(4, '0'));
                if (detailExtra) detailExtra.classList.add('hidden');
                if (detailToggleIcon) detailToggleIcon.style.transform = '';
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
            if (backdrop) backdrop.addEventListener('click', closeModal);
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape' && modal && !modal.classList.contains('hidden')) closeModal();
            });

            if (detailToggle && detailExtra) {
                detailToggle.addEventListener('click', function () {
                    var willOpen = detailExtra.classList.contains('hidden');
                    detailExtra.classList.toggle('hidden');
                    if (detailToggleIcon) detailToggleIcon.style.transform = willOpen ? 'rotate(180deg)' : '';
                });
            }

            var viewBtn = document.getElementById('detail-view-tournament');
            if (viewBtn) {
                viewBtn.addEventListener('click', function () {
                    window.location.href = '<?php echo e(route('admin.tournaments')); ?>';
                });
            }

            applyFilter();
        })();
    </script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.admin-panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\pwl-semester-3\resources\views/pages/admin/activity.blade.php ENDPATH**/ ?>