<?php $__env->startSection('title', 'Bracket Turnamen - ArenaHub'); ?>

<?php
    $upperByRound = $matches->where('bracket', 'upper')->groupBy('round')->sortKeys();
    $lowerByRound = $matches->where('bracket', 'lower')->groupBy('round')->sortKeys();
    $finalMatch = $matches->firstWhere('bracket', 'final');
    $isFull = $tournament->paid_registrations_count ?? ($tournament->registrations()->where('status', 'paid')->count());

    $teamName = function ($id) use ($teams) {
        return $id && $teams->has($id) ? $teams[$id]->name : 'TBD';
    };
?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-7xl px-4 py-10">
        <a href="<?php echo e(route('organizer.dashboard')); ?>" class="inline-flex items-center gap-1.5 text-sm text-charcoal-500 hover:text-terracotta">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke dashboard
        </a>

        <?php if(session('success')): ?>
            <div class="mt-4 rounded-lg bg-sage-50 px-4 py-3 text-sm font-medium text-sage-700"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mt-4 rounded-lg bg-terracotta-50 px-4 py-3 text-sm font-medium text-terracotta"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="mt-4 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-terracotta">Bracket Turnamen</p>
                <h1 class="mt-1 font-sora text-2xl font-extrabold md:text-3xl"><?php echo e($tournament->title); ?></h1>
                <p class="mt-1 text-sm text-charcoal-500">
                    <?php echo e($tournament->game_mode ?? '-'); ?> · <?php echo e($isFull); ?>/<?php echo e($tournament->quota); ?> Tim
                    · <?php echo e($upperByRound->count()); ?> ronde upper bracket
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row">
                <?php if($matches->isEmpty() && $tournament->status === 'mencari_peserta'): ?>
                    <form method="POST" action="<?php echo e(route('organizer.bracket.generate', $tournament->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-sage px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-sage-700">
                            Acak Bracket & Simpan
                        </button>
                    </form>
                <?php elseif($tournament->status === 'mencari_peserta'): ?>
                    <form method="POST" action="<?php echo e(route('organizer.mulai-turnamen', $tournament->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                            Mulai Turnamen (Ubah Status ke Berjalan)
                        </button>
                    </form>
                <?php else: ?>
                    <span class="inline-flex w-fit items-center gap-1.5 rounded-lg bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-blue-500"></span>
                        <?php echo e($tournament->status === 'selesai' ? 'Turnamen Selesai' : 'Turnamen Berjalan'); ?>

                    </span>
                <?php endif; ?>
            </div>
        </div>

        <?php if($matches->isEmpty()): ?>
            <div class="mt-8 rounded-2xl border border-dashed border-black/15 bg-white p-10 text-center">
                <p class="font-sora text-lg font-bold">Belum ada bracket</p>
                <p class="mt-1 text-sm text-charcoal-500">
                    <?php if($isFull >= $tournament->quota): ?>
                        Bracket akan disimpan permanen setelah diacak, sehingga hasil tidak berubah saat halaman dimuat ulang.
                    <?php else: ?>
                        Kuota peserta harus penuh sebelum bracket bisa diacak.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <div class="mt-8 rounded-2xl border border-black/5 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="font-sora text-lg font-bold">Upper Bracket</h2>
                    <p class="text-xs text-charcoal-400">Klik nama tim untuk memilih pemenang. Pemenang maju otomatis, pecundang turun ke lower bracket.</p>
                </div>

                <div class="mt-5 overflow-x-auto pb-2">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-<?php echo e(max(3, $upperByRound->count())); ?>">
                        <?php $__currentLoopData = $upperByRound; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $round => $roundMatches): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <p class="mb-3 text-xs font-bold uppercase tracking-wide text-charcoal-400">Round <?php echo e($round); ?></p>
                                <div class="space-y-4">
                                    <?php $__currentLoopData = $roundMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rounded-xl border border-[#E8E0D6] bg-cream p-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[11px] font-semibold uppercase tracking-wide text-terracotta">Match <?php echo e($match->match_number); ?></p>
                                                <?php if($match->winner_id): ?>
                                                    <span class="text-[10px] text-sage-700">Selesai</span>
                                                <?php else: ?>
                                                    <span class="text-[10px] text-charcoal-400">Room</span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="mt-2 space-y-2">
                                                <?php $__currentLoopData = [$match->team1_id, $match->team2_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $teamId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($match->winner_id): ?>
                                                        <div class="rounded-lg border px-3 py-2 text-sm font-semibold <?php echo e($teamId == $match->winner_id ? 'border-sage bg-sage-50 text-sage-700' : 'border-black/5 bg-white text-charcoal-400'); ?>">
                                                            <?php echo e($teamName($teamId)); ?>

                                                            <?php if($teamId && $teamId == $match->winner_id): ?>
                                                                <span class="ml-1 text-[10px] uppercase">Menang</span>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php else: ?>
                                                        <?php if($teamId): ?>
                                                            <form method="POST" action="<?php echo e(route('organizer.match.winner', $match->id)); ?>">
                                                                <?php echo csrf_field(); ?>
                                                                <input type="hidden" name="winner_id" value="<?php echo e($teamId); ?>">
                                                                <button type="submit" class="block w-full rounded-lg border border-black/5 bg-white px-3 py-2 text-left text-sm font-semibold text-charcoal transition hover:border-terracotta/40 hover:text-terracotta">
                                                                    <?php echo e($teamName($teamId)); ?>

                                                                </button>
                                                            </form>
                                                        <?php else: ?>
                                                            <div class="rounded-lg border border-dashed border-black/10 bg-white px-3 py-2 text-sm text-charcoal-400">Menunggu lawan</div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>

                                            <form method="POST" action="<?php echo e(route('organizer.match.room', $match->id)); ?>" class="mt-2 flex gap-1">
                                                <?php echo csrf_field(); ?>
                                                <input type="text" name="room_id" value="<?php echo e(old($match->id.'.room_id', $match->room_id)); ?>" placeholder="Room ID"
                                                    class="w-1/2 rounded-md border border-black/10 bg-white px-2 py-1.5 text-[11px] outline-none focus:border-terracotta">
                                                <input type="text" name="room_password" value="<?php echo e(old($match->id.'.room_password', $match->room_password)); ?>" placeholder="Password"
                                                    class="w-1/2 rounded-md border border-black/10 bg-white px-2 py-1.5 text-[11px] outline-none focus:border-terracotta">
                                                <button type="submit" class="rounded-md bg-charcoal px-2 text-[11px] font-semibold text-white hover:bg-black">Simpan</button>
                                            </form>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <div class="mt-5 rounded-2xl border border-black/5 bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="font-sora text-lg font-bold">Lower Bracket</h2>
                    <p class="text-xs text-charcoal-400">Kekalahan dari upper bracket turun ke sini. Kalah dua kali berarti gugur.</p>
                </div>

                <div class="mt-5 overflow-x-auto pb-2">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-<?php echo e(max(2, $lowerByRound->count())); ?>">
                        <?php $__currentLoopData = $lowerByRound; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $round => $roundMatches): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <p class="mb-3 text-xs font-bold uppercase tracking-wide text-charcoal-400">Lower Round <?php echo e($round); ?></p>
                                <div class="space-y-4">
                                    <?php $__currentLoopData = $roundMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rounded-xl border border-[#E8E0D6] bg-cream p-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[11px] font-semibold uppercase tracking-wide text-terracotta">Match <?php echo e($match->match_number); ?></p>
                                                <?php if($match->winner_id): ?>
                                                    <span class="text-[10px] text-sage-700">Selesai</span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="mt-2 space-y-2">
                                                <?php $__currentLoopData = [$match->team1_id, $match->team2_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teamId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($match->winner_id): ?>
                                                        <div class="rounded-lg border px-3 py-2 text-sm font-semibold <?php echo e($teamId == $match->winner_id ? 'border-sage bg-sage-50 text-sage-700' : 'border-black/5 bg-white text-charcoal-400'); ?>">
                                                            <?php echo e($teamName($teamId)); ?>

                                                        </div>
                                                    <?php elseif($teamId): ?>
                                                        <form method="POST" action="<?php echo e(route('organizer.match.winner', $match->id)); ?>">
                                                            <?php echo csrf_field(); ?>
                                                            <input type="hidden" name="winner_id" value="<?php echo e($teamId); ?>">
                                                            <button type="submit" class="block w-full rounded-lg border border-black/5 bg-white px-3 py-2 text-left text-sm font-semibold text-charcoal transition hover:border-terracotta/40 hover:text-terracotta">
                                                                <?php echo e($teamName($teamId)); ?>

                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <div class="rounded-lg border border-dashed border-black/10 bg-white px-3 py-2 text-sm text-charcoal-400">Menunggu lawan</div>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>

                                            <form method="POST" action="<?php echo e(route('organizer.match.room', $match->id)); ?>" class="mt-2 flex gap-1">
                                                <?php echo csrf_field(); ?>
                                                <input type="text" name="room_id" value="<?php echo e(old($match->id.'.room_id', $match->room_id)); ?>" placeholder="Room ID"
                                                    class="w-1/2 rounded-md border border-black/10 bg-white px-2 py-1.5 text-[11px] outline-none focus:border-terracotta">
                                                <input type="text" name="room_password" value="<?php echo e(old($match->id.'.room_password', $match->room_password)); ?>" placeholder="Password"
                                                    class="w-1/2 rounded-md border border-black/10 bg-white px-2 py-1.5 text-[11px] outline-none focus:border-terracotta">
                                                <button type="submit" class="rounded-md bg-charcoal px-2 text-[11px] font-semibold text-white hover:bg-black">Simpan</button>
                                            </form>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <?php if($finalMatch): ?>
                <div class="mt-5 rounded-2xl border border-terracotta/20 bg-terracotta-50 p-5">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-terracotta">Grand Final</p>
                            <p class="mt-1 font-sora text-lg font-bold text-charcoal"><?php echo e($tournament->title); ?></p>
                        </div>
                        <?php if($finalMatch->winner_id): ?>
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-sage-700">
                                Juara: <?php echo e($teamName($finalMatch->winner_id)); ?>

                            </span>
                        <?php else: ?>
                            <span class="text-xs text-charcoal-500">Menunggu pemenang lower & upper bracket</span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <?php $__currentLoopData = [$finalMatch->team1_id, $finalMatch->team2_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teamId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($finalMatch->winner_id): ?>
                                <div class="rounded-lg border border-white/60 bg-white px-3 py-3 text-sm font-semibold <?php echo e($teamId == $finalMatch->winner_id ? 'text-sage-700' : 'text-charcoal-400'); ?>">
                                    <?php echo e($teamName($teamId)); ?>

                                </div>
                            <?php elseif($teamId): ?>
                                <form method="POST" action="<?php echo e(route('organizer.match.winner', $finalMatch->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="winner_id" value="<?php echo e($teamId); ?>">
                                    <button type="submit" class="w-full rounded-lg border border-black/10 bg-white px-3 py-3 text-sm font-semibold text-charcoal transition hover:border-terracotta hover:text-terracotta">
                                        <?php echo e($teamName($teamId)); ?>

                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="rounded-lg border border-dashed border-terracotta/30 bg-white/70 px-3 py-3 text-sm text-charcoal-400">TBD</div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\organizer\bracket.blade.php ENDPATH**/ ?>