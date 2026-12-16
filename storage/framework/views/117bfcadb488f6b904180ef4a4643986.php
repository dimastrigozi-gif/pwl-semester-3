<?php $__env->startSection('title', 'Dashboard Peserta - ArenaHub'); ?>
<?php $__env->startSection('description', 'Dashboard peserta ArenaHub: pertandingan, notifikasi, jadwal, bracket, dan profil.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $p = $data['profile'];
        $stats = $data['stats'];
        $next = $data['next_match'];
        $featured = $data['featured'];
        $schedule = $data['schedule'] ?? [];
        $bracket = $data['bracket']['rounds'] ?? [];
        $notifications = $data['notifications'] ?? [];
        $activities = $data['activities'] ?? [];
        $hasNext = !empty($next);
        $hasFeatured = !empty($featured);
        $hasBracket = !empty($bracket);
    ?>

    <div class="min-h-screen bg-[#F7F6F2]">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <div class="flex flex-col gap-5 lg:flex-row lg:items-end lg:justify-between">

                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-slate-500">Dashboard Peserta</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Halo, Budi Santoso!</h1>
                    <p class="mt-2 text-sm text-slate-500">Kelola turnamen, cari lawan, dan pantau status kamu di sini.</p>
                </div>

            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
                    <a href="<?php echo e(route('profil')); ?>" class="inline-flex items-center gap-2 rounded-full border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-700 transition-all duration-200 hover:-translate-y-0.5 hover:bg-stone-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0"/></svg>
                        Edit Profil
                    </a>
                    <a href="<?php echo e(route('daftar-turnamen')); ?>" class="inline-flex items-center gap-2 rounded-full bg-[#18181B] px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-black">
                        <svg class="h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-8h10l1.2-7.2a.6.6 0 0 0-.9-.6L14 8l-1.6-4.3a.45.45 0 0 0-.8 0L10 8 5.7 5.2a.6.6 0 0 0-.9.6L6 13Z"/></svg>
                        Cari Turnamen
                    </a>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="mt-6 flex flex-col gap-3 rounded-2xl border border-amber-200/80 bg-amber-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex items-start gap-3">
                        <div class="mt-0.5 grid h-9 w-9 flex-shrink-0 place-items-center rounded-xl bg-amber-100 text-amber-700">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0Zm-9 3.75h.008v.008H12v-.008Z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-semibold text-stone-900">Belum ada data turnamen aktif</p>
                            <p class="mt-0.5 text-xs leading-relaxed text-stone-600">Akun ini belum memiliki pendaftaran turnamen aktif. Jelajahi turnamen untuk mulai bertanding.</p>
                        </div>
                    </div>
                    <a href="<?php echo e(route('daftar-turnamen')); ?>" class="inline-flex flex-shrink-0 items-center justify-center gap-2 rounded-xl bg-[#18181B] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-black">
                        Cari Turnamen
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
                    </a>
                </div>
            <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-3">
                <div class="group rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Turnamen Diikuti</p>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-[#18181B] tabular-nums"><?php echo e($stats['joined']); ?> <span class="text-lg font-semibold text-slate-500">turnamen</span></p>
                            <p class="mt-2 text-[11px] text-slate-500">Riwayat partisipasi akun kamu</p>
                        </div>
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-red-50 text-[#DC2626]">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-8h10l1.2-7.2a.6.6 0 0 0-.9-.6L14 8l-1.6-4.3a.45.45 0 0 0-.8 0L10 8 5.7 5.2a.6.6 0 0 0-.9.6L6 13Z"/></svg>
                        </div>
                    </div>
                </div>
                <div class="group rounded-2xl border border-stone-200/80 bg-[#ECECE6] p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Total Biaya Pendaftaran</p>
                            <p class="mt-3 text-3xl font-extrabold tracking-tight text-[#18181B] tabular-nums">Rp <?php echo e(number_format($stats['total_spent'], 0, ',', '.')); ?></p>
                            <p class="mt-2 inline-flex items-center gap-1.5 text-[11px] font-medium text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>Escrow aman / terverifikasi
                            </p>
                        </div>
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-white/80 text-stone-700">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12V7.5a.75.75 0 0 0-.75-.75H5.25A2.25 2.25 0 0 1 3 4.5m18 7.5v4.5a.75.75 0 0 1-.75.75H5.25A2.25 2.25 0 0 1 3 15V4.5m0 0A2.25 2.25 0 0 1 5.25 2.25h13.5M17.25 13.5h.008v.008h-.008V13.5Z"/></svg>
                        </div>
                    </div>
                </div>
                <div class="group rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md">
                    <div class="flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">E-Wallet Terdaftar</p>
                            <p class="mt-3 text-2xl font-extrabold tracking-tight text-[#18181B] tabular-nums"><?php echo e($stats['wallet']); ?></p>
                            <div class="mt-2">
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-100">
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5"/></svg>
                                    <?php echo e($stats['wallet_status']); ?>

                                </span>
                            </div>
                        </div>
                        <div class="grid h-11 w-11 place-items-center rounded-2xl bg-slate-100 text-slate-600">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3M3.75 5.25h16.5a1.5 1.5 0 0 1 1.5 1.5v10.5a1.5 1.5 0 0 1-1.5 1.5H3.75a1.5 1.5 0 0 1-1.5-1.5V6.75a1.5 1.5 0 0 1 1.5-1.5Z"/></svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12">
                <section class="relative overflow-hidden rounded-3xl bg-[#18181B] p-6 text-white shadow-sm lg:col-span-7 md:p-7">
                    <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-[#DC2626]/20 blur-3xl"></div>
                    <div class="pointer-events-none absolute right-10 top-24 h-40 w-40 rounded-full bg-[#F59E0B]/10 blur-3xl"></div>
                    <?php if($hasNext): ?>
                        <div class="relative">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300/90"><?php echo e($next['eyebrow']); ?></p>
                                    <h2 class="mt-2 text-xl font-bold tracking-tight text-white">Arena Match Center</h2>
                                </div>
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-400/30 bg-amber-400/10 px-3 py-1 text-[10px] font-semibold text-amber-200">
                                    <span class="h-1.5 w-1.5 rounded-full bg-amber-300"></span><?php echo e($next['status']); ?>

                                </span>
                            </div>
                            <div class="mt-6 grid grid-cols-1 items-center gap-4 rounded-2xl border border-white/10 bg-white/[0.03] p-4 md:grid-cols-[1fr_auto_1fr] md:p-5">
                                <div class="flex items-center gap-4 min-w-0">
                                    <div class="grid h-14 w-14 flex-shrink-0 place-items-center rounded-2xl bg-white/10 text-sm font-extrabold text-white ring-1 ring-white/10"><?php echo e($next['team_a']['initials']); ?></div>
                                    <div class="min-w-0">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400"><?php echo e($next['team_a']['label']); ?></p>
                                        <p class="mt-1 truncate text-lg font-bold text-white"><?php echo e($next['team_a']['name']); ?></p>
                                        <p class="mt-0.5 text-xs text-slate-400"><?php echo e($next['team_a']['captain']); ?></p>
                                    </div>
                                </div>
                                <div class="flex flex-col items-center justify-center px-2">
                                    <span class="grid h-12 w-12 place-items-center rounded-full border border-white/10 bg-[#DC2626] text-sm font-extrabold text-white shadow-lg shadow-red-900/30">VS</span>
                                    <p class="mt-2 text-center text-[10px] font-medium text-emerald-300"><?php echo e($next['score_note']); ?></p>
                                </div>
                                <div class="flex items-center gap-4 min-w-0 md:justify-end md:text-right">
                                    <div class="min-w-0 md:order-1">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-slate-400"><?php echo e($next['team_b']['label']); ?></p>
                                        <p class="mt-1 truncate text-lg font-bold text-white"><?php echo e($next['team_b']['name']); ?></p>
                                        <p class="mt-0.5 text-xs text-slate-400"><?php echo e($next['team_b']['captain']); ?></p>
                                    </div>
                                    <div class="grid h-14 w-14 flex-shrink-0 place-items-center rounded-2xl bg-white/10 text-sm font-extrabold text-white ring-1 ring-white/10 md:order-2"><?php echo e($next['team_b']['initials']); ?></div>
                                </div>
                            </div>
                            <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3.5">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Jadwal</p>
                                    <p class="mt-2 text-sm font-semibold text-white"><?php echo e($next['schedule']); ?></p>
                                    <p class="mt-1 text-[11px] text-amber-200/90"><?php echo e($next['countdown']); ?></p>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3.5">
                                    <div class="flex items-start justify-between gap-2">
                                        <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Room ID</p>
                                        <button type="button" data-copy="<?php echo e($next['room_id']); ?>" data-copy-label="Room ID" class="rounded-md px-1.5 py-0.5 text-[10px] font-semibold text-slate-300 transition hover:bg-white/10 hover:text-white">Copy</button>
                                    </div>
                                    <p class="mt-2 font-mono text-base font-bold tracking-wide text-white"><?php echo e($next['room_id']); ?></p>
                                    <p class="mt-1 text-[11px] text-slate-400">Password: <span class="font-mono text-slate-200"><?php echo e($next['room_password']); ?></span></p>
                                </div>
                                <div class="rounded-xl border border-white/10 bg-white/5 p-3.5">
                                    <p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">Mode</p>
                                    <p class="mt-2 text-sm font-semibold text-white"><?php echo e($next['mode']); ?></p>
                                    <p class="mt-1 text-[11px] text-slate-400"><?php echo e($next['mode_note']); ?></p>
                                </div>
                            </div>
                            <div class="mt-5 flex flex-wrap items-center gap-3">
                                <button type="button" id="scroll-bracket-btn" class="inline-flex items-center gap-2 rounded-xl bg-white px-4 py-2.5 text-xs font-semibold text-[#18181B] transition-all duration-200 hover:bg-stone-100">
                                    Lihat Bracket
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
                                </button>
                                <button type="button" data-copy="<?php echo e($next['room_id']); ?>" data-copy-label="Room ID" class="inline-flex items-center gap-2 rounded-xl border border-white/15 bg-white/5 px-4 py-2.5 text-xs font-semibold text-white transition-all duration-200 hover:bg-white/10">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 17.25v3.375c0 .621-.504 1.125-1.125 1.125h-9.75a1.125 1.125 0 0 1-1.125-1.125V7.875c0-.621.504-1.125 1.125-1.125H6.75a9.06 9.06 0 0 1 1.5.124m7.5 10.376h3.375c.621 0 1.125-.504 1.125-1.125V11.25c0-4.46-3.243-8.161-7.5-8.876a9.06 9.06 0 0 0-1.5-.124H9.375c-.621 0-1.125.504-1.125 1.125v3.5"/></svg>
                                    Salin Room ID
                                </button>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="relative flex min-h-[320px] flex-col items-center justify-center py-8 text-center">
                            <div class="grid h-16 w-16 place-items-center rounded-2xl bg-white/5 text-amber-300 ring-1 ring-white/10">
                                <svg class="h-8 w-8" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.6"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-8h10l1.2-7.2a.6.6 0 0 0-.9-.6L14 8l-1.6-4.3a.45.45 0 0 0-.8 0L10 8 5.7 5.2a.6.6 0 0 0-.9.6L6 13Z"/></svg>
                            </div>
                            <p class="mt-5 text-[10px] font-bold uppercase tracking-[0.2em] text-amber-300/90">Match Center</p>
                            <h2 class="mt-2 text-xl font-bold text-white">Belum ada pertandingan terjadwal</h2>
                            <p class="mt-2 max-w-sm text-sm leading-relaxed text-slate-400">Saat kamu terdaftar di turnamen yang berjalan, room ID, lawan, dan countdown akan muncul di sini.</p>
                            <a href="<?php echo e(route('daftar-turnamen')); ?>" class="mt-5 inline-flex items-center gap-2 rounded-xl bg-[#DC2626] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-red-500">Cari Turnamen</a>
                        </div>
                    <?php endif; ?>
                </section>

                <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm lg:col-span-5 md:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-[#18181B]">Notifikasi</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Update pertandingan dan transaksi kamu.</p>
                        </div>
                        <button type="button" id="mark-read-btn" class="text-xs font-semibold text-[#DC2626] transition hover:text-red-700">Tandai dibaca</button>
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2" id="notif-filters">
                        <button type="button" data-notif-filter="all" class="notif-filter rounded-full bg-[#18181B] px-3 py-1.5 text-[11px] font-semibold text-white">Semua</button>
                        <button type="button" data-notif-filter="match" class="notif-filter rounded-full border border-stone-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-stone-50">Match</button>
                        <button type="button" data-notif-filter="dana" class="notif-filter rounded-full border border-stone-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-stone-50">Dana</button>
                    </div>
                    <div class="mt-4 max-h-[360px] space-y-1 overflow-y-auto pr-1" id="notif-list">
                        <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $n): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <div class="notif-item flex gap-3 rounded-xl px-3 py-3 transition-colors duration-150 hover:bg-stone-50" data-notif-type="<?php echo e($n['type']); ?>" data-unread="<?php echo e($n['unread'] ? '1' : '0'); ?>">
                                <span class="notif-dot mt-1.5 h-2 w-2 flex-shrink-0 rounded-full <?php echo e($n['unread'] ? 'bg-[#DC2626]' : 'bg-slate-300'); ?>"></span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-start justify-between gap-3">
                                        <p class="text-sm font-semibold text-stone-900"><?php echo e($n['title']); ?></p>
                                        <span class="flex-shrink-0 text-[11px] text-slate-400"><?php echo e($n['time']); ?></span>
                                    </div>
                                    <p class="mt-0.5 text-xs leading-relaxed text-slate-500"><?php echo e($n['meta']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="rounded-xl border border-dashed border-stone-200 px-4 py-8 text-center text-sm text-slate-500">Belum ada notifikasi.</div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12">
                <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm lg:col-span-5 md:p-6">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400">Turnamen yang Diikuti</p>
                    <?php if($hasFeatured): ?>
                        <div class="mt-2 flex flex-wrap items-start justify-between gap-3">
                            <div>
                                <h2 class="text-xl font-bold tracking-tight text-[#18181B]"><?php echo e($featured['title']); ?></h2>
                                <p class="mt-1 text-xs text-slate-500"><?php echo e($featured['game']); ?></p>
                            </div>
                        </div>
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-2.5 py-1 text-[10px] font-semibold text-red-700 ring-1 ring-inset ring-red-100">
                                <span class="relative flex h-1.5 w-1.5"><span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-red-400 opacity-75"></span><span class="relative inline-flex h-1.5 w-1.5 rounded-full bg-red-500"></span></span>
                                <?php echo e($featured['status_label']); ?>

                            </span>
                            <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-100"><?php echo e($featured['approval_label'] ?? 'Pendaftaran disetujui'); ?></span>
                            <span class="inline-flex items-center rounded-full bg-teal-50 px-2.5 py-1 text-[10px] font-semibold text-teal-700 ring-1 ring-inset ring-teal-100"><?php echo e($featured['payment_label']); ?></span>
                        </div>
                        <div class="mt-5 space-y-0 divide-y divide-stone-100 text-sm">
                            <div class="flex items-center justify-between gap-4 py-3">
                                <span class="text-slate-500">Posisi saat ini</span>
                                <span class="font-semibold text-stone-900"><?php echo e($featured['round']); ?></span>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <span class="text-slate-500">Hasil Round 1</span>
                                <span class="font-semibold text-stone-900"><?php echo e($featured['result']); ?></span>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <span class="text-slate-500">Peserta</span>
                                <div class="text-right">
                                    <span class="font-semibold tabular-nums text-stone-900"><?php echo e($featured['participants']); ?> / <?php echo e($featured['quota']); ?> tim</span>
                                    <div class="mt-1.5 h-1.5 w-28 overflow-hidden rounded-full bg-stone-100">
                                        <div class="h-full rounded-full bg-emerald-500" style="width: <?php echo e(($featured['quota'] && $featured['quota'] !== '-') ? min(100, ($featured['participants']/$featured['quota'])*100) : 100); ?>%"></div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-between gap-4 py-3">
                                <span class="text-slate-500">Biaya pendaftaran</span>
                                <span class="font-semibold tabular-nums text-stone-900">Rp <?php echo e(number_format($featured['fee'], 0, ',', '.')); ?></span>
                            </div>
                            <div class="flex items-start justify-between gap-4 py-3">
                                <span class="text-slate-500">Hadiah</span>
                                <span class="text-right text-xs font-semibold leading-relaxed text-stone-900">
                                    Juara 1 Rp <?php echo e(number_format($featured['prize_1'] ?? 0, 0, ',', '.')); ?><br>
                                    Juara 2 Rp <?php echo e(number_format($featured['prize_2'] ?? 0, 0, ',', '.')); ?><br>
                                    MVP Rp <?php echo e(number_format($featured['prize_mvp'] ?? 0, 0, ',', '.')); ?>

                                </span>
                            </div>
                        </div>
                        <div class="mt-5">
                            <?php if(!empty($featured['tournament_id'])): ?>
                                <a href="<?php echo e(route('detail-turnamen', $featured['tournament_id'])); ?>" class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-700 transition-all duration-200 hover:bg-stone-50">Detail Turnamen</a>
                            <?php else: ?>
                                <a href="<?php echo e(route('daftar-turnamen')); ?>" class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-xs font-semibold text-stone-700 transition-all duration-200 hover:bg-stone-50">Detail Turnamen</a>
                            <?php endif; ?>
                        </div>
                    <?php else: ?>
                        <div class="mt-4 flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-200 bg-stone-50/60 px-5 py-10 text-center">
                            <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-slate-400 ring-1 ring-stone-200">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 18.75h-9m9 0a3 3 0 0 1 3 3h-15a3 3 0 0 1 3-3m9 0v-3.375c0-.621-.503-1.125-1.125-1.125h-.871M7.5 18.75v-3.375c0-.621.504-1.125 1.125-1.125h.872m5.007 0H9.497m5.007 0a7.454 7.454 0 0 1-.982-3.172"/></svg>
                            </div>
                            <p class="mt-4 text-sm font-semibold text-stone-800">Belum ada turnamen diikuti</p>
                            <p class="mt-1 max-w-xs text-xs leading-relaxed text-slate-500">Ikut turnamen untuk melihat progres tim, pembayaran, dan status pendaftaran di sini.</p>
                            <a href="<?php echo e(route('daftar-turnamen')); ?>" class="mt-4 inline-flex items-center rounded-xl bg-[#18181B] px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-black">Cari Turnamen</a>
                        </div>
                    <?php endif; ?>
                </section>

                <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm lg:col-span-7 md:p-6">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-[#18181B]">Jadwal pertandingan saya</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Pantau ronde, hasil, dan jadwal berikutnya.</p>
                        </div>
                        <span class="rounded-full bg-stone-100 px-3 py-1 text-[10px] font-semibold text-slate-600">Zona waktu WIB</span>
                    </div>
                    <div class="mt-5 space-y-3">
                        <?php $__empty_1 = true; $__currentLoopData = $schedule; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <?php
                                $badge = match($item['status_tone'] ?? 'slate') {
                                    'amber' => 'bg-amber-50 text-amber-700 ring-amber-100',
                                    'gold' => 'bg-[#F59E0B]/10 text-amber-700 ring-amber-100',
                                    default => 'bg-slate-100 text-slate-600 ring-slate-200',
                                };
                                $isActive = !empty($item['active']);
                            ?>
                            <div class="flex gap-4 rounded-xl border px-4 py-3.5 transition-colors duration-150 <?php echo e($isActive ? 'border-red-100 bg-red-50/40' : 'border-stone-100 bg-[#FCFCFA] hover:bg-stone-50'); ?>">
                                <div class="w-20 flex-shrink-0">
                                    <p class="text-xs font-semibold text-stone-800"><?php echo e($item['date']); ?></p>
                                    <p class="mt-0.5 font-mono text-[11px] text-slate-500"><?php echo e($item['time'] ?: '?'); ?></p>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-start justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-stone-900"><?php echo e($item['round']); ?></p>
                                            <p class="mt-1 text-xs leading-relaxed text-slate-500"><?php echo e($item['match']); ?></p>
                                            <p class="mt-1 text-[11px] leading-relaxed text-slate-400"><?php echo e($item['detail'] ?? ''); ?></p>
                                        </div>
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-[10px] font-semibold ring-1 ring-inset <?php echo e($badge); ?>"><?php echo e($item['status']); ?></span>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <div class="rounded-2xl border border-dashed border-stone-200 bg-stone-50/60 px-5 py-10 text-center">
                                <p class="text-sm font-semibold text-stone-800">Belum ada jadwal pertandingan</p>
                                <p class="mt-1 text-xs text-slate-500">Jadwal akan muncul setelah turnamen dimulai.</p>
                                <a href="<?php echo e(route('daftar-turnamen')); ?>" class="mt-4 inline-flex items-center rounded-xl bg-[#18181B] px-4 py-2.5 text-xs font-semibold text-white">Cari Turnamen</a>
                            </div>
                        <?php endif; ?>
                    </div>
                </section>
            </div>

            <section id="bracket-section" class="mt-6 scroll-mt-24 rounded-3xl border border-stone-200/80 bg-white p-5 shadow-sm md:p-6">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                    <div>
                        <div class="flex flex-wrap items-center gap-3">
                            <h2 class="text-lg font-bold tracking-tight text-[#18181B]">Bracket turnamen</h2>
                            <?php if(!empty($data['bracket']['status_label'])): ?>
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-red-50 px-3 py-1 text-[10px] font-semibold text-red-700 ring-1 ring-inset ring-red-100">
                                    <span class="h-1.5 w-1.5 rounded-full bg-red-500"></span><?php echo e($data['bracket']['status_label']); ?>

                                </span>
                            <?php endif; ?>
                        </div>
                        <p class="mt-1 text-xs text-slate-500"><?php echo e($hasFeatured ? ($featured['game'] ?? 'Mobile Legends · Bracket 8 tim') : 'Single elimination · 8 tim'); ?></p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2" id="bracket-filters">
                        <button type="button" data-bracket-filter="all" class="bracket-filter rounded-full bg-[#18181B] px-3 py-1.5 text-[11px] font-semibold text-white">Semua</button>
                        <button type="button" data-bracket-filter="r1" class="bracket-filter rounded-full border border-stone-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-stone-50">R1</button>
                        <button type="button" data-bracket-filter="sf" class="bracket-filter rounded-full border border-stone-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-stone-50">SF</button>
                        <button type="button" data-bracket-filter="final" class="bracket-filter rounded-full border border-stone-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-slate-600 hover:bg-stone-50">Final</button>
                    </div>
                </div>

                    <?php if($hasBracket): ?>
                        <style>
                            .bracket-round:not(:last-child)::after {
                                content: '';
                                position: absolute;
                                top: 50%;
                                right: -1.3rem;
                                width: 1.3rem;
                                border-top: 1px dashed #d6d3d1;
                                z-index: 0;
                            }
                            .bracket-round .space-y-4 > *:not(:last-child)::after {
                                content: '';
                                position: absolute;
                                left: 50%;
                                bottom: -1.05rem;
                                height: 1.05rem;
                                border-left: 1px dashed #d6d3d1;
                            }
                            .bracket-round { position: relative; }
                            .bracket-round .match-card { position: relative; }
                        </style>
                        <div class="mt-6 overflow-x-auto pb-2">
                            <div class="relative grid min-w-[980px] grid-cols-3 gap-5">
                            <?php $__currentLoopData = $bracket; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $round): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="bracket-round" data-round="<?php echo e($round['key']); ?>">
                                    <p class="mb-3 text-[10px] font-bold uppercase tracking-[0.16em] text-slate-400"><?php echo e($round['label']); ?></p>
                                    <div class="space-y-4 <?php echo e($round['key'] === 'sf' ? 'pt-10' : ($round['key'] === 'final' ? 'pt-28' : '')); ?>">
                                        <?php $__currentLoopData = $round['matches']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                            <?php
                                                $tone = $m['tone'] ?? 'done';
                                                $cardClass = match($tone) {
                                                    'live' => 'border-red-300 bg-red-50/30 ring-1 ring-red-100',
                                                    'active' => 'border-red-200 bg-white',
                                                    'waiting' => 'border-dashed border-stone-300 bg-stone-50/60',
                                                    default => 'border-stone-200 bg-white',
                                                };
                                                $statusBadge = match($m['status']) {
                                                    'Dijadwalkan' => 'bg-amber-50 text-amber-700',
                                                    'Menunggu' => 'bg-slate-100 text-slate-500',
                                                    'Selesai' => 'bg-stone-100 text-stone-500',
                                                    default => 'bg-slate-100 text-slate-500',
                                                };
                                            ?>
                                            <button type="button" class="match-card group w-full rounded-2xl border <?php echo e($cardClass); ?> p-4 text-left shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:shadow-md focus:outline-none focus-visible:ring-2 focus-visible:ring-red-200"
                                                    data-match-label="<?php echo e($m['label']); ?>" data-match-a="<?php echo e($m['team_a']); ?>" data-match-b="<?php echo e($m['team_b']); ?>" data-score-a="<?php echo e($m['score_a']); ?>" data-score-b="<?php echo e($m['score_b']); ?>" data-match-status="<?php echo e($m['status']); ?>">
                                                <div class="flex items-center justify-between gap-3">
                                                    <span class="text-[10px] font-bold uppercase tracking-[0.1em] text-slate-400"><?php echo e($m['label']); ?></span>
                                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-semibold <?php echo e($statusBadge); ?>"><?php echo e($m['status']); ?></span>
                                                </div>
                                                <div class="mt-3 space-y-2">
                                                    <div class="flex items-center justify-between gap-3">
                                                        <span class="truncate text-sm font-semibold <?php echo e($m['score_a'] !== '-' && $m['score_a'] > $m['score_b'] ? 'text-stone-900' : 'text-stone-700'); ?>"><?php echo e($m['team_a']); ?></span>
                                                        <span class="font-mono text-sm font-bold <?php echo e($m['score_a'] !== '-' && $m['score_a'] > $m['score_b'] ? 'text-[#DC2626]' : 'text-slate-400'); ?>"><?php echo e($m['score_a']); ?></span>
                                                    </div>
                                                    <div class="h-px bg-stone-100"></div>
                                                    <div class="flex items-center justify-between gap-3">
                                                        <span class="truncate text-sm font-semibold <?php echo e($m['score_b'] !== '-' && $m['score_b'] > $m['score_a'] ? 'text-stone-900' : 'text-stone-700'); ?>"><?php echo e($m['team_b']); ?></span>
                                                        <span class="font-mono text-sm font-bold <?php echo e($m['score_b'] !== '-' && $m['score_b'] > $m['score_a'] ? 'text-[#DC2626]' : 'text-slate-400'); ?>"><?php echo e($m['score_b']); ?></span>
                                                    </div>
                                                </div>
                                            </button>
                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                    <p id="match-detail-hint" class="mt-4 text-[11px] text-slate-400">Klik kartu match untuk melihat ringkasan.</p>
                    <div id="match-detail" class="mt-2 hidden rounded-xl border border-stone-200 bg-stone-50 px-4 py-3 text-sm text-stone-700"></div>
                <?php else: ?>
                    <div class="mt-6 flex flex-col items-center justify-center rounded-2xl border border-dashed border-stone-200 bg-stone-50/60 px-5 py-12 text-center">
                        <div class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-slate-400 ring-1 ring-stone-200">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/></svg>
                        </div>
                        <p class="mt-4 text-sm font-semibold text-stone-800">Bracket belum tersedia</p>
                        <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-500">Bracket akan tampil otomatis saat turnamen yang kamu ikuti sudah dimulai.</p>
                        <a href="<?php echo e(route('daftar-turnamen')); ?>" class="mt-4 inline-flex items-center rounded-xl bg-[#18181B] px-4 py-2.5 text-xs font-semibold text-white">Cari Turnamen</a>
                    </div>
                <?php endif; ?>
            </section>

            <div class="mt-6 grid grid-cols-1 gap-5 lg:grid-cols-12">
                <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm lg:col-span-5 md:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-[#18181B]">Profil & biodata</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Informasi akun dan identitas pemain.</p>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="<?php echo e(route('profil')); ?>" class="rounded-lg border border-stone-200 px-3 py-1.5 text-[11px] font-semibold text-stone-700 transition hover:bg-stone-50">Ubah Profil</a>
                            <button type="button" class="edit-biodata inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-xl bg-slate-900 text-white text-xs font-semibold transition-colors cursor-pointer">
                                <svg viewBox="0 0 24 24" fill="none"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4M2 6l9.06 9.06a2.25 2.25 0 0 1 0 3.18l-2.06-2.06a2.25 2.25 0 0 1-3.18 0L2 6"/></svg> Edit Biodata
                            </button>
                        </div>
                    </div>

                    <!-- Total Pendapatan Hadiah -->
                    <div class="mt-4 bg-gradient-to-br from-slate-50 to-amber-50/40 border border-amber-200/70 rounded-2xl p-4 mt-4">
                        <div class="flex items-center gap-2">
                            <Trophy size={16} className="text-amber-600" />
                            <span class="text-[10px] font-bold tracking-widest text-slate-500 uppercase">TOTAL PENDAPATAN</span>
                        </div>
                        <p class="mt-1 text-2xl font-extrabold text-slate-900 tracking-tight">Rp 1.800.000</p>
                        <p class="mt-1 text-xs text-slate-500 leading-relaxed">Akumulasi hadiah juara dari turnamen yang telah kamu menangkan.</p>
                    </div>

                    <div class="mt-5 flex items-center gap-4">
                        <div class="grid h-14 w-14 flex-shrink-0 place-items-center rounded-2xl bg-[#18181B] text-sm font-extrabold text-white"><?php echo e($p['initials']); ?></div>
                        <div>
                            <p class="truncate text-base font-bold text-stone-900"><?php echo e($p['name']); ?></p>
                            <p class="mt-0.5 truncate text-xs text-slate-500"><?php echo e($p['handle']); ?> · Kapten <?php echo e($p['team'] !== 'Belum bergabung tim' ? explode(' (', $p['team'])[0] : 'Tim'); ?></p>
                        </div>
                    </div>

<div class="mt-5 space-y-0 divide-y divide-stone-100 text-sm">
                        <div class="flex items-center justify-between gap-4 py-3"><span class="text-slate-500">Email</span><span class="truncate text-right font-medium text-stone-900"><?php echo e($p['email']); ?></span></div>
                        <div class="flex items-center justify-between gap-4 py-3"><span class="text-slate-500">Nomor telepon</span><span class="font-medium tabular-nums text-stone-900"><?php echo e($p['phone_masked']); ?></span></div>
                        <div class="flex items-center justify-between gap-4 py-3"><span class="text-slate-500">Role akun</span><span class="font-medium text-stone-900"><?php echo e($p['role_label']); ?></span></div>
                        <div class="flex items-center justify-between gap-4 py-3">
                            <span class="text-slate-500">ID in-game (MLBB)</span>
                            <span class="flex items-center gap-2">
                                <span class="font-mono text-xs font-semibold text-stone-900"><?php echo e($p['game_id']); ?></span>
                                <?php if($p['game_id'] !== '-'): ?>
                                    <button type="button" data-copy="<?php echo e($p['game_id']); ?>" data-copy-label="ID game" class="rounded-md border border-stone-200 px-1.5 py-0.5 text-[10px] font-semibold text-slate-500 hover:bg-stone-50">Copy</button>
                                <?php endif; ?>
                            </span>
                        </span>
                    </div>
                </section>

                <section class="rounded-2xl border border-stone-200/80 bg-white p-5 shadow-sm lg:col-span-7 md:p-6">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-[#18181B]">Aktivitas profil</h2>
                            <p class="mt-0.5 text-xs text-slate-500">Jejak aktivitas terbaru akun kamu.</p>
                        </div>
                        <span class="text-xs font-semibold text-slate-400">Log aktivitas akun</span>
                    </div>
                    <div class="mt-5 space-y-0">
                        <?php $__currentLoopData = $activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $a): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php
                                $iconBg = match($a['icon'] ?? 'user') {
                                    'wallet' => 'bg-emerald-50 text-emerald-600',
                                    'trophy' => 'bg-amber-50 text-amber-600',
                                    'key' => 'bg-red-50 text-[#DC2626]',
                                    'check' => 'bg-teal-50 text-teal-600',
                                    'team' => 'bg-slate-100 text-slate-700',
                                    default => 'bg-slate-100 text-slate-600',
                                };
                            ?>
                            <div class="flex gap-4 py-3">
                                <div class="flex flex-col items-center">
                                    <div class="grid h-9 w-9 flex-shrink-0 place-items-center rounded-xl <?php echo e($iconBg); ?>">
                                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="8"/><path stroke-linecap="round" d="M12 7v5l3 2"/></svg>
                                    </div>
                                    <?php if(!$loop->last): ?><div class="mt-2 h-full w-px bg-stone-100"></div><?php endif; ?>
                                </div>
                                <div class="min-w-0 pb-2">
                                    <div class="flex flex-wrap items-baseline gap-x-3 gap-y-1">
                                        <p class="text-sm font-semibold text-stone-900"><?php echo e($a['title']); ?></p>
                                        <span class="text-[11px] text-slate-400"><?php echo e($a['time']); ?></span>
                                    </div>
                                    <p class="mt-0.5 text-xs text-slate-500"><?php echo e($a['meta']); ?></p>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </section>
            </div>
        </div>
    </div>

    <div id="copy-toast" class="pointer-events-none fixed bottom-6 left-1/2 z-50 -translate-x-1/2 translate-y-3 rounded-full bg-[#18181B] px-4 py-2.5 text-xs font-semibold text-white opacity-0 shadow-lg transition-all duration-200">Tersalin</div>
<?php $__env->stopSection(); ?>


<?php $__env->startPush('scripts'); ?>
<script>
(function () {
    var toast = document.getElementById('copy-toast');
    var toastTimer;
    function showToast(msg) {
        if (!toast) return;
        toast.textContent = msg || 'Tersalin!';
        toast.classList.remove('opacity-0', 'translate-y-3');
        toast.classList.add('opacity-100', 'translate-y-0');
        clearTimeout(toastTimer);
        toastTimer = setTimeout(function () {
            toast.classList.add('opacity-0', 'translate-y-3');
            toast.classList.remove('opacity-100', 'translate-y-0');
        }, 1800);
    }

    function copyText(text) {
        if (!text) return Promise.reject();
        if (navigator.clipboard && navigator.clipboard.writeText) {
            return navigator.clipboard.writeText(text);
        }
        return new Promise(function (resolve, reject) {
            var ta = document.createElement('textarea');
            ta.value = text;
            ta.style.position = 'fixed';
            ta.style.opacity = '0';
            document.body.appendChild(ta);
            ta.select();
            try { document.execCommand('copy'); resolve(); }
            catch (e) { reject(e); }
            document.body.removeChild(ta);
        });
    }

    document.querySelectorAll('[data-copy]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var text = btn.getAttribute('data-copy') || '';
            var label = btn.getAttribute('data-copy-label') || '';
            copyText(text).then(function () {
                showToast(label === 'Room ID' ? 'Room ID disalin!' : (label ? label + ' disalin!' : 'Disalin!'));
            }).catch(function () {
                showToast('Gagal menyalin');
            });
        });
    });

    var markRead = document.getElementById('mark-read-btn');
    if (markRead) {
        markRead.addEventListener('click', function () {
            fetch('<?php echo e(route('peserta.notifications.read')); ?>', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: '{}'
            }).then(function (response) {
                if (!response.ok) throw new Error('failed');
                document.querySelectorAll('.notif-item').forEach(function (item) {
                    item.setAttribute('data-unread', '0');
                    var dot = item.querySelector('.notif-dot');
                    if (dot) {
                        dot.classList.remove('bg-[#DC2626]');
                        dot.classList.add('bg-slate-300');
                    }
                });
                showToast('Semua notifikasi ditandai dibaca');
            }).catch(function () {
                showToast('Gagal menandai notifikasi');
            });
        });
    }

    var notifFilters = Array.prototype.slice.call(document.querySelectorAll('[data-notif-filter]'));
    var notifItems = Array.prototype.slice.call(document.querySelectorAll('.notif-item'));
    function setNotifFilter(type) {
        notifFilters.forEach(function (b) {
            var active = b.getAttribute('data-notif-filter') === type;
            b.className = 'notif-filter rounded-full px-3 py-1.5 text-[11px] font-semibold transition-all duration-200 ' +
                (active ? 'bg-[#18181B] text-white' : 'border border-stone-200 bg-white text-slate-600 hover:bg-stone-50');
        });
        notifItems.forEach(function (item) {
            var t = item.getAttribute('data-notif-type');
            var show = type === 'all' || t === type;
            item.classList.toggle('hidden', !show);
        });
    }
    notifFilters.forEach(function (b) {
        b.addEventListener('click', function () { setNotifFilter(b.getAttribute('data-notif-filter')); });
    });

    var scrollBtn = document.getElementById('scroll-bracket-btn');
    if (scrollBtn) {
        scrollBtn.addEventListener('click', function () {
            var target = document.getElementById('bracket-section');
            if (target) target.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    }

    var bracketFilters = Array.prototype.slice.call(document.querySelectorAll('[data-bracket-filter]'));
    var bracketRounds = Array.prototype.slice.call(document.querySelectorAll('.bracket-round'));
    function setBracketFilter(key) {
        bracketFilters.forEach(function (b) {
            var active = b.getAttribute('data-bracket-filter') === key;
            b.className = 'bracket-filter rounded-full px-3 py-1.5 text-[11px] font-semibold transition-all duration-200 ' +
                (active ? 'bg-[#18181B] text-white' : 'border border-stone-200 bg-white text-slate-600 hover:bg-stone-50');
        });
        bracketRounds.forEach(function (r) {
            var show = key === 'all' || r.getAttribute('data-round') === key;
            r.classList.toggle('hidden', !show);
        });
    }
    bracketFilters.forEach(function (b) {
        b.addEventListener('click', function () { setBracketFilter(b.getAttribute('data-bracket-filter')); });
    });

    var detail = document.getElementById('match-detail');
    var hint = document.getElementById('match-detail-hint');
    document.querySelectorAll('.match-card').forEach(function (card) {
        card.addEventListener('click', function () {
            if (!detail) return;
            var label = card.getAttribute('data-match-label') || '';
            var a = card.getAttribute('data-match-a') || '';
            var b = card.getAttribute('data-match-b') || '';
            var sa = card.getAttribute('data-score-a') || '-';
            var sb = card.getAttribute('data-score-b') || '-';
            var status = card.getAttribute('data-match-status') || '';
            detail.innerHTML = '<div class="flex flex-wrap items-center justify-between gap-3">' +
                '<div><p class="text-[10px] font-bold uppercase tracking-[0.12em] text-slate-400">' + label + '</p>' +
                '<p class="mt-1 font-semibold text-stone-900">' + a + ' <span class="text-slate-400">vs</span> ' + b + '</p></div>' +
                '<div class="text-right"><p class="font-mono text-base font-bold text-[#18181B]">' + sa + ' - ' + sb + '</p>' +
                '<p class="mt-0.5 text-[11px] text-slate-500">' + status + '</p></div></div>';
            detail.classList.remove('hidden');
            if (hint) hint.classList.add('hidden');
            document.querySelectorAll('.match-card').forEach(function (c) { c.classList.remove('ring-2','ring-red-200'); });
            card.classList.add('ring-2','ring-red-200');
        });
    });
})();
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/peserta/dashboard.blade.php ENDPATH**/ ?>