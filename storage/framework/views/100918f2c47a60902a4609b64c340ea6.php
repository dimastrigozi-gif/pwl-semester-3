<?php $__env->startSection('title', $t['title'] . ' — ArenaHub'); ?>
<?php $__env->startSection('description', 'Detail turnamen, pool prize, dan pendaftaran tim.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $user = auth()->user() ?? session('user');
        $games = [
            'mlbb' => ['name' => 'Mobile Legends', 'short' => 'ML', 'accent' => '#C4453C', 'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/985d8a2be27447c574983a15571bdb32_generated_image.png'],
            'valorant' => ['name' => 'Valorant', 'short' => 'VAL', 'accent' => '#6B8F71', 'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/6d7b182014adce83e60bccefa2c868ae_generated_image.png'],
            'efootball' => ['name' => 'eFootball', 'short' => 'EFB', 'accent' => '#C99A3C', 'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/87a0ae8a27e1fe34e1e8fa3b81f09bdd_generated_image.png'],
        ];
        $game = $games[$t['game_id']] ?? $games['mlbb'];
        $packages = ['reguler' => 'Reguler', 'promosi' => 'Promosi', 'premium' => 'Premium'];
        $pkg = $packages[$t['package'] ?? 'reguler'] ?? 'Reguler';
        $image = ! empty($t['banner_image']) ? $t['banner_image'] : $game['poster'];
        $filled = (int) $t['participants'];
        $slots = (int) $t['quota'];
        $full = $filled >= $slots;
        $isLive = ($t['status'] ?? null) === 'berjalan';
        $isFinished = ($t['status'] ?? null) === 'selesai';
        $open = in_array($t['status'], ['mencari_peserta', 'upcoming'], true) && ! $full;
        $pool = (int) $t['prize_pool'];
        $breakdown = \App\Modules\Tournaments\Services\TournamentPackage::breakdown($t['package'] ?? 'reguler', (int) ($t['quota'] ?? 16));
        $prizeRows = [
            ['label' => 'Juara 1', 'icon' => 'trophy', 'amount' => (int) ($t['prize_1'] ?? $breakdown['prizes'][0]['amount'])],
            ['label' => 'Juara 2', 'icon' => 'medal', 'amount' => (int) ($t['prize_2'] ?? $breakdown['prizes'][1]['amount'])],
            ['label' => 'MVP', 'icon' => 'star', 'amount' => (int) ($t['prize_mvp'] ?? $breakdown['prizes'][2]['amount'])],
        ];
        $organizerName = $t['organizer_name'] ?? 'ArenaHub';
        $currentRound = $t['current_round'] ?? 'Round 2 (Semifinal)';
        $statusLabel = $t['status_label'] ?? ([
            'mencari_peserta' => 'Buka Pendaftaran',
            'upcoming' => 'Buka Pendaftaran',
            'berjalan' => 'LIVE NOW - ' . $currentRound,
            'selesai' => 'SELESAI',
        ][$t['status']] ?? 'Buka Pendaftaran');
        $statusOpen = in_array($t['status'], ['mencari_peserta', 'upcoming'], true);
        $statusChipClass = $isLive
            ? 'border-red-200 bg-red-100 text-red-700 animate-pulse'
            : ($isFinished
                ? 'border-slate-200 bg-slate-100 text-slate-600'
                : ($statusOpen ? 'border-arena-sage/30 bg-arena-sage/10 text-[#42664A]' : 'border-slate-200 bg-slate-100 text-slate-500'));
        $statusDotClass = $isLive ? 'bg-red-700' : ($isFinished ? 'bg-slate-400' : ($statusOpen ? 'bg-arena-sage' : 'bg-slate-400'));
        $winner1 = $t['winner_1'] ?? 'EVOS Glory';
        $winner2 = $t['winner_2'] ?? 'RRQ Hoshi';
        $mvpWinner = $t['mvp'] ?? 'Oura';
        $isValorant = ($t['game_id'] ?? '') === 'valorant';
        $accentFrom = $isValorant ? '#FF4655' : '#FFD700';
        $accentTo = $isValorant ? '#FF007F' : '#FF8C00';

        $isLegends16 = str_contains($t['title'] ?? '', 'Premium 16 Team');
        $dummyTeams = [
            ['id' => 1, 'teamName' => 'EVOS Glory', 'captain' => 'Oura', 'gameId' => '12345678'],
            ['id' => 2, 'teamName' => 'RRQ Hoshi', 'captain' => 'Albert', 'gameId' => '23456789'],
            ['id' => 3, 'teamName' => 'ONIC Esports', 'captain' => 'Butsss', 'gameId' => '34567890'],
            ['id' => 4, 'teamName' => 'Bigetron Alpha', 'captain' => 'Kairi', 'gameId' => '45678901'],
            ['id' => 5, 'teamName' => 'Alter Ego', 'captain' => 'Celiboy', 'gameId' => '56789012'],
            ['id' => 6, 'teamName' => 'Geek Fam', 'captain' => 'Baloy', 'gameId' => '67890123'],
            ['id' => 7, 'teamName' => 'Aura Fire', 'captain' => 'High', 'gameId' => '78901234'],
            ['id' => 8, 'teamName' => 'Rebellion Zion', 'captain' => 'Widy', 'gameId' => '89012345'],
            ['id' => 9, 'teamName' => 'Dewa United', 'captain' => 'Bottle', 'gameId' => '90123456'],
            ['id' => 10, 'teamName' => 'Team Liquid ID', 'captain' => 'Jayden', 'gameId' => '01234567'],
            ['id' => 11, 'teamName' => 'Fnatic ONIC', 'captain' => 'Kiboy', 'gameId' => '11223344'],
            ['id' => 12, 'teamName' => 'Sanz Esports', 'captain' => 'Vyn', 'gameId' => '22334455'],
            ['id' => 13, 'teamName' => 'Red Bull Rebellion', 'captain' => 'Rippo', 'gameId' => '33445566'],
            ['id' => 14, 'teamName' => 'TNC Pro Team', 'captain' => 'Tzy', 'gameId' => '44556677'],
            ['id' => 15, 'teamName' => 'Aura Esports', 'captain' => 'Ferxiic', 'gameId' => '55667788'],
        ];

        $teamList = [];
        if ($isLegends16) {
            foreach ($dummyTeams as $team) {
                $teamList[] = ['teamName' => $team['teamName'], 'captain' => $team['captain'], 'gameId' => $team['gameId']];
            }
        } else {
            foreach (($participants ?? []) as $participant) {
                $teamList[] = [
                    'teamName' => $participant['team_name'] ?? 'Tim',
                    'captain' => ($participant['captain_name'] ?? '') ?: '—',
                    'gameId' => str_pad((string) ($participant['seed'] ?? (count($teamList) + 1)), 2, '0', STR_PAD_LEFT),
                ];
            }
        }
        if (count($teamList) === 0 && $filled > 0) {
            foreach (array_slice($dummyTeams, 0, min($filled, count($dummyTeams))) as $team) {
                $teamList[] = ['teamName' => $team['teamName'], 'captain' => $team['captain'], 'gameId' => $team['gameId']];
            }
        }
        $waitingSlots = max(0, $slots - max($filled, count($teamList)));
    ?>

    <style>
        .pool-prize-text {
            font-weight: 900;
            background: linear-gradient(90deg, #B8860B, #FF8C00);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .progress-container {
            width: 100%;
            height: 8px;
            background: #EFE8E0;
            border-radius: 10px;
            overflow: hidden;
            margin-top: 8px;
        }
        .progress-fill {
            position: relative;
            height: 100%;
            width: var(--bar-width);
            background: linear-gradient(90deg, var(--bar-from), var(--bar-to));
            border-radius: 10px;
            overflow: hidden;
            animation: detailGrow 1.5s ease-in-out both;
        }
        .progress-fill::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.8), transparent);
            transform: translateX(-100%);
            animation: detailShimmer 2s infinite;
        }
        @keyframes detailGrow {
            from { width: 0; }
            to { width: var(--bar-width); }
        }
        @keyframes detailShimmer {
            100% { transform: translateX(100%); }
        }
        .waiting-text {
            animation: waitingPulse 1.8s ease-in-out infinite;
        }
        @keyframes waitingPulse {
            0%, 100% { opacity: 0.4; }
            50% { opacity: 1; }
        }
        @media (prefers-reduced-motion: reduce) {
            .progress-fill, .progress-fill::after, .waiting-text { animation: none; }
        }
    </style>

    <div class="bg-[#F7F5F0]">
        <div class="mx-auto max-w-6xl px-5 py-8 md:px-8 md:py-10">
            <?php if(session('success')): ?>
                <div class="mb-6 flex items-start gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-emerald-800">
                    <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                    </svg>
                    <p class="text-sm font-medium"><?php echo e(session('success')); ?></p>
                </div>
            <?php endif; ?>
            <a href="<?php echo e(route('home')); ?>#turnamen" class="inline-flex items-center gap-1.5 text-[12px] text-slate-500 transition-colors hover:text-slate-900">
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" /></svg>
                Semua turnamen
            </a>

            <div class="mt-6 grid gap-8 lg:grid-cols-[340px_1fr]">
                
                <div class="lg:sticky lg:top-24 lg:h-fit">
                    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">
                        <div class="aspect-[3/4] w-full bg-slate-900">
                            <img src="<?php echo e($image); ?>" alt="<?php echo e($t['title']); ?>" class="h-full w-full object-cover"
                                onerror="this.onerror=null;this.src='<?php echo e(asset('images/posters/poster1.jpg')); ?>';">
                        </div>
                        <div class="p-5">
                            <p class="text-[10px] uppercase tracking-[0.18em] text-slate-500">Pool prize</p>
                            <p class="pool-prize-text mt-1.5 text-[2rem] leading-none tracking-tight">Rp <?php echo e(number_format($pool, 0, ',', '.')); ?></p>
                            <div class="mt-3 flex items-center gap-2 rounded-lg bg-arena-sage/10 px-3 py-2">
                                <svg class="h-4 w-4 shrink-0 text-arena-sage" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" /></svg>
                                <p class="text-[11px] leading-relaxed text-slate-600">Ditahan di escrow sampai juara ditetapkan.</p>
                            </div>
                        </div>
                    </div>

                    <?php if(!empty($isRegistered) && $isRegistered): ?>
                        <div class="mt-3 rounded-xl border border-slate-300 bg-slate-100 px-4 py-3.5 text-center shadow-sm">
                            <p class="text-[13px] font-semibold text-slate-600">Anda Sudah Terdaftar - Menunggu Bracket Dibuka</p>
                        </div>
                    <?php elseif($isLive): ?>
                        <a href="<?php echo e(route('organizer.bracket', $t['id'])); ?>"
                            class="mt-3 flex w-full items-center justify-center gap-2 rounded-xl bg-[#cc3333] px-4 py-3.5 text-center font-bold text-white shadow-lg shadow-red-500/30 transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#b32d2d] hover:shadow-xl">
                            Lihat Bracket <span aria-hidden="true">→</span>
                        </a>
                    <?php elseif($open): ?>
                        <a href="<?php echo e(route('pendaftaran', $t['id'])); ?>"
                            class="mt-3 block w-full rounded-xl bg-gradient-to-r from-[#cc3333] to-[#990000] px-4 py-3.5 text-center font-bold text-white shadow-lg shadow-red-500/30 transition-all duration-300 hover:-translate-y-0.5 hover:shadow-xl">
                            Daftar Turnamen <span class="ml-2">→</span>
                        </a>
                    <?php elseif($isFinished): ?>
                        <div class="mt-3 rounded-xl border border-slate-200 bg-slate-100 px-4 py-3 text-center shadow-sm">
                            <p class="text-[13px] font-semibold text-slate-600">Turnamen Selesai</p>
                        </div>
                    <?php else: ?>
                        <div class="mt-3 rounded-xl border border-slate-200 bg-white px-4 py-3 text-center shadow-sm">
                            <p class="text-[13px] font-semibold text-slate-800"><?php echo e($full ? 'Pendaftaran Ditutup' : 'Pendaftaran Belum Dibuka'); ?></p>
                        </div>
                    <?php endif; ?>
                    <?php if($isFinished): ?>
                        <p class="mt-3 text-sm text-slate-500 text-center">Turnamen telah usai. Selamat kepada para pemenang!</p>
                    <?php elseif($isLive): ?>
                        <p class="mt-3 text-center text-[11px] leading-relaxed text-slate-500">Turnamen sedang berlangsung. Silakan cek Bracket untuk melihat jadwal pertandingan selanjutnya.</p>
                    <?php else: ?>
                        <p class="mt-3 text-center text-[11px] leading-relaxed text-slate-500">Pantau terus halaman ini. ID Room dan Bracket akan segera diperbarui oleh Admin.</p>
                    <?php endif; ?>
                </div>

                
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full bg-arena-sand px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.14em] text-slate-600">Paket <?php echo e($pkg); ?></span>
                        <?php if($isLive): ?>
                            <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-700 px-3 py-1 rounded-md text-xs font-bold animate-pulse border border-red-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-700"></span>
                                LIVE NOW - <?php echo e($currentRound); ?>

                            </span>
                        <?php else: ?>
                            <span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.14em] <?php echo e($statusChipClass); ?>">
                                <span class="h-1.5 w-1.5 rounded-full <?php echo e($statusDotClass); ?>"></span>
                                <?php echo e($statusLabel); ?>

                            </span>
                        <?php endif; ?>
                    </div>

                    <h1 class="mt-4 text-[2rem] font-semibold leading-tight tracking-[-0.035em] text-slate-900 md:text-[2.4rem]"><?php echo e($t['title']); ?></h1>
                    <p class="mt-3 font-mono text-[11px] uppercase tracking-[0.12em] text-slate-500">
                        <?php echo e($game['name']); ?> · <?php echo e($t['mode']); ?> · <?php echo e($filled); ?>/<?php echo e($slots); ?> tim · oleh <?php echo e($organizerName); ?>

                    </p>

                    <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-slate-500">Biaya pendaftaran</p>
                            <p class="mt-1.5 text-[13px] font-medium text-slate-900"><?php echo e($t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis'); ?> / tim</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-slate-500">Tanggal mulai</p>
                            <p class="mt-1.5 text-[13px] font-medium text-slate-900"><?php echo e($t['date_label']); ?></p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-slate-500">Kuota tim</p>
                            <p class="mt-1.5 text-[13px] font-medium text-slate-900"><?php echo e($filled); ?> dari <?php echo e($slots); ?> tim</p>
                        </div>
                        <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-slate-500">Format</p>
                            <p class="mt-1.5 text-[13px] font-medium text-slate-900">Sistem gugur - <?php echo e($slots); ?> Tim</p>
                        </div>
                    </div>

                    <?php if(! empty($t['description'])): ?>
                        <div class="mt-6">
                            <p class="text-[10px] uppercase tracking-[0.18em] text-slate-500">Tentang turnamen</p>
                            <p class="mt-2 text-[13.5px] leading-relaxed text-slate-600"><?php echo e($t['description']); ?></p>
                        </div>
                    <?php endif; ?>

                    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex items-end justify-between gap-3">
                            <div>
                                <p class="text-[10px] uppercase tracking-[0.18em] text-slate-500">Pembagian hadiah</p>
                                <h2 class="mt-1 text-[15px] font-semibold text-slate-900">Prize distribution</h2>
                            </div>
                            <span class="money text-[12px] text-slate-500">Total Rp <?php echo e(number_format($pool, 0, ',', '.')); ?></span>
                        </div>

                        <div class="mt-4 space-y-4">
                            <?php $__currentLoopData = $prizeRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prize): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php $share = $pool > 0 ? (int) round(($prize['amount'] / $pool) * 100) : 0; ?>
                                <div>
                                    <div class="flex items-center justify-between gap-3">
                                        <span class="flex items-center gap-2 text-[12.5px] font-medium text-slate-700">
                                            <span class="inline-flex h-5 w-5 flex-shrink-0 items-center justify-center text-[#C99A3C]" aria-hidden="true">
                                                <?php if($prize['icon'] === 'medal'): ?>
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                                                <?php elseif($prize['icon'] === 'star'): ?>
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m12 3 1.9 5.8H20l-4.9 3.6 1.9 5.8L12 14.6l-5 3.6 1.9-5.8L4 8.8h6.1L12 3Z"/></svg>
                                                <?php else: ?>
                                                    <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                                <?php endif; ?>
                                            </span>
                                            <?php echo e($prize['label']); ?>

                                        </span>
                                        <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-slate-500"><?php echo e($share); ?>%</span>
                                    </div>
                                    <div class="progress-container">
                                        <div class="progress-fill"
                                            style="--bar-width: <?php echo e($share); ?>%; --bar-from: <?php echo e($accentFrom); ?>; --bar-to: <?php echo e($accentTo); ?>;"></div>
                                    </div>
                                    <div class="mt-1.5 flex items-center justify-between gap-3">
                                        <span class="text-[10px] text-slate-400">Dibagikan otomatis oleh sistem</span>
                                        <span class="money text-[12px] font-medium text-slate-700">Rp <?php echo e(number_format($prize['amount'], 0, ',', '.')); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    <?php if($isLive): ?>
                        <div class="mt-5 rounded-xl border border-red-200 bg-red-50/40 p-5">
                            <span class="inline-flex items-center gap-1.5 rounded-md border border-red-200 bg-red-100 px-2.5 py-1 text-[10px] font-bold text-red-700 animate-pulse">
                                <span class="h-1.5 w-1.5 rounded-full bg-red-700"></span>
                                LIVE NOW
                            </span>
                            <p class="mt-2 text-[13px] text-slate-600">Sedang berjalan di: <?php echo e($currentRound); ?>. Room ID dan password dibagikan penyelenggara di halaman bracket.</p>
                            <a href="<?php echo e(route('organizer.bracket', $t['id'])); ?>" class="mt-3 inline-flex rounded-lg bg-slate-900 px-4 py-2 text-[12px] font-medium text-white">Lihat Bracket</a>
                        </div>
                    <?php endif; ?>

                    <?php if($isFinished): ?>
                        <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                            <div class="flex items-center justify-between gap-3">
                                <div>
                                    <p class="text-[10px] uppercase tracking-[0.18em] text-slate-500">Pemenang Turnamen</p>
                                    <h2 class="mt-1 text-[15px] font-semibold text-slate-900">Podium Juara</h2>
                                </div>
                            </div>

                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div class="rounded-xl border border-amber-200 bg-amber-50/50 p-4 text-center">
                                    <p class="text-2xl leading-none">🥇</p>
                                    <p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Juara 1</p>
                                    <p class="mt-1 text-sm font-bold text-slate-900"><?php echo e($winner1); ?></p>
                                </div>
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4 text-center">
                                    <p class="text-2xl leading-none">🥈</p>
                                    <p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">Juara 2</p>
                                    <p class="mt-1 text-sm font-bold text-slate-900"><?php echo e($winner2); ?></p>
                                </div>
                                <div class="rounded-xl border border-slate-200 bg-white p-4 text-center">
                                    <p class="text-2xl leading-none">⭐</p>
                                    <p class="mt-2 text-[10px] font-bold uppercase tracking-widest text-slate-500">MVP</p>
                                    <p class="mt-1 text-sm font-bold text-slate-900"><?php echo e($mvpWinner); ?></p>
                                </div>
                            </div>

                            <a href="<?php echo e(route('organizer.bracket', $t['id'])); ?>"
                                class="mt-4 block w-full rounded-xl bg-slate-900 py-3 text-center font-bold text-white transition-all hover:bg-slate-800">
                                Lihat Bracket Final
                            </a>
                        </div>
                    <?php endif; ?>

                    <div class="mt-6 rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                        <div class="flex flex-wrap items-end justify-between gap-3">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="text-[10px] uppercase tracking-[0.18em] text-slate-500">Peserta terdaftar</p>
                                <?php if($waitingSlots === 1): ?>
                                    <span class="animate-pulse rounded-full border border-red-200 bg-red-100 px-3 py-1 text-xs font-bold text-red-600">Tinggal 1 Slot Lagi!</span>
                                <?php endif; ?>
                            </div>
                            <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-slate-500"><?php echo e($filled); ?>/<?php echo e($slots); ?></span>
                        </div>

                        <div class="mt-4 grid grid-cols-1 md:grid-cols-2 gap-4">
                            <?php $__currentLoopData = $teamList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $team): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center justify-between p-4 bg-white border border-gray-200 rounded-xl shadow-sm hover:shadow-md transition-shadow">
                                    <div class="flex items-center min-w-0">
                                        <div class="w-8 h-8 flex items-center justify-center bg-gray-100 text-gray-500 text-xs font-bold rounded-md mr-3 shrink-0"><?php echo e(str_pad($loop->iteration, 2, '0', STR_PAD_LEFT)); ?></div>
                                        <div class="flex flex-col min-w-0">
                                            <p class="font-bold text-slate-800 text-sm truncate"><?php echo e($team['teamName']); ?></p>
                                            <p class="text-xs text-gray-500 truncate">Kapten: <?php echo e($team['captain']); ?></p>
                                        </div>
                                    </div>
                                    <span class="text-xs font-mono bg-gray-100 text-gray-600 px-2 py-1 rounded shrink-0 ml-3"><?php echo e($team['gameId']); ?></span>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                            <?php for($i = 0; $i < $waitingSlots; $i++): ?>
                                <div class="flex items-center justify-center gap-2 rounded-xl border border-dashed border-slate-300 bg-slate-50 p-4 min-h-[76px]">
                                    <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full border border-dashed border-slate-300 text-slate-400">+</span>
                                    <span class="waiting-text font-mono text-[11px] uppercase tracking-[0.14em] text-slate-400">Waiting for Challenger...</span>
                                </div>
                            <?php endfor; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/public/detail-turnamen.blade.php ENDPATH**/ ?>