<?php $__env->startSection('title', 'Detail Turnamen - ArenaHub'); ?>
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
        $breakdown = \App\Modules\Tournaments\Services\TournamentPackage::breakdown($data['paket'], (int) $data['teams']);
        $data['biaya_paket'] = $breakdown['biaya_paket'];
        $data['pendaftaran'] = $breakdown['biaya_pendaftaran'];
        $data['pool'] = $breakdown['pool_prize'];
        $data['komisi'] = $breakdown['komisi'];

        $statusAliases = [
            'menunggu' => 'menunggu',
            'menunggu_verifikasi' => 'menunggu',
            'mencari_peserta' => 'mencari_peserta',
            'berjalan' => 'berjalan',
            'dana_siap' => 'dana_siap',
            'dana_siap_dicairkan' => 'dana_siap',
            'selesai' => 'selesai',
        ];
        $statusRanks = [
            'menunggu' => 1,
            'mencari_peserta' => 2,
            'berjalan' => 3,
            'dana_siap' => 4,
            'selesai' => 5,
        ];

        $sourceStatus = $statusAliases[$data['status']] ?? $data['status'];
        $sourceRank = $statusRanks[$sourceStatus] ?? 1;
        $maxNavigableRank = $sourceRank >= 4 ? 5 : $sourceRank;
        $requestedStatus = $statusAliases[$statusParam] ?? $sourceStatus;
        $requestedRank = $statusRanks[$requestedStatus] ?? 1;
        $status = $requestedRank <= $maxNavigableRank ? $requestedStatus : $sourceStatus;
        $maxClickableStep = $maxNavigableRank;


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
            'selesai' => '✓ Selesai',
        ][$status];

        $statusClass = [
            'menunggu' => 'bg-amber-100 text-amber-700',
            'mencari_peserta' => 'bg-green-100 text-green-700',
            'berjalan' => 'bg-red-100 text-red-600',
            'dana_siap' => 'bg-blue-100 text-blue-700',
            'selesai' => 'bg-emerald-100 text-emerald-700',
        ][$status];

        $rupiah = fn ($n) => 'Rp '.number_format((int) $n, 0, ',', '.');

        $isVerified = in_array($status, ['mencari_peserta', 'berjalan', 'dana_siap', 'selesai'], true);
        $showOperational = $isVerified;

        $prizeRows = $breakdown['prizes'];
        $prizeAmounts = array_column($prizeRows, 'amount');
        $registrationTotal = $breakdown['biaya_pendaftaran'] * $data['teams'];
        $organizerFunding = $breakdown['biaya_paket'];
        $totalEscrow = $registrationTotal + $organizerFunding;
        $commissionAmount = $breakdown['komisi'];
        $organizerPayout = $totalEscrow - $breakdown['pool_prize'] - $commissionAmount;
        $organizerGross = $organizerPayout + $commissionAmount;
        $commissionPercent = $totalEscrow > 0 ? (int) round($commissionAmount / $totalEscrow * 100) : 0;

        $winners = [
            'Juara 1' => 'Garuda Esports',
            'Juara 2' => 'Blambangan Squad',
            'MVP' => 'Rizky Pratama',
        ];


        $teamPool = [
            ['name' => 'Garuda Esports', 'captain' => 'Rizky Pratama', 'game_id' => 'ML-889201', 'handle' => 'rizkyp', 'email' => 'rizkyp@example.com', 'phone' => '0812-****-4471', 'bio' => 'Mahasiswa dan pemain MLBB, aktif mengikuti turnamen komunitas sejak 2024.'],
            ['name' => 'Blambangan Squad', 'captain' => 'Dimas Saputra', 'game_id' => 'ML-771204', 'handle' => 'dimassap', 'domisili' => 'Jember'],
            ['name' => 'Phoenix ID', 'captain' => 'Bagas Pratama', 'game_id' => 'ML-662871', 'handle' => 'bagasp', 'domisili' => 'Surabaya'],
            ['name' => 'Ijen Warriors', 'captain' => 'Fajar Nugroho', 'game_id' => 'ML-551190', 'handle' => 'fajarn', 'domisili' => 'Bondowoso'],
            ['name' => 'Nusantara Five', 'captain' => 'Candra Saputra', 'game_id' => 'ML-440312', 'handle' => 'candras', 'domisili' => 'Malang'],
            ['name' => 'Red Komodo', 'captain' => 'Yoga Pangestu', 'game_id' => 'ML-338820', 'handle' => 'yogap', 'domisili' => 'Probolinggo'],
            ['name' => 'Sunrise Team', 'captain' => 'Aldi Firmansyah', 'game_id' => 'ML-227745', 'handle' => 'aldif', 'domisili' => 'Lumajang'],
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
        $participants = [];
        foreach (array_slice($teamPool, 0, max(0, min($data['registered'], count($teamPool)))) as $index => $team) {
            $participants[] = array_merge([
                'handle' => 'kapten'.($index + 1),
                'bio' => 'Mahasiswa dan pemain MLBB, aktif mengikuti turnamen komunitas sejak 2024.',
                'email' => 'kapten'.($index + 1).'@example.com',
                'phone' => '0812-****-'.str_pad((string) (4400 + $index), 4, '0', STR_PAD_LEFT),
                'domisili' => 'Banyuwangi',
                'payment' => 'PAY-AH-2612-'.str_pad((string) (41 + $index), 4, '0', STR_PAD_LEFT),
                'method' => $index % 2 === 0 ? 'QRIS' : 'VA BCA',
            ], $team);
        }


        $payoutProfiles = [
            'juara_1' => [
                'label' => 'JUARA 1',
                'name' => 'Garuda Esports',
                'claim' => 'Diklaim ke akun kapten',
                'user_game' => 'GRD.Rio4',
                'id_game' => '10000201 (2012)',
                'recipient' => 'Rizky Pratama',
                'handle' => 'rizkyp',
                'role' => 'Kapten Tim Garuda, Gold Lane',
                'dana' => '0812-****-1201',
                'account_name' => 'Rizky Pratama',
                'amount' => $prizeAmounts[0],
            ],
            'juara_2' => [
                'label' => 'JUARA 2',
                'name' => 'Blambangan Squad',
                'claim' => 'Diklaim ke akun kapten',
                'user_game' => 'BLS.Raka9',
                'id_game' => '10000418 (2018)',
                'recipient' => 'Dimas Saputra',
                'handle' => 'dimassap',
                'role' => 'Kapten Tim Blambangan, Mage',
                'dana' => '0812-****-3318',
                'account_name' => 'Dimas Saputra',
                'amount' => $prizeAmounts[1],
            ],
            'mvp' => [
                'label' => 'MVP',
                'name' => 'Rizky Pratama',
                'claim' => 'Diklaim ke akun pemain MVP',
                'user_game' => 'GRD.Rio4',
                'id_game' => '10000201 (2012)',
                'recipient' => 'Rizky Pratama',
                'handle' => 'rizkyp',
                'role' => 'MVP Garuda Esports, Gold Lane',
                'dana' => '0812-****-1201',
                'account_name' => 'Rizky Pratama',
                'amount' => $prizeAmounts[2],
            ],
        ];

        $organizerProfile = [
            'name' => 'UKM RFB Esports',
            'pic' => 'Nadia Putri',
            'handle' => 'rfbadmin',
            'email' => 'rfb@arenahub.id',
            'phone' => '0812-****-2210',
            'domisili' => 'Banyuwangi',
            'bio' => 'Komunitas esports kampus yang aktif menyelenggarakan turnamen MLBB dan kegiatan komunitas.',
            'amount' => $organizerPayout,
        ];

        $totalDisbursed = $prizeAmounts[0] + $prizeAmounts[1] + $prizeAmounts[2] + $organizerPayout;
        $disbursementTime = '14:30 WIB';
        $settlementDate = '22 Des 2026, 14:35 WIB';

        $slotText = $data['registered'].'/'.$data['teams'];
        $sisaSlot = max(0, $data['teams'] - $data['registered']);
        $slotSub = $sisaSlot === 0 ? 'Slot penuh, semua sudah bayar' : 'Sisa '.$sisaSlot.' slot, peserta lama bayar';

        $roundLabel = [
            'mencari_peserta' => '-',
            'berjalan' => 'Semifinal',
            'dana_siap' => 'Final selesai',
            'selesai' => 'Turnamen selesai',
            'menunggu' => '-',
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
            <a href="<?php echo e(route('admin.tournaments')); ?>" class="mb-1 inline-flex items-center gap-1.5 text-xs font-medium text-slate-500 transition-colors hover:text-[#c81e1e]">
                <span aria-hidden="true">&larr;</span> Kelola Turnamen
            </a>
            <h1 class="truncate text-2xl font-bold text-stone-900"><?php echo e($data['title']); ?></h1>
            <p class="mt-1 text-xs text-slate-500">Penyelenggara: <?php echo e($data['organizer']); ?> · <?php echo e($data['game']); ?> / <?php echo e($data['teams']); ?> tim</p>
        </div>
        <span class="inline-flex items-center rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-[0.06em] <?php echo e($statusClass); ?>">
            <?php echo e($statusLabel); ?>

        </span>
    </div>

    <div class="mb-6 rounded-2xl border border-stone-200/80 bg-white px-4 py-5 shadow-sm sm:px-6">
        <?php
            $stageStyles = [
                1 => ['bar' => 'bg-emerald-500', 'label' => 'text-emerald-600'],
                2 => ['bar' => 'bg-emerald-500', 'label' => 'text-emerald-600'],
                3 => ['bar' => 'bg-red-600', 'label' => 'text-red-600'],
                4 => ['bar' => 'bg-amber-400', 'label' => 'text-amber-600'],
                5 => ['bar' => 'bg-amber-400', 'label' => 'text-amber-600'],
            ];
            $stageLinks = [
                1 => route('admin.turnamen-detail', ['id' => $id, 'status' => 'menunggu_verifikasi']),
                2 => route('admin.turnamen-detail', ['id' => $id, 'status' => 'mencari_peserta']),
                3 => route('admin.turnamen-detail', ['id' => $id, 'status' => 'berjalan']),
                4 => route('admin.turnamen-detail', ['id' => $id, 'status' => 'dana_siap']),
                5 => route('admin.turnamen-detail', ['id' => $id, 'status' => 'selesai']),
            ];
        ?>
        <div class="grid grid-cols-5 gap-2 sm:gap-4">
            <?php $__currentLoopData = $stages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $stepNum = $i + 1;
                    $reached = $stepNum <= $stageIndex;
                    $active = $stepNum === $stageIndex;
                    $clickable = $stepNum <= $maxClickableStep;
                    $barClass = 'bg-slate-200';
                    $labelClass = 'text-slate-400 group-hover:text-slate-600';
                    $stageStyle = $stageStyles[$stepNum];
                    $colored = $reached;

                    if ($colored) {
                        $barClass = $stageStyle['bar'];
                        $labelClass = $active
                            ? 'font-bold '.$stageStyle['label']
                            : $stageStyle['label'].' group-hover:opacity-80';
                    }
                ?>
                <?php if($clickable): ?>
                    <a href="<?php echo e($stageLinks[$stepNum]); ?>" class="group min-w-0 cursor-pointer rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-[#c81e1e]/40">
                        <div class="h-1.5 rounded-full transition-colors <?php echo e($barClass); ?><?php echo e($barClass === 'bg-slate-200' ? ' group-hover:bg-slate-300' : ''); ?>"></div>
                        <p class="mt-2 text-center text-[10px] leading-snug transition-colors sm:text-xs <?php echo e($labelClass); ?>">
                            <?php echo e($label); ?>

                        </p>
                    </a>
                <?php else: ?>
                    <div class="min-w-0 cursor-not-allowed select-none opacity-60" aria-disabled="true">
                        <div class="h-1.5 rounded-full bg-slate-200"></div>
                        <p class="mt-2 text-center text-[10px] font-semibold leading-snug text-slate-400 sm:text-xs">
                            <?php echo e($label); ?>

                        </p>
                    </div>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <?php if($status === 'menunggu'): ?>
        <div class="mb-6 grid grid-cols-1 gap-6 lg:grid-cols-2">
            <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
                <h2 class="mb-4 text-base font-bold text-stone-900">Data pengajuan</h2>
                <div class="space-y-0 text-sm">
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 py-3">
                        <span class="text-slate-500">Turnamen</span>
                        <span class="text-right font-bold text-stone-900"><?php echo e($data['title']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 py-3">
                        <span class="text-slate-500">Penyelenggara</span>
                        <span class="text-right font-bold text-stone-900"><?php echo e($data['organizer']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 py-3">
                        <span class="text-slate-500">Game / Tim</span>
                        <span class="text-right font-bold text-stone-900"><?php echo e($data['game']); ?> / <?php echo e($data['teams']); ?> tim</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 py-3">
                        <span class="text-slate-500">Paket</span>
                        <span class="text-right font-bold text-stone-900"><?php echo e($data['paket']); ?></span>
                    </div>
                    <div class="my-1.5 flex items-center justify-between gap-4 rounded-lg bg-red-50 px-4 py-3">
                        <span class="text-slate-600">Biaya paket</span>
                        <span class="text-right font-bold text-[#c81e1e]"><?php echo e($rupiah($data['biaya_paket'])); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-4 border-b border-slate-100 py-3">
                        <span class="text-slate-500">Biaya pendaftaran</span>
                        <span class="text-right font-bold text-stone-900"><?php echo e($rupiah($data['pendaftaran'])); ?> / tim</span>
                    </div>
                    <div class="flex items-center justify-between gap-4 py-3">
                        <span class="text-slate-500">Hadiah</span>
                        <span class="text-right font-bold text-stone-900"><?php echo e($rupiah($data['pool'])); ?></span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
                <h2 class="text-base font-bold text-stone-900">Bukti pembayaran</h2>
                <p class="mt-1 text-xs text-slate-500">Bukti transfer</p>
                <div class="mt-3 flex min-h-[240px] w-full flex-1 items-center justify-center rounded-xl bg-slate-100 text-sm text-slate-400">
                    Area preview bukti transfer
                </div>

                <div class="mt-4 flex items-center gap-2.5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm font-semibold text-emerald-700">
                    <span class="inline-flex h-5 w-5 flex-shrink-0 items-center justify-center rounded-full bg-emerald-100 text-[11px] font-bold text-emerald-700" aria-hidden="true">&#10003;</span>
                    <span>Pembayaran terverifikasi &middot; turnamen sudah dipublikasikan</span>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($status === 'mencari_peserta'): ?>
        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tim Terdaftar</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900"><?php echo e($slotText); ?></p>
                <p class="mt-1.5 text-xs text-slate-500"><?php echo e($slotSub); ?></p>
            </div>
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Babak Saat Ini</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900"><?php echo e($roundLabel); ?></p>
                <p class="mt-1.5 text-xs text-slate-500"><?php echo e($roundSub); ?></p>
            </div>
            <div class="rounded-2xl bg-stone-900 p-5 text-white shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-white/60">Escrow Ditahan</p>
                <p class="mt-2 text-3xl font-bold tracking-tight"><?php echo e($rupiah($data['pool'])); ?></p>
                <p class="mt-1.5 text-xs text-white/55">Ditahan selama turnamen berjalan</p>
            </div>
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pool Prize</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900"><?php echo e($rupiah($data['pool'])); ?></p>
                <p class="mt-1.5 text-xs text-slate-500">Dibagikan ke Juara 1, 2, dan MVP</p>
            </div>
        </div>

        <div class="mb-4 flex flex-wrap gap-2" data-detail-tabs>
            <button type="button" data-detail-tab="bracket"
                    class="rounded-full bg-stone-900 px-4 py-2 text-xs font-semibold text-white">
                Bracket &amp; Hadiah
            </button>
            <button type="button" data-detail-tab="peserta"
                    class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600">
                Peserta Terdaftar (<?php echo e($slotText); ?>)
            </button>
        </div>

        <div data-detail-panel="bracket">
            <div class="mb-6 rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-stone-900">Bracket Pertandingan</h2>
                    <span class="text-xs text-slate-400"><?php echo e($bracketStatus); ?></span>
                </div>

                <div class="rounded-xl border-2 border-dashed border-slate-200 bg-slate-50/50 px-6 py-14 text-center">
                    <p class="font-bold text-stone-900">Bracket belum dipublish</p>
                    <p class="mx-auto mt-2 max-w-md text-xs leading-relaxed text-slate-500">
                        Menunggu penyelenggara menekan Publish Bracket. Setelah itu bracket statis akan tampil otomatis di sisi admin hanya melihat.
                    </p>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-stone-900">Rincian Pembagian Hadiah</h2>
                    <span class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-500">
                        Cairkan Hadiah
                    </span>
                </div>

                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.04em] text-slate-400">
                            <th class="pb-3 font-bold">Peringkat</th>
                            <th class="pb-3 font-bold">Persen</th>
                            <th class="pb-3 font-bold">Nominal</th>
                            <th class="pb-3 font-bold">Penerima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $prizeRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="py-3.5 font-semibold text-stone-900"><?php echo e($row['label']); ?></td>
                                <td class="py-3.5 text-slate-500"><?php echo e($row['percent']); ?>%</td>
                                <td class="py-3.5 font-medium text-stone-900"><?php echo e($rupiah($row['nominal'])); ?></td>
                                <td class="py-3.5 text-slate-400">Belum ditentukan</td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-t border-slate-200 font-bold">
                            <td class="pt-4 text-stone-900">Total</td>
                            <td class="pt-4 text-stone-900">100%</td>
                            <td class="pt-4 text-stone-900"><?php echo e($rupiah($data['pool'])); ?></td>
                            <td class="pt-4 text-slate-500">Masih ditahan</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div data-detail-panel="peserta" class="hidden">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-sm lg:col-span-7">
                    <div class="max-h-[70vh] overflow-y-auto overflow-x-auto">
                        <table class="w-full min-w-[620px] table-fixed text-left text-sm">
                            <thead class="sticky top-0 z-10 border-b border-slate-100 bg-slate-50/95 backdrop-blur">
                                <tr class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">
                                    <th class="w-[26%] px-4 py-2.5">Tim</th>
                                    <th class="w-[26%] px-4 py-2.5">Akun Pendaftar</th>
                                    <th class="w-[30%] px-4 py-2.5">No. Pembayaran</th>
                                    <th class="w-[18%] px-4 py-2.5 text-right">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $__empty_1 = true; $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIndex => $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="transition-colors <?php echo e($pIndex === 0 ? 'bg-rose-50' : 'hover:bg-slate-50/80'); ?>" data-profile-row="<?php echo e($pIndex); ?>">
                                        <td class="px-4 py-2.5">
                                            <p class="truncate text-[13px] font-semibold text-stone-900" title="<?php echo e($team['name']); ?>"><?php echo e($team['name']); ?></p>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <p class="truncate text-[13px] text-stone-600" title="<?php echo e($team['captain']); ?>"><?php echo e($team['captain']); ?></p>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <p class="whitespace-nowrap font-mono text-[12px] font-semibold tracking-tight text-stone-900"><?php echo e($team['payment']); ?></p>
                                            <p class="mt-0.5 whitespace-nowrap text-[11px] font-medium text-emerald-600"><?php echo e($team['method']); ?> &middot; Lunas</p>
                                        </td>
                                        <td class="px-4 py-2.5 text-right">
                                            <button type="button" data-profile-target="<?php echo e($pIndex); ?>"
                                                    class="whitespace-nowrap rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition-colors hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-200">
                                                Lihat profil
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="px-4 py-10 text-center text-sm font-semibold text-slate-600">Belum ada tim terdaftar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="h-fit self-start rounded-2xl border border-stone-200/80 bg-white p-3.5 shadow-sm lg:col-span-5">
                    <?php $__empty_1 = true; $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIndex => $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $nameParts = explode(' ', $team['captain']);
                            $initials = strtoupper(substr($nameParts[0], 0, 1).substr(end($nameParts), 0, 1));
                        ?>
                        <div class="<?php echo e($pIndex === 0 ? '' : 'hidden'); ?>" data-profile-panel="<?php echo e($pIndex); ?>">
                            <div class="rounded-xl border border-stone-800/10 bg-gradient-to-br from-stone-900 to-stone-800 p-4 text-white">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-white/60">Profil Kapten</p>
                                    <span class="rounded-full border border-white/20 bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-white/80">Kapten</span>
                                </div>
                                <div class="mt-4 flex items-center gap-3">
                                    <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-base font-bold ring-4 ring-white"><?php echo e($initials); ?></div>
                                    <div class="min-w-0">
                                        <p class="truncate text-lg font-bold text-white"><?php echo e($team['captain']); ?></p>
                                        <p class="mt-0.5 truncate text-xs text-white/70">&#64;<?php echo e($team['handle']); ?> &middot; <?php echo e($team['name']); ?></p>
                                    </div>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">&#64;<?php echo e($team['handle']); ?></span>
                                </div>
                            </div>

                            <div class="mt-3 rounded-xl border border-stone-100 bg-stone-50 p-3 text-[13px] leading-relaxed text-stone-600"><?php echo e($team['bio']); ?></div>

                            <div class="mt-3 grid grid-cols-2 gap-2.5">
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Email</p>
                                    </div>
                                    <p class="mt-1 break-all text-[12px] font-semibold text-stone-900"><?php echo e($team['email']); ?></p>
                                </div>
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">No. HP</p>
                                    </div>
                                    <p class="mt-1 whitespace-nowrap text-[12px] font-semibold text-stone-900"><?php echo e($team['phone']); ?></p>
                                </div>
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Domisili</p>
                                    </div>
                                    <p class="mt-1 truncate text-[12px] font-semibold text-stone-900" title="<?php echo e($team['domisili']); ?>"><?php echo e($team['domisili']); ?></p>
                                </div>
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">No. Pembayaran</p>
                                    </div>
                                    <p class="mt-1 whitespace-nowrap font-mono text-[11px] font-semibold tracking-tight text-stone-900"><?php echo e($team['payment']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="p-4 text-sm text-slate-400">Belum ada profil kapten.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($status === 'dana_siap'): ?>
        <div class="mb-5 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
            <div class="flex flex-wrap items-start justify-between gap-4">
                <div class="min-w-0">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-red-600">Pencairan Dana</p>
                    <h2 class="mt-1.5 text-lg font-bold text-stone-900">Pencairan Dana — <?php echo e($data['title']); ?></h2>
                    <p class="mt-1.5 text-xs leading-relaxed text-slate-500">Turnamen sudah dimainkan. Periksa dana penerima, lalu cairkan satu per satu.</p>
                </div>
                <span class="inline-flex flex-shrink-0 items-center rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-bold uppercase tracking-[0.08em] text-emerald-700">
                    Dana siap dicairkan
                </span>
            </div>
        </div>

        <div class="mb-6 grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-stone-900">Hasil pertandingan</h3>
                <div class="mt-4 space-y-2">
                    <div class="flex items-center justify-between gap-4 rounded-xl bg-stone-50 px-3.5 py-2.5">
                        <span class="text-xs font-medium text-slate-500">Juara 1</span>
                        <span class="text-right text-[13px] font-bold text-stone-900"><?php echo e($winners['Juara 1']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-4 rounded-xl bg-stone-50 px-3.5 py-2.5">
                        <span class="text-xs font-medium text-slate-500">Juara 2</span>
                        <span class="text-right text-[13px] font-bold text-stone-900"><?php echo e($winners['Juara 2']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-4 rounded-xl bg-stone-50 px-3.5 py-2.5">
                        <span class="text-xs font-medium text-slate-500">MVP</span>
                        <span class="text-right text-[13px] font-bold text-stone-900"><?php echo e($winners['MVP']); ?></span>
                    </div>
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-stone-200/70 px-3.5 py-2.5">
                        <span class="text-xs font-medium text-slate-500">Bukti hasil</span>
                        <a href="<?php echo e(route('admin.turnamen-detail', ['id' => $id, 'status' => 'berjalan'])); ?>"
                           class="rounded-lg border border-red-200 px-3 py-1 text-xs font-semibold text-red-600 transition-colors hover:bg-red-50">
                            Lihat
                        </a>
                    </div>
                </div>

                <div class="mt-5 border-t border-stone-100 pt-4">
                    <h4 class="text-xs font-bold uppercase tracking-[0.1em] text-slate-400">Sumber escrow</h4>
                    <div class="mt-3 space-y-2.5 text-xs">
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Pendaftaran &times; <?php echo e($data['teams']); ?> &times; <?php echo e($rupiah($breakdown['biaya_pendaftaran'])); ?></span>
                            <span class="flex-shrink-0 font-semibold text-stone-900"><?php echo e($rupiah($registrationTotal)); ?></span>
                        </div>
                        <div class="flex items-start justify-between gap-4">
                            <span class="text-slate-500">Hadiah dari penyelenggara</span>
                            <span class="flex-shrink-0 font-semibold text-stone-900"><?php echo e($rupiah($organizerFunding)); ?></span>
                        </div>
                        <div class="flex items-center justify-between gap-4 border-t border-stone-100 pt-3 text-[13px] font-bold">
                            <span class="text-stone-900">Total ditahan</span>
                            <span class="text-red-600"><?php echo e($rupiah($totalEscrow)); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-stone-900">Rincian pembagian</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[420px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-stone-100 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">
                                <th class="pb-2.5">Penerima</th>
                                <th class="pb-2.5 text-right">Jumlah</th>
                                <th class="pb-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">Juara 1 (<?php echo e($winners['Juara 1']); ?>)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($prizeAmounts[0])); ?></td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Siap dicairkan</span></td>
                            </tr>
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">Juara 2 (<?php echo e($winners['Juara 2']); ?>)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($prizeAmounts[1])); ?></td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Siap dicairkan</span></td>
                            </tr>
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">MVP (<?php echo e($winners['MVP']); ?>)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($prizeAmounts[2])); ?></td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Siap dicairkan</span></td>
                            </tr>
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">Penyelenggara</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($organizerPayout)); ?></td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Siap dicairkan</span></td>
                            </tr>
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">Komisi platform (<?php echo e($commissionPercent); ?>% penyelenggara)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($commissionAmount)); ?></td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-semibold text-slate-600">Masuk kas platform</span></td>
                            </tr>
                            <tr class="border-t-2 border-stone-200 font-bold">
                                <td class="pt-3 text-stone-900">Total</td>
                                <td class="pt-3 text-right text-stone-900"><?php echo e($rupiah($totalEscrow)); ?></td>
                                <td class="pt-3 text-right text-[10px] font-semibold text-emerald-700">4 dari 5 dicairkan</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-stone-100 pt-4">
                    <p class="text-[11px] leading-relaxed text-slate-500">Cek bukti hadiah dan nomor DANA sebelum mencairkan.</p>
                    <button type="button" class="rounded-lg border border-red-200 px-3.5 py-2 text-xs font-semibold text-red-600 transition-colors hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-200">
                        Tahan / Minta Revisi
                    </button>
                </div>
            </div>
        </div>

        <div class="mb-6">
            <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-stone-900">Penerima hadiah · peserta</h3>
                <span class="text-[11px] text-slate-500">Pencairan dilakukan satu per satu ke akun penerima.</span>
            </div>
            <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
                <?php $__currentLoopData = $payoutProfiles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $profile): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="flex h-full flex-col rounded-2xl border border-stone-200/80 bg-white p-4 shadow-sm">
                        <div class="flex items-start justify-between gap-3">
                            <span class="rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.1em] text-red-600"><?php echo e($profile['label']); ?></span>
                            <span class="text-base font-bold text-stone-900"><?php echo e($rupiah($profile['amount'])); ?></span>
                        </div>
                        <div class="mt-3">
                            <p class="text-sm font-bold text-stone-900"><?php echo e($profile['name']); ?></p>
                            <p class="mt-0.5 text-xs text-slate-500"><?php echo e($profile['claim']); ?></p>
                        </div>
                        <div class="mt-3 grid grid-cols-2 gap-2.5">
                            <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">User game</p>
                                <p class="mt-1 truncate text-[12px] font-semibold text-stone-900" title="<?php echo e($profile['user_game']); ?>"><?php echo e($profile['user_game']); ?></p>
                            </div>
                            <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">ID game</p>
                                <p class="mt-1 truncate text-[12px] font-semibold text-stone-900" title="<?php echo e($profile['id_game']); ?>"><?php echo e($profile['id_game']); ?></p>
                            </div>
                        </div>
                        <div class="mt-3 rounded-xl border border-stone-100 bg-stone-50 p-3">
                            <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Akun profil penerima</p>
                            <p class="mt-1.5 text-[13px] font-semibold text-stone-900"><?php echo e($profile['recipient']); ?> &middot; <span class="font-medium text-emerald-600">&#64;<?php echo e($profile['handle']); ?></span></p>
                            <p class="mt-0.5 text-xs text-slate-500"><?php echo e($profile['role']); ?></p>
                            <div class="mt-2.5 flex items-center justify-between gap-3 border-t border-stone-200/70 pt-2.5 text-xs">
                                <span class="text-slate-500">No. DANA</span>
                                <span class="font-mono font-semibold text-stone-900"><?php echo e($profile['dana']); ?></span>
                            </div>
                            <p class="mt-1 text-xs text-slate-500">a.n. <?php echo e($profile['account_name']); ?></p>
                        </div>
                        <button type="button" data-payout="<?php echo e($key); ?>"
                                class="mt-auto w-full rounded-xl bg-red-600 px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-200">
                            Cairkan <?php echo e($rupiah($profile['amount'])); ?>

                        </button>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>

        <div class="mb-6 rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                <h3 class="text-sm font-bold text-stone-900">Bagian penyelenggara</h3>
                <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.1em] text-amber-700">Transfer akhir</span>
            </div>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-12 lg:items-center">
                <div class="lg:col-span-4">
                    <p class="text-sm font-bold text-stone-900"><?php echo e($organizerProfile['name']); ?></p>
                    <p class="mt-1 text-xs text-slate-500">Penanggung jawab: <?php echo e($organizerProfile['pic']); ?> &middot; &#64;<?php echo e($organizerProfile['handle']); ?></p>
                    <p class="mt-1 text-xs text-slate-500">Email: <?php echo e($organizerProfile['email']); ?></p>
                    <p class="mt-1 text-xs text-slate-500">No. HP: <?php echo e($organizerProfile['phone']); ?></p>
                    <p class="mt-1 text-xs text-slate-500">Domisili: <?php echo e($organizerProfile['domisili']); ?></p>
                    <p class="mt-2 text-xs leading-relaxed text-slate-600"><?php echo e($organizerProfile['bio']); ?></p>
                </div>
                <div class="lg:col-span-4">
                    <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                        <div class="flex items-center justify-between gap-4 text-xs">
                            <span class="text-slate-500">Dari pendaftaran</span>
                            <span class="font-semibold text-stone-900"><?php echo e($rupiah($organizerGross)); ?></span>
                        </div>
                        <div class="mt-2 flex items-center justify-between gap-4 text-xs">
                            <span class="text-slate-500">Komisi platform <?php echo e($commissionPercent); ?>%</span>
                            <span class="font-semibold text-slate-600">- <?php echo e($rupiah($commissionAmount)); ?></span>
                        </div>
                        <div class="mt-3 flex items-center justify-between gap-4 border-t border-stone-100 pt-3 text-[13px] font-bold">
                            <span class="text-stone-900">Diterima penyelenggara</span>
                            <span class="text-emerald-600"><?php echo e($rupiah($organizerPayout)); ?></span>
                        </div>
                    </div>
                </div>
                <div class="lg:col-span-4">
                    <div class="rounded-xl border border-stone-200/70 bg-stone-50 p-3">
                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">No. DANA</p>
                        <p class="mt-1 font-mono text-[13px] font-semibold text-stone-900"><?php echo e($organizerProfile['phone']); ?></p>
                        <p class="mt-1 text-xs text-slate-500">a.n. <?php echo e($organizerProfile['pic']); ?></p>
                    </div>
                    <button type="button" data-payout="penyelenggara"
                            class="mt-3 w-full rounded-xl bg-red-600 px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-200">
                        Cairkan <?php echo e($rupiah($organizerPayout)); ?>

                    </button>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($status === 'selesai'): ?>
        <div class="mb-6 overflow-hidden rounded-2xl bg-stone-900 p-6 text-white shadow-sm md:p-7">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between">
                <div class="flex min-w-0 items-start gap-4">
                    <div class="flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-emerald-500 text-xl font-bold text-white shadow-lg shadow-emerald-500/20">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M5 13l4 4L19 7"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-emerald-300">Turnamen tutup buku</p>
                        <h2 class="mt-2 text-2xl font-bold tracking-tight text-white">Semua dana berhasil dicairkan</h2>
                        <p class="mt-2 max-w-2xl text-[13px] leading-relaxed text-white/70">Seluruh hadiah dan bagian penyelenggara sudah terkirim ke penerima. Data turnamen kini dikunci dan tersimpan sebagai arsip.</p>
                    </div>
                </div>
                <div class="flex-shrink-0 rounded-2xl border border-white/10 bg-white/5 px-5 py-4 lg:min-w-[240px] lg:text-right">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-white/55">Total dicairkan</p>
                    <p class="mt-2 text-3xl font-bold tracking-tight text-white"><?php echo e($rupiah($totalDisbursed)); ?></p>
                    <p class="mt-1.5 text-[11px] text-white/60">4 dari 4 penerima &middot; <?php echo e($settlementDate); ?></p>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-red-600">Hasil akhir</p>
                <h3 class="mt-1 text-base font-bold text-stone-900">Pemenang turnamen</h3>
                <div class="mt-4 space-y-3">
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-amber-100 bg-amber-50/60 px-4 py-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-amber-400 text-sm font-bold text-white">1</span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-amber-700">Juara 1</p>
                                <p class="truncate text-sm font-semibold text-stone-900"><?php echo e($winners['Juara 1']); ?></p>
                            </div>
                        </div>
                        <p class="flex-shrink-0 text-sm font-bold text-stone-900"><?php echo e($rupiah($prizeAmounts[0])); ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-slate-400 text-sm font-bold text-white">2</span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-500">Juara 2</p>
                                <p class="truncate text-sm font-semibold text-stone-900"><?php echo e($winners['Juara 2']); ?></p>
                            </div>
                        </div>
                        <p class="flex-shrink-0 text-sm font-bold text-stone-900"><?php echo e($rupiah($prizeAmounts[1])); ?></p>
                    </div>
                    <div class="flex items-center justify-between gap-4 rounded-xl border border-red-100 bg-red-50/50 px-4 py-3">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-full bg-red-600 text-[10px] font-bold text-white">MVP</span>
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-red-600">Pemain Terbaik</p>
                                <p class="truncate text-sm font-semibold text-stone-900"><?php echo e($winners['MVP']); ?></p>
                            </div>
                        </div>
                        <p class="flex-shrink-0 text-sm font-bold text-stone-900"><?php echo e($rupiah($prizeAmounts[2])); ?></p>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Bukti pencairan</p>
                <h3 class="mt-1 text-base font-bold text-stone-900">Rincian transaksi</h3>
                <div class="mt-4 overflow-x-auto">
                    <table class="w-full min-w-[420px] text-left text-xs">
                        <thead>
                            <tr class="border-b border-stone-100 text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">
                                <th class="pb-2.5">Penerima</th>
                                <th class="pb-2.5 text-right">Jumlah</th>
                                <th class="pb-2.5 text-right">Waktu</th>
                                <th class="pb-2.5 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-stone-100">
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">Juara 1 (<?php echo e($winners['Juara 1']); ?>)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($prizeAmounts[0])); ?></td>
                                <td class="py-2.5 text-right text-slate-500">14:05 WIB</td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Dicairkan</span></td>
                            </tr>
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">Juara 2 (<?php echo e($winners['Juara 2']); ?>)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($prizeAmounts[1])); ?></td>
                                <td class="py-2.5 text-right text-slate-500">14:10 WIB</td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Dicairkan</span></td>
                            </tr>
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">MVP (<?php echo e($winners['MVP']); ?>)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($prizeAmounts[2])); ?></td>
                                <td class="py-2.5 text-right text-slate-500">14:15 WIB</td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Dicairkan</span></td>
                            </tr>
                            <tr>
                                <td class="py-2.5 font-medium text-stone-900">Penyelenggara (<?php echo e($organizerProfile['name']); ?>)</td>
                                <td class="py-2.5 text-right font-semibold text-stone-900"><?php echo e($rupiah($organizerPayout)); ?></td>
                                <td class="py-2.5 text-right text-slate-500">14:30 WIB</td>
                                <td class="py-2.5 text-right"><span class="rounded-full bg-emerald-100 px-2 py-0.5 text-[10px] font-semibold text-emerald-700">Dicairkan</span></td>
                            </tr>
                            <tr class="border-t-2 border-stone-200 font-bold">
                                <td class="pt-3 text-stone-900">Total</td>
                                <td class="pt-3 text-right text-stone-900"><?php echo e($rupiah($totalDisbursed)); ?></td>
                                <td class="pt-3 text-right text-slate-500">Selesai</td>
                                <td class="pt-3 text-right text-emerald-700">Lunas</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Riwayat</p>
                <h3 class="mt-1 text-base font-bold text-stone-900">Jejak turnamen</h3>
                <div class="mt-5 space-y-0">
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="mt-1 h-full min-h-[28px] w-px bg-emerald-200"></span>
                        </div>
                        <div class="pb-4">
                            <p class="text-[13px] font-semibold text-stone-900">Turnamen diverifikasi</p>
                            <p class="mt-0.5 text-xs text-slate-500">Admin menyetujui pengajuan turnamen</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="mt-1 h-full min-h-[28px] w-px bg-emerald-200"></span>
                        </div>
                        <div class="pb-4">
                            <p class="text-[13px] font-semibold text-stone-900"><?php echo e($data['registered']); ?> tim terdaftar</p>
                            <p class="mt-0.5 text-xs text-slate-500">Kuota peserta terpenuhi</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            <span class="mt-1 h-full min-h-[28px] w-px bg-emerald-200"></span>
                        </div>
                        <div class="pb-4">
                            <p class="text-[13px] font-semibold text-stone-900">Pertandingan selesai</p>
                            <p class="mt-0.5 text-xs text-slate-500">Juara dan MVP ditetapkan</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <div class="flex flex-col items-center">
                            <span class="mt-0.5 h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                        </div>
                        <div>
                            <p class="text-[13px] font-semibold text-stone-900">Dana dicairkan, turnamen selesai</p>
                            <p class="mt-0.5 text-xs text-slate-500"><?php echo e($settlementDate); ?> &middot; oleh Admin ArenaHub</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-500">Langkah berikutnya</p>
                <h3 class="mt-1 text-base font-bold text-stone-900">Dokumentasi &amp; arsip</h3>
                <p class="mt-2 text-xs leading-relaxed text-slate-500">Unduh laporan resmi untuk pembukuan, atau tinjau bukti transfer per penerima. Status turnamen sudah final dan tidak bisa diubah.</p>
                <div class="mt-4 flex flex-wrap gap-2.5">
                    <button type="button" class="rounded-lg bg-red-600 px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-red-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-200">
                        Unduh laporan PDF
                    </button>
                    <button type="button" class="rounded-lg border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-700 transition-colors hover:bg-stone-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-200">
                        Lihat bukti transfer
                    </button>
                    <button type="button" class="rounded-lg border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-700 transition-colors hover:bg-stone-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-stone-200">
                        Kirim ringkasan ke peserta
                    </button>
                </div>
                <div class="mt-5 flex items-start gap-3 rounded-xl border border-stone-200 bg-stone-50 p-3.5">
                    <div class="mt-0.5 flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-lg bg-stone-200 text-stone-600">
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                    </div>
                    <p class="text-[12px] leading-relaxed text-slate-600">Data terkunci demi keamanan. Perubahan hanya bisa dilakukan melalui permintaan koreksi resmi.</p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if($status === 'berjalan'): ?>
        <div class="mb-6 grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Tim Terdaftar</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900"><?php echo e($slotText); ?></p>
                <p class="mt-1.5 text-xs text-slate-500"><?php echo e($slotSub); ?></p>
            </div>
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Babak Saat Ini</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900"><?php echo e($roundLabel); ?></p>
                <p class="mt-1.5 text-xs text-slate-500"><?php echo e($roundSub); ?></p>
            </div>
            <div class="rounded-2xl bg-stone-900 p-5 text-white shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-white/60">Escrow Ditahan</p>
                <p class="mt-2 text-3xl font-bold tracking-tight"><?php echo e($rupiah($data['pool'])); ?></p>
                <p class="mt-1.5 text-xs text-white/55">Ditahan selama turnamen berjalan</p>
            </div>
            <div class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400">Pool Prize</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-stone-900"><?php echo e($rupiah($data['pool'])); ?></p>
                <p class="mt-1.5 text-xs text-slate-500">Dibagikan ke Juara 1, 2, dan MVP</p>
            </div>
        </div>

        <div class="mb-4 flex flex-wrap gap-2" data-detail-tabs>
            <button type="button" data-detail-tab="bracket"
                    class="rounded-full bg-stone-900 px-4 py-2 text-xs font-semibold text-white">
                Bracket &amp; Hadiah
            </button>
            <button type="button" data-detail-tab="peserta"
                    class="rounded-full border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-600">
                Peserta Terdaftar (<?php echo e($slotText); ?>)
            </button>
        </div>

        <div data-detail-panel="bracket">
            <div class="mb-6 rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-stone-900">Bracket Pertandingan</h2>
                    <span class="text-xs text-slate-400"><?php echo e($bracketStatus); ?></span>
                </div>
                <div class="space-y-3">
                    <?php $__currentLoopData = $matches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-slate-200 bg-slate-50/60 px-4 py-3">
                            <div class="min-w-0">
                                <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400"><?php echo e($match['round']); ?></p>
                                <p class="text-sm font-semibold text-stone-900"><?php echo e($match['a']); ?> <span class="text-slate-400">vs</span> <?php echo e($match['b']); ?></p>
                            </div>
                            <span class="flex-shrink-0 rounded-lg bg-stone-900 px-3 py-1 text-xs font-bold text-white"><?php echo e($match['sa']); ?> - <?php echo e($match['sb']); ?></span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="rounded-2xl border border-stone-200/80 bg-white p-6 shadow-sm">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <h2 class="text-base font-bold text-stone-900">Rincian Pembagian Hadiah</h2>
                    <?php if($status === 'selesai'): ?>
                        <span class="rounded-lg border border-slate-200 bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-400">
                            Telah dicairkan
                        </span>
                    <?php else: ?>
                        <span class="rounded-lg border border-slate-200 bg-white px-4 py-2 text-xs font-semibold text-slate-500">
                            Cairkan Hadiah
                        </span>
                    <?php endif; ?>
                </div>

                <table class="w-full text-left text-sm">
                    <thead>
                        <tr class="border-b border-slate-100 text-[11px] font-bold uppercase tracking-[0.04em] text-slate-400">
                            <th class="pb-3 font-bold">Peringkat</th>
                            <th class="pb-3 font-bold">Persen</th>
                            <th class="pb-3 font-bold">Nominal</th>
                            <th class="pb-3 font-bold">Penerima</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        <?php $__currentLoopData = $prizeRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $row): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="py-3.5 font-semibold text-stone-900"><?php echo e($row['label']); ?></td>
                                <td class="py-3.5 text-slate-500"><?php echo e($row['percent']); ?>%</td>
                                <td class="py-3.5 font-medium text-stone-900"><?php echo e($rupiah($row['nominal'])); ?></td>
                                <td class="py-3.5 <?php echo e($status === 'selesai' ? 'font-semibold text-stone-900' : 'text-slate-400'); ?>">
                                    <?php echo e($status === 'selesai' ? ($winners[$row['label']] ?? 'Belum ditentukan') : 'Belum ditentukan'); ?>

                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        <tr class="border-t border-slate-200 font-bold">
                            <td class="pt-4 text-stone-900">Total</td>
                            <td class="pt-4 text-stone-900">100%</td>
                            <td class="pt-4 text-stone-900"><?php echo e($rupiah($data['pool'])); ?></td>
                            <td class="pt-4 <?php echo e($status === 'selesai' ? 'text-green-600' : 'text-slate-500'); ?>">
                                <?php echo e($status === 'selesai' ? 'Telah dicairkan' : 'Masih ditahan'); ?>

                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>

        <div data-detail-panel="peserta" class="hidden">
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-12">
                <div class="overflow-hidden rounded-2xl border border-stone-200/80 bg-white shadow-sm lg:col-span-7">
                    <div class="max-h-[70vh] overflow-y-auto overflow-x-auto">
                        <table class="w-full min-w-[620px] table-fixed text-left text-sm">
                            <thead class="sticky top-0 z-10 border-b border-slate-100 bg-slate-50/95 backdrop-blur">
                                <tr class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">
                                    <th class="w-[26%] px-4 py-2.5">Tim</th>
                                    <th class="w-[26%] px-4 py-2.5">Akun Pendaftar</th>
                                    <th class="w-[30%] px-4 py-2.5">No. Pembayaran</th>
                                    <th class="w-[18%] px-4 py-2.5 text-right">Detail</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                <?php $__empty_1 = true; $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIndex => $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                    <tr class="transition-colors <?php echo e($pIndex === 0 ? 'bg-rose-50' : 'hover:bg-slate-50/80'); ?>" data-profile-row="<?php echo e($pIndex); ?>">
                                        <td class="px-4 py-2.5">
                                            <p class="truncate text-[13px] font-semibold text-stone-900" title="<?php echo e($team['name']); ?>"><?php echo e($team['name']); ?></p>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <p class="truncate text-[13px] text-stone-600" title="<?php echo e($team['captain']); ?>"><?php echo e($team['captain']); ?></p>
                                        </td>
                                        <td class="px-4 py-2.5">
                                            <p class="whitespace-nowrap font-mono text-[12px] font-semibold tracking-tight text-stone-900"><?php echo e($team['payment']); ?></p>
                                            <p class="mt-0.5 whitespace-nowrap text-[11px] font-medium text-emerald-600"><?php echo e($team['method']); ?> &middot; Lunas</p>
                                        </td>
                                        <td class="px-4 py-2.5 text-right">
                                            <button type="button" data-profile-target="<?php echo e($pIndex); ?>"
                                                    class="whitespace-nowrap rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-medium text-slate-600 transition-colors hover:border-rose-200 hover:bg-rose-50 hover:text-rose-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-rose-200">
                                                Lihat profil
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                    <tr>
                                        <td colspan="4" class="px-4 py-10 text-center text-sm font-semibold text-slate-600">Belum ada tim terdaftar.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="h-fit self-start rounded-2xl border border-stone-200/80 bg-white p-3.5 shadow-sm lg:col-span-5">
                    <?php $__empty_1 = true; $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $pIndex => $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <?php
                            $nameParts = explode(' ', $team['captain']);
                            $initials = strtoupper(substr($nameParts[0], 0, 1).substr(end($nameParts), 0, 1));
                        ?>
                        <div class="<?php echo e($pIndex === 0 ? '' : 'hidden'); ?>" data-profile-panel="<?php echo e($pIndex); ?>">
                            <div class="rounded-xl border border-stone-800/10 bg-gradient-to-br from-stone-900 to-stone-800 p-4 text-white">
                                <div class="flex items-center justify-between gap-3">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-white/60">Profil Kapten</p>
                                    <span class="rounded-full border border-white/20 bg-white/10 px-2 py-0.5 text-[10px] font-semibold text-white/80">Kapten</span>
                                </div>
                                <div class="mt-4 flex items-center gap-3">
                                    <div class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-full bg-white/15 text-base font-bold ring-4 ring-white"><?php echo e($initials); ?></div>
                                    <div class="min-w-0">
                                        <p class="truncate text-lg font-bold text-white"><?php echo e($team['captain']); ?></p>
                                        <p class="mt-0.5 truncate text-xs text-white/70">&#64;<?php echo e($team['handle']); ?> &middot; <?php echo e($team['name']); ?></p>
                                    </div>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    <span class="rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">&#64;<?php echo e($team['handle']); ?></span>
                                </div>
                            </div>

                            <div class="mt-3 rounded-xl border border-stone-100 bg-stone-50 p-3 text-[13px] leading-relaxed text-stone-600"><?php echo e($team['bio']); ?></div>

                            <div class="mt-3 grid grid-cols-2 gap-2.5">
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-rose-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Email</p>
                                    </div>
                                    <p class="mt-1 break-all text-[12px] font-semibold text-stone-900"><?php echo e($team['email']); ?></p>
                                </div>
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-amber-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">No. HP</p>
                                    </div>
                                    <p class="mt-1 whitespace-nowrap text-[12px] font-semibold text-stone-900"><?php echo e($team['phone']); ?></p>
                                </div>
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">Domisili</p>
                                    </div>
                                    <p class="mt-1 truncate text-[12px] font-semibold text-stone-900" title="<?php echo e($team['domisili']); ?>"><?php echo e($team['domisili']); ?></p>
                                </div>
                                <div class="rounded-xl border border-stone-200/70 bg-white p-3">
                                    <div class="flex items-center gap-1.5">
                                        <span class="h-1.5 w-1.5 rounded-full bg-sky-400"></span>
                                        <p class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400">No. Pembayaran</p>
                                    </div>
                                    <p class="mt-1 whitespace-nowrap font-mono text-[11px] font-semibold tracking-tight text-stone-900"><?php echo e($team['payment']); ?></p>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p class="p-4 text-sm text-slate-400">Belum ada profil kapten.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-detail-tab]'));
            var panels = Array.prototype.slice.call(document.querySelectorAll('[data-detail-panel]'));
            if (!tabs.length) return;

            var activeClasses = ['bg-stone-900', 'text-white'];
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

            document.querySelectorAll('[data-detail-panel="peserta"]').forEach(function (panel) {
                var buttons = Array.prototype.slice.call(panel.querySelectorAll('[data-profile-target]'));
                if (!buttons.length) return;

                function selectProfile(index) {
                    panel.querySelectorAll('[data-profile-row]').forEach(function (row) {
                        var selected = row.getAttribute('data-profile-row') === index;
                        row.classList.toggle('bg-rose-50', selected);
                        row.classList.toggle('hover:bg-slate-50/80', !selected);
                    });
                    panel.querySelectorAll('[data-profile-panel]').forEach(function (card) {
                        card.classList.toggle('hidden', card.getAttribute('data-profile-panel') !== index);
                    });
                }

                buttons.forEach(function (button) {
                    button.addEventListener('click', function () {
                        selectProfile(button.getAttribute('data-profile-target'));
                    });
                });
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.admin-panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/admin/turnamen-detail.blade.php ENDPATH**/ ?>