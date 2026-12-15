<?php $__env->startSection('title', 'Detail Turnamen — ArenaHub'); ?>
<?php $__env->startSection('description', 'Detail operasional turnamen ArenaHub.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $id = (int) request()->route('id');
        $statusParam = request()->query('status');

        $catalog = [
            1 => [
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'organizer' => 'UKM Poliwangi',
                'game' => 'Mobile Legends',
                'teams' => 16,
                'registered' => 15,
                'paket' => 'Premium',
                'biaya_paket' => 2000000,
                'pendaftaran' => 500000,
                'pool' => 5000000,
                'status' => 'mencari_peserta',
            ],
            2 => [
                'title' => 'MLBB Legends Cup — Premium 8 Team',
                'organizer' => 'UKM Poliwangi',
                'game' => 'Mobile Legends',
                'teams' => 8,
                'registered' => 8,
                'paket' => 'Premium',
                'biaya_paket' => 2000000,
                'pendaftaran' => 500000,
                'pool' => 3000000,
                'status' => 'berjalan',
            ],
            3 => [
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'organizer' => 'UKM RPB',
                'game' => 'eFootball',
                'teams' => 16,
                'registered' => 15,
                'paket' => 'Promosi',
                'biaya_paket' => 750000,
                'pendaftaran' => 500000,
                'pool' => 1500000,
                'status' => 'mencari_peserta',
            ],
            4 => [
                'title' => 'TURNAMEN MLBB POLIWANGI CUP',
                'organizer' => 'UKM Poliwangi',
                'game' => 'Mobile Legends',
                'teams' => 8,
                'registered' => 4,
                'paket' => 'Promosi',
                'biaya_paket' => 750000,
                'pendaftaran' => 500000,
                'pool' => 1100000,
                'status' => 'mencari_peserta',
            ],
            5 => [
                'title' => 'Turnamen Reguler 16 Tim',
                'organizer' => 'ArenaHub',
                'game' => 'Mobile Legends',
                'teams' => 16,
                'registered' => 16,
                'paket' => 'Reguler',
                'biaya_paket' => 500000,
                'pendaftaran' => 500000,
                'pool' => 330000,
                'status' => 'berjalan',
            ],
            6 => [
                'title' => 'Turnamen Reguler 8 Tim',
                'organizer' => 'ArenaHub',
                'game' => 'Mobile Legends',
                'teams' => 8,
                'registered' => 8,
                'paket' => 'Reguler',
                'biaya_paket' => 500000,
                'pendaftaran' => 500000,
                'pool' => 250000,
                'status' => 'dana_siap',
            ],
        ];

        $data = $catalog[$id] ?? $catalog[1];

        $statusAliases = [
            'menunggu' => 'menunggu',
            'menunggu_verifikasi' => 'menunggu',
            'mencari_peserta' => 'mencari_peserta',
            'berjalan' => 'berjalan',
            'dana_siap' => 'dana_siap',
            'dana_siap_dicairkan' => 'dana_siap',
            'selesai' => 'selesai',
        ];

        $status = $statusAliases[$statusParam] ?? $data['status'];

        $stages = ['Menunggu Verifikasi', 'Mencari Peserta', 'Berjalan', 'Dana Siap Dicairkan', 'Selesai'];
        $stageIndex = [
            'menunggu' => 1,
            'mencari_peserta' => 2,
            'berjalan' => 3,
            'dana_siap' => 4,
            'selesai' => 5,
        ][$status];

        $statusLabel = [
            'menunggu' => 'Menunggu Verifikasi',
            'mencari_peserta' => 'Mencari Peserta',
            'berjalan' => 'Berjalan',
            'dana_siap' => 'Dana Siap Dicairkan',
            'selesai' => 'Selesai',
        ][$status];

        $statusClass = [
            'menunggu' => 'bg-amber-100 text-amber-700',
            'mencari_peserta' => 'bg-green-100 text-green-700',
            'berjalan' => 'bg-red-100 text-red-600',
            'dana_siap' => 'bg-blue-100 text-blue-700',
            'selesai' => 'bg-slate-100 text-slate-600',
        ][$status];

        $rupiah = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.');

        $isVerified = in_array($status, ['mencari_peserta', 'berjalan', 'dana_siap', 'selesai'], true);
        $showOperational = $isVerified;

        $prizeRows = [
            ['label' => 'Juara 1', 'percent' => 60, 'nominal' => (int) round($data['pool'] * 0.6)],
            ['label' => 'Juara 2', 'percent' => 30, 'nominal' => (int) round($data['pool'] * 0.3)],
            ['label' => 'Juara 3', 'percent' => 10, 'nominal' => (int) round($data['pool'] * 0.1)],
        ];

        $winners = [
            'Juara 1' => 'RRQ Kazu',
            'Juara 2' => 'EVOS Legends',
            'Juara 3' => 'ONIC Esports',
        ];

        $teamPool = [
            ['name' => 'RRQ Kazu', 'captain' => 'Rizky Pratama', 'game_id' => 'ML-889201'],
            ['name' => 'EVOS Legends', 'captain' => 'Dimas Wijaya', 'game_id' => 'ML-771204'],
            ['name' => 'ONIC Esports', 'captain' => 'Bagas Pratama', 'game_id' => 'ML-662871'],
            ['name' => 'Bigetron Alpha', 'captain' => 'Fajar Nugroho', 'game_id' => 'ML-551190'],
            ['name' => 'Alter Ego', 'captain' => 'Candra Saputra', 'game_id' => 'ML-440312'],
            ['name' => 'Geek Fam', 'captain' => 'Yoga Pangestu', 'game_id' => 'ML-338820'],
            ['name' => 'Rebellion Zion', 'captain' => 'Aldi Firmansyah', 'game_id' => 'ML-227745'],
            ['name' => 'Aura Fire', 'captain' => 'Wahyu Setiawan', 'game_id' => 'ML-116603'],
            ['name' => 'SMG Team', 'captain' => 'Arif Hidayat', 'game_id' => 'ML-990214'],
            ['name' => 'Louvre Esports', 'captain' => 'Teguh Santoso', 'game_id' => 'ML-881155'],
            ['name' => 'Dewa United', 'captain' => 'Eko Prasetyo', 'game_id' => 'ML-772266'],
            ['name' => 'Red Bulls', 'captain' => 'Hendra Gunawan', 'game_id' => 'ML-663377'],
            ['name' => 'Nangka FC', 'captain' => 'Bima Kurniawan', 'game_id' => 'ML-554488'],
            ['name' => 'Veteran MLBB', 'captain' => 'Rudi Hartono', 'game_id' => 'ML-445599'],
            ['name' => 'Sultan Esports', 'captain' => 'Andre Putra', 'game_id' => 'ML-336610'],
            ['name' => 'Titan Army', 'captain' => 'Sandi Permana', 'game_id' => 'ML-227721'],
        ];
        $participants = array_slice($teamPool, 0, max(0, min($data['registered'], count($teamPool))));

        $slotText = $data['registered'].'/'.$data['teams'];
        $sisaSlot = max(0, $data['teams'] - $data['registered']);
        $slotSub = $sisaSlot === 0 ? 'Slot penuh, semua sudah bayar' : 'Sisa '.$sisaSlot.' slot, peserta lama bayar';

        $roundLabel = [
            'mencari_peserta' => '—',
            'berjalan' => 'Semifinal',
            'dana_siap' => 'Final selesai',
            'selesai' => 'Turnamen selesai',
            'menunggu' => '—',
        ][$status];
        $roundSub = [
            'mencari_peserta' => 'Belum dimulai',
            'berjalan' => 'Round 2 dari 3',
            'dana_siap' => 'Menunggu pencairan',
            'selesai' => 'Seluruh babak selesai',
            'menunggu' => 'Menunggu verifikasi',
        ][$status];

        $bracketStatus = [
            'mencari_peserta' => 'Menunggu publish',
            'berjalan' => 'Live berjalan',
            'dana_siap' => 'Bracket selesai',
            'selesai' => 'Bracket selesai',
            'menunggu' => 'Belum tersedia',
        ][$status];

        $matches = [
            ['round' => 'Semifinal 1', 'a' => 'RRQ Kazu', 'sa' => 2, 'b' => 'ONIC Esports', 'sb' => 0],
            ['round' => 'Semifinal 2', 'a' => 'EVOS Legends', 'sa' => 1, 'b' => 'Bigetron Alpha', 'sb' => 2],
            ['round' => 'Final', 'a' => 'RRQ Kazu', 'sa' => 3, 'b' => 'Bigetron Alpha', 'sb' => 1],
        ];
    ?>

    <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
        <div class="min-w-0">
            <a href="<?php echo e(route('admin.tournaments')); ?>" class="mb-1 inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition-colors hover:text-[#cc3333]">
                <span aria-hidden="true">←</span> Kelola Turnamen
            </a>
            <h1 class="truncate text-2xl font-bold text-slate-900"><?php echo e($data['title']); ?></h1>
            <p class="mt-1 text-xs text-slate-500">Penyelenggara: <?php echo e($data['organizer']); ?> · <?php echo e($data['game']); ?> / <?php echo e($data['teams']); ?> tim</p>
        </div>
        <span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] <?php echo e($statusClass); ?>">
            <?php echo e($statusLabel); ?>

        </span>
    </div>

    
    <div class="mb-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-5 shadow-sm" data-stepper>
        <div class="flex min-w-[640px] items-start gap-2">
            <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $reached = ($i + 1) <= $stageIndex; ?>
                <div class="flex-1" data-stage="<?php echo e($i + 1); ?>">
                    <div class="h-1.5 rounded-full <?php echo e($reached ? 'bg-[#cc3333]' : 'bg-slate-200'); ?>"></div>
                    <p class="mt-2 whitespace-nowrap text-center text-xs font-semibold <?php echo e($reached ? 'font-bold text-slate-900' : 'text-slate-400'); ?>">
                        <?php echo e($label); ?>

                    </p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    
    <?php if(in_array($status, ['menunggu', 'mencari_peserta'], true)): ?>
        <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-base font-bold text-slate-900">Data pengajuan</h2>
                <div class="divide-y divide-slate-100 text-sm">
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <span class="text-slate-500">Turnamen</span>
                        <span class="text-right font-bold text-slate-900"><?php echo e($data['title']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <span class="text-slate-500">Penyelenggara</span>
                        <span class="text-right font-medium text-slate-900"><?php echo e($data['organizer']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <span class="text-slate-500">Game / Tim</span>
                        <span class="text-right font-medium text-slate-900"><?php echo e($data['game']); ?> / <?php echo e($data['teams']); ?> tim</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <span class="text-slate-500">Paket</span>
                        <span class="text-right font-medium text-slate-900"><?php echo e($data['paket']); ?></span>
                    </div>
                    <div class="my-1.5 flex items-center justify-between gap-3 rounded-lg border border-red-100 bg-red-50/70 px-3 py-2.5">
                        <span class="font-medium text-slate-600">Biaya paket</span>
                        <span class="text-right font-bold text-[#cc3333]"><?php echo e($rupiah($data['biaya_paket'])); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <span class="text-slate-500">Biaya pendaftaran</span>
                        <span class="text-right font-medium text-slate-900"><?php echo e($rupiah($data['pendaftaran'])); ?> / tim</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 py-2.5">
                        <span class="text-slate-500">Hadiah</span>
                        <span class="text-right font-bold text-slate-900"><?php echo e($rupiah($data['pool'])); ?></span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div>
                    <h2 class="mb-2 text-base font-bold text-slate-900">Bukti pembayaran</h2>
                    <p class="mb-2 text-xs text-slate-500">Bukti transfer</p>
                    <div class="mb-4 flex h-44 w-full items-center justify-center rounded-xl bg-slate-100 text-sm text-slate-400">
                        Area preview bukti transfer
                    </div>
                </div>

                <?php if($status === 'menunggu'): ?>
                    <div class="flex gap-3">
                        <a href="<?php echo e(route('admin.turnamen-detail', ['id' => $id, 'status' => 'mencari_peserta'])); ?>"
                           class="rounded-xl bg-[#cc3333] px-5 py-2.5 text-sm font-semibold text-white transition-colors hover:bg-red-700">
                            Verifikasi &amp; Publikasikan
                        </a>
                        <a href="<?php echo e(route('admin.tournaments')); ?>"
                           class="rounded-xl border border-red-200 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 transition-colors hover:bg-red-50">
                            Tolak
                        </a>
                    </div>
                <?php else: ?>
                    <div class="flex items-center gap-2 rounded-xl border border-green-200 bg-green-50 px-4 py-2.5 text-sm font-semibold text-green-700">
                        <span aria-hidden="true">✓</span> Pembayaran terverifikasi · turnamen sudah dipublikasikan
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>

    
    <?php if($showOperational): ?>
        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Tim Terdaftar</p>
                <p class="mt-1 text-2xl font-bold text-slate-900"><?php echo e($slotText); ?></p>
                <p class="text-xs text-slate-400"><?php echo e($slotSub); ?></p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Babak Saat Ini</p>
                <p class="mt-1 text-2xl font-bold text-slate-900"><?php echo e($roundLabel); ?></p>
                <p class="text-xs text-slate-400"><?php echo e($roundSub); ?></p>
            </div>
            <div class="rounded-xl bg-[#1F1A17] p-4 text-white shadow-md">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-white/60">Escrow Ditahan</p>
                <p class="mt-1 text-2xl font-bold"><?php echo e($rupiah($data['pool'])); ?></p>
                <p class="text-xs text-white/50">Ditahan selama turnamen berjalan</p>
            </div>
            <div class="rounded-xl border border-slate-200 bg-white p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Pool Prize</p>
                <p class="mt-1 text-2xl font-bold text-slate-900"><?php echo e($rupiah($data['pool'])); ?></p>
                <p class="text-xs text-slate-400">Dibagikan ke juara 1, 2, dan 3</p>
            </div>
        </div>

        
        <div class="mb-4 flex flex-wrap gap-2" data-detail-tabs>
            <button type="button" data-detail-tab="bracket"
                    class="rounded-full bg-slate-900 px-4 py-2 text-xs font-semibold text-white">
                Bracket &amp; Hadiah
            </button>
            <button type="button" data-detail-tab="peserta"
                    class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600">
                Peserta Terdaftar (<?php echo e($slotText); ?>)
            </button>
        </div>

        
        <div data-detail-panel="bracket">
            <div class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-slate-900">Bracket Pertandingan</h2>
                    <span class="text-xs text-slate-400"><?php echo e($bracketStatus); ?></span>
                </div>

                <?php if(in_array($status, ['mencari_peserta'], true)): ?>
                    <div class="rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/50 py-12 text-center">
                        <p class="font-bold text-slate-800">Bracket belum dipublish</p>
                        <p class="mx-auto mt-2 max-w-md px-4 text-xs text-slate-500">
                            Menunggu penyelenggara menekan Publish Bracket. Setelah itu bracket statis akan tampil otomatis di sisi admin hanya melihat.
                        </p>
                    </div>
                <?php else: ?>
                    <div class="space-y-3">
                        <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                                <div class="min-w-0">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400"><?php echo e($match['round']); ?></p>
                                    <p class="text-sm font-semibold text-slate-900"><?php echo e($match['a']); ?> <span class="text-slate-400">vs</span> <?php echo e($match['b']); ?></p>
                                </div>
                                <span class="flex-shrink-0 rounded-lg bg-[#1F1A17] px-3 py-1 text-xs font-bold text-white"><?php echo e($match['sa']); ?> - <?php echo e($match['sb']); ?></span>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php endif; ?>
            </div>

            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-slate-900">Rincian Pembagian Hadiah</h2>
                    <?php if($status === 'dana_siap'): ?>
                        <a href="<?php echo e(route('admin.turnamen-detail', ['id' => $id, 'status' => 'selesai'])); ?>"
                           class="rounded-lg bg-[#cc3333] px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-red-700">
                            Cairkan Hadiah
                        </a>
                    <?php elseif($status === 'selesai'): ?>
                        <span class="rounded-lg border border-slate-200 bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-400">
                            Telah dicairkan
                        </span>
                    <?php else: ?>
                        <span class="rounded-lg border border-slate-200 bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-700">
                            Cairkan Hadiah
                        </span>
                    <?php endif; ?>
                </div>

                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 pb-2 text-[11px] font-bold uppercase text-slate-400">
                            <th class="pb-2">Peringkat</th>
                            <th class="pb-2">Persen</th>
                            <th class="pb-2">Nominal</th>
                            <th class="pb-2">Penerima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $prizeRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="py-2.5 font-semibold text-slate-900"><?php echo e($row['label']); ?></td>
                                <td class="py-2.5 text-slate-500"><?php echo e($row['percent']); ?>%</td>
                                <td class="py-2.5 font-medium text-slate-900"><?php echo e($rupiah($row['nominal'])); ?></td>
                                <td class="py-2.5 <?php echo e($status === 'selesai' ? 'font-semibold text-slate-900' : 'text-slate-400'); ?>">
                                    <?php echo e($status === 'selesai' ? ($winners[$row['label']] ?? 'Belum ditentukan') : 'Belum ditentukan'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-t border-slate-200 font-bold">
                            <td class="pt-3 text-slate-900">Total</td>
                            <td class="pt-3 text-slate-900">100%</td>
                            <td class="pt-3 text-slate-900"><?php echo e($rupiah($data['pool'])); ?></td>
                            <td class="pt-3 <?php echo e($status === 'selesai' ? 'text-green-600' : 'text-slate-500'); ?>">
                                <?php echo e($status === 'selesai' ? 'Telah dicairkan' : 'Masih ditahan'); ?>

                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        
        <div data-detail-panel="peserta" class="hidden">
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <?php $__empty_1 = true; $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <div class="flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                        <div class="min-w-0">
                            <p class="truncate text-sm font-bold text-slate-900"><?php echo e($team['name']); ?></p>
                            <p class="mt-0.5 text-xs text-slate-500">Kapten: <?php echo e($team['captain']); ?></p>
                            <p class="text-xs text-slate-400">ID Game: <?php echo e($team['game_id']); ?></p>
                        </div>
                        <span class="flex-shrink-0 inline-flex items-center rounded-full border border-green-300 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.06em] text-green-600">
                            Lunas escrow
                        </span>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white/70 p-10 text-center">
                        <p class="text-sm font-semibold text-slate-600">Belum ada tim terdaftar.</p>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var stageIndex = <?php echo e($stageIndex); ?>;
            var stepper = document.querySelector('[data-stepper]');
            if (stepper && stageIndex >= 2 && stepper.scrollWidth > stepper.clientWidth) {
                var active = stepper.querySelector('[data-stage="' + stageIndex + '"]');
                if (active) {
                    stepper.scrollLeft = active.offsetLeft - (stepper.clientWidth / 2) + (active.clientWidth / 2);
                }
            }

            var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-detail-tab]'));
            var panels = Array.prototype.slice.call(document.querySelectorAll('[data-detail-panel]'));
            if (!tabs.length) return;

            var activeClasses = ['bg-slate-900', 'text-white'];
            var idleClasses = ['border', 'border-slate-200', 'bg-white', 'text-slate-600'];

            function setTab(name) {
                tabs.forEach(function (tab) {
                    var isActive = tab.getAttribute('data-detail-tab') === name;
                    activeClasses.forEach(function (cls) { tab.classList.toggle(cls, isActive); });
                    idleClasses.forEach(function (cls) { tab.classList.toggle(cls, !isActive); });
                });
                panels.forEach(function (panel) {
                    panel.classList.toggle('hidden', panel.getAttribute('data-detail-panel') !== name);
                });
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    setTab(tab.getAttribute('data-detail-tab'));
                });
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin-panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/admin/turnamen-detail.blade.php ENDPATH**/ ?>