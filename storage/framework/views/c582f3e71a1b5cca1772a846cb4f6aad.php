<?php $__env->startSection('title', 'Dashboard Admin - ArenaHub'); ?>

<?php
    $statusStyle = [
        'Menunggu Review' => 'bg-terracotta-50 text-terracotta',
        'Diproses' => 'bg-charcoal/10 text-charcoal',
        'Dibayar' => 'bg-sage-50 text-sage-700',
    ];

    $tournamentStatusStyle = [
        'menunggu_verifikasi' => 'bg-amber-50 text-amber-700',
        'mencari_peserta' => 'bg-sage-50 text-sage-700',
        'berjalan' => 'bg-blue-50 text-blue-700',
        'selesai' => 'bg-charcoal/10 text-charcoal-500',
    ];
?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-terracotta">Super Admin</p>
                <h1 class="mt-1 font-sora text-2xl font-extrabold md:text-3xl">Wadah Dana ArenaHub</h1>
                <p class="mt-1 text-sm text-charcoal-500">Pantau saldo escrow, pencairan hadiah, dan komisi platform.</p>
            </div>
            <span class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-sage-100 bg-sage-50 px-3 py-2 text-xs font-semibold text-sage-700">
                <span class="h-1.5 w-1.5 rounded-full bg-sage"></span> Escrow aktif
            </span>
        </div>

        <?php if(session('success')): ?>
            <div class="mt-5 rounded-lg bg-sage-50 px-4 py-3 text-sm font-medium text-sage-700">
                <?php echo e(session('success')); ?>

            </div>
        <?php endif; ?>

        
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="rounded-xl bg-charcoal p-5 text-cream shadow-sm sm:col-span-2 lg:col-span-1">
                <p class="text-xs uppercase tracking-wide text-cream/60">Total Saldo Escrow</p>
                <p class="mt-2 font-sora text-2xl font-extrabold text-white">Rp <?php echo e(number_format($data['saldo_escrow'], 0, ',', '.')); ?></p>
                <p class="mt-2 text-[11px] text-sage-100">Dana terkunci &amp; aman</p>
            </div>
            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <p class="text-xs text-charcoal-400">Antrean Pencairan</p>
                <p class="mt-2 font-sora text-2xl font-extrabold text-terracotta"><?php echo e($data['antrean_pencairan']); ?></p>
                <p class="mt-2 text-[11px] text-charcoal-400">Menunggu review</p>
            </div>
            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <p class="text-xs text-charcoal-400">Pencairan Bulan Ini</p>
                <p class="mt-2 font-sora text-2xl font-extrabold">Rp <?php echo e(number_format($data['pencairan_bulan_ini'], 0, ',', '.')); ?></p>
                <p class="mt-2 text-[11px] text-charcoal-400">Total dibayarkan</p>
            </div>
            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <p class="text-xs text-charcoal-400">Komisi Platform</p>
                <p class="mt-2 font-sora text-2xl font-extrabold text-sage-700">Rp <?php echo e(number_format($data['komisi_platform'], 0, ',', '.')); ?></p>
                <p class="mt-2 text-[11px] text-charcoal-400">Bulan berjalan</p>
            </div>
        </div>

        <div class="mt-4 grid grid-cols-2 gap-4 sm:grid-cols-2 lg:grid-cols-2">
            <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                <p class="text-xs text-charcoal-400">Turnamen Aktif</p>
                <p class="mt-1 font-sora text-xl font-extrabold"><?php echo e($data['turnamen_aktif']); ?></p>
            </div>
            <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                <p class="text-xs text-charcoal-400">Total Pengguna</p>
                <p class="mt-1 font-sora text-xl font-extrabold"><?php echo e(number_format($data['total_pengguna'], 0, ',', '.')); ?></p>
            </div>
        </div>

        
        <div class="mt-8">
            <div class="mb-4 flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
                <div>
                    <h2 class="font-sora text-xl font-bold">Turnamen &amp; Status</h2>
                    <p class="mt-1 text-sm text-charcoal-500">Verifikasi pembayaran biaya platform sebelum turnamen terbit.</p>
                </div>

                <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar" id="admin-status-filter">
                    <button type="button" data-admin-status="menunggu_verifikasi"
                        class="shrink-0 rounded-lg border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold text-charcoal transition">
                        Menunggu Verifikasi
                    </button>
                    <button type="button" data-admin-status="mencari_peserta"
                        class="shrink-0 rounded-lg border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold text-charcoal transition hover:border-sage/40">
                        Mencari Peserta
                    </button>
                    <button type="button" data-admin-status="berjalan"
                        class="shrink-0 rounded-lg border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold text-charcoal transition hover:border-blue-300">
                        Berjalan
                    </button>
                    <button type="button" data-admin-status="selesai"
                        class="shrink-0 rounded-lg border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold text-charcoal transition hover:border-charcoal/30">
                        Selesai
                    </button>
                </div>
            </div>

            <?php if(count($data['turnamen']) === 0): ?>
                <div class="rounded-xl border border-dashed border-black/15 bg-white p-10 text-center text-sm text-charcoal-500">
                    Belum ada turnamen yang diajukan.
                </div>
            <?php else: ?>
                <div id="admin-turnamen-grid" class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <?php $__currentLoopData = $data['turnamen']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div data-tournament-status="<?php echo e($t['status']); ?>"
                            class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                            <div class="flex items-start justify-between gap-3">
                                <div>
                                    <span class="rounded-md bg-cream px-2 py-0.5 text-[11px] font-semibold text-charcoal-500"><?php echo e($t['game']); ?></span>
                                    <p class="mt-2 font-sora text-sm font-bold"><?php echo e($t['title']); ?></p>
                                    <p class="mt-0.5 text-xs text-charcoal-400">Diajukan <?php echo e($t['created_at']); ?></p>
                                </div>
                                <span class="shrink-0 rounded-md px-2 py-1 text-[11px] font-semibold <?php echo e($tournamentStatusStyle[$t['status']] ?? 'bg-cream text-charcoal-500'); ?>">
                                    <?php echo e($t['status_label']); ?>

                                </span>
                            </div>

                            <p class="mt-3 text-xs text-charcoal-400">
                                Kuota <?php echo e($t['quota']); ?> tim · Paket <?php echo e(ucfirst($t['package'])); ?>

                                · Rp <?php echo e(number_format($t['platform_fee'], 0, ',', '.')); ?>

                            </p>

                            <?php if($t['verified_by']): ?>
                                <p class="mt-1 text-[11px] text-sage-700">
                                    Diverifikasi <?php echo e($t['verified_by']); ?> · <?php echo e($t['verified_at']); ?>

                                </p>
                            <?php endif; ?>

                            <?php if($t['status'] === 'menunggu_verifikasi'): ?>
                                <button type="button" data-verify-action="<?php echo e(route('admin.verifikasi-turnamen', $t['id'])); ?>"
                                    data-verify-title="<?php echo e($t['title']); ?>"
                                    class="verify-btn mt-3 w-full rounded-lg bg-terracotta px-3 py-2 text-xs font-semibold text-white transition hover:bg-terracotta-700">
                                    Verifikasi &amp; Terbitkan
                                </button>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div id="admin-turnamen-empty" class="hidden rounded-xl border border-dashed border-black/15 bg-white p-8 text-center text-sm text-charcoal-500">
                    Tidak ada turnamen dengan status ini.
                </div>
            <?php endif; ?>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-3">
            
            <div class="lg:col-span-2">
                <div class="mb-4 flex items-center justify-between">
                    <h2 class="font-sora text-xl font-bold">Antrean Pencairan</h2>
                    <span class="text-xs text-charcoal-400"><?php echo e(count($data['pencairan'])); ?> permintaan</span>
                </div>

                <div class="overflow-hidden rounded-xl border border-black/5 bg-white shadow-sm">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm">
                            <thead class="border-b border-black/5 bg-cream text-xs uppercase tracking-wide text-charcoal-400">
                                <tr>
                                    <th class="px-4 py-3 font-semibold">Turnamen</th>
                                    <th class="px-4 py-3 font-semibold">Pemenang</th>
                                    <th class="px-4 py-3 font-semibold">Jumlah</th>
                                    <th class="px-4 py-3 font-semibold">Status</th>
                                    <th class="px-4 py-3 font-semibold">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-black/5">
                                <?php $__currentLoopData = $data['pencairan']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr class="hover:bg-cream/60">
                                        <td class="px-4 py-3">
                                            <p class="font-semibold"><?php echo e($row['turnamen']); ?></p>
                                            <p class="text-xs text-charcoal-400"><?php echo e($row['tanggal']); ?></p>
                                        </td>
                                        <td class="px-4 py-3 text-charcoal-500"><?php echo e($row['pemenang']); ?></td>
                                        <td class="px-4 py-3 font-mono font-semibold">Rp <?php echo e(number_format($row['jumlah'], 0, ',', '.')); ?></td>
                                        <td class="px-4 py-3">
                                            <span class="rounded-md px-2 py-1 text-[11px] font-semibold <?php echo e($statusStyle[$row['status']] ?? 'bg-cream text-charcoal-500'); ?>">
                                                <?php echo e($row['status']); ?>

                                            </span>
                                        </td>
                                        <td class="px-4 py-3">
                                            <?php if($row['status'] !== 'Dibayar'): ?>
                                                <form method="POST" action="<?php echo e(route('admin.cairkan-pencairan', $row['id'])); ?>"
                                                    onsubmit="return confirm('Cairkan hadiah ini dari escrow ke e-wallet pemenang?')">
                                                    <?php echo csrf_field(); ?>
                                                    <button type="submit" class="rounded-lg bg-sage px-3 py-1.5 text-[11px] font-semibold text-white transition hover:bg-sage-700">
                                                        Cairkan
                                                    </button>
                                                </form>
                                            <?php else: ?>
                                                <span class="text-[11px] text-charcoal-400">Selesai</span>
                                            <?php endif; ?>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            
            <div>
                <h2 class="mb-4 font-sora text-xl font-bold">Aktivitas Terbaru</h2>
                <div class="space-y-3 rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                    <?php $__currentLoopData = $data['aktivitas']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $akt): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-start gap-3">
                            <span class="mt-0.5 grid h-8 w-8 shrink-0 place-items-center rounded-lg <?php echo e($akt['nominal'] >= 0 ? 'bg-sage-50 text-sage-700' : 'bg-terracotta-50 text-terracotta'); ?>">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                    <?php if($akt['nominal'] >= 0): ?>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5-7.5 7.5m0 0L4.5 12" />
                                    <?php else: ?>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 19.5v-15m0 0 7.5 7.5M12 4.5 4.5 12" />
                                    <?php endif; ?>
                                </svg>
                            </span>
                            <div class="flex-1">
                                <p class="text-sm font-medium leading-snug"><?php echo e($akt['teks']); ?></p>
                                <p class="mt-0.5 text-xs text-charcoal-400"><?php echo e($akt['waktu']); ?></p>
                            </div>
                            <span class="text-xs font-semibold <?php echo e($akt['nominal'] >= 0 ? 'text-sage-700' : 'text-terracotta'); ?>">
                                <?php echo e($akt['nominal'] >= 0 ? '+' : '-'); ?>Rp <?php echo e(number_format(abs($akt['nominal']), 0, ',', '.')); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>

                <div class="mt-3 flex items-start gap-2 rounded-xl bg-sage-50 p-3 text-xs leading-relaxed text-sage-700">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    Semua pencairan diverifikasi manual sebelum dana keluar dari escrow.
                </div>
            </div>
        </div>

        
        <div id="verify-modal" class="fixed inset-0 z-50 hidden items-center justify-center bg-charcoal/50 p-4">
            <div class="w-full max-w-md rounded-xl bg-white p-5 shadow-xl">
                <h3 class="font-sora text-lg font-bold text-charcoal">Verifikasi Pembayaran</h3>
                <p class="mt-2 text-sm leading-relaxed text-charcoal-500">
                    Apakah pembayaran biaya platform (Rp 50.000) sudah masuk? Verifikasi ini akan mengubah status menjadi 'Mencari Peserta'.
                </p>
                <p id="verify-tournament-title" class="mt-3 rounded-lg bg-cream px-3 py-2 text-sm font-semibold text-charcoal"></p>

                <form method="POST" id="verify-form" class="mt-4 flex flex-col gap-2 sm:flex-row sm:justify-end">
                    <?php echo csrf_field(); ?>
                    <button type="button" id="verify-cancel"
                        class="rounded-lg border border-black/10 bg-white px-4 py-2 text-sm font-semibold text-charcoal transition hover:bg-cream">
                        Batal
                    </button>
                    <button type="submit"
                        class="rounded-lg bg-terracotta px-4 py-2 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                        Ya, Verifikasi
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var buttons = document.querySelectorAll('[data-admin-status]');
            var cards = document.querySelectorAll('[data-tournament-status]');
            var empty = document.getElementById('admin-turnamen-empty');
            if (!buttons.length) return;

            var activeStatus = 'menunggu_verifikasi';
            var activeClasses = ['border-terracotta', 'bg-terracotta', 'text-white'];
            var inactiveClasses = ['border-black/10', 'bg-white', 'text-charcoal'];

            function applyFilter() {
                var visible = 0;

                cards.forEach(function (card) {
                    var show = card.dataset.tournamentStatus === activeStatus;
                    card.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                buttons.forEach(function (btn) {
                    var on = btn.dataset.adminStatus === activeStatus;
                    (on ? activeClasses : inactiveClasses).forEach(function (c) { btn.classList.add(c); });
                    (on ? inactiveClasses : activeClasses).forEach(function (c) { btn.classList.remove(c); });
                });

                if (empty) empty.classList.toggle('hidden', visible !== 0);
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeStatus = btn.dataset.adminStatus;
                    applyFilter();
                });
            });

            applyFilter();
        })();

        (function () {
            var modal = document.getElementById('verify-modal');
            var form = document.getElementById('verify-form');
            var title = document.getElementById('verify-tournament-title');
            var cancel = document.getElementById('verify-cancel');
            if (!modal || !form || !title || !cancel) return;

            document.querySelectorAll('.verify-btn').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    form.action = btn.dataset.verifyAction;
                    title.textContent = btn.dataset.verifyTitle;
                    modal.classList.remove('hidden');
                    modal.classList.add('flex');
                });
            });

            cancel.addEventListener('click', function () {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\admin\dashboard.blade.php ENDPATH**/ ?>