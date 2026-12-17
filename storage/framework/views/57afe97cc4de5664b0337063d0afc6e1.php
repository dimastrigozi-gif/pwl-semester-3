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
    <div class="mx-auto max-w-[1240px] px-4 py-10">
        <a href="<?php echo e(route('organizer.dashboard')); ?>" class="inline-flex items-center gap-1.5 text-sm text-arena-mute hover:text-arena-terra">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke dashboard
        </a>

        <?php if(session('success')): ?>
            <div class="mt-4 rounded-lg bg-arena-sage/10 px-4 py-3 text-sm font-medium text-[#42664A]"><?php echo e(session('success')); ?></div>
        <?php endif; ?>
        <?php if(session('error')): ?>
            <div class="mt-4 rounded-lg bg-arena-terra/5 px-4 py-3 text-sm font-medium text-arena-terra"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="eyebrow">Bracket Turnamen</p>
                <h1 class="mt-2 text-[1.8rem] font-semibold tracking-[-0.03em]"><?php echo e($tournament->title); ?></h1>
                <p class="mt-2 font-mono text-[10.5px] uppercase tracking-[0.12em] text-arena-mute">
                    <?php echo e($tournament->game_mode ?? '-'); ?> · <?php echo e($isFull); ?>/<?php echo e($tournament->quota); ?> Tim
                    · <?php echo e($upperByRound->count()); ?> ronde upper bracket
                </p>
            </div>

            <div class="flex flex-col gap-2 sm:flex-row sm:items-center">
                <?php if($matches->isEmpty() && $tournament->status === 'mencari_peserta'): ?>
                    <form method="POST" action="<?php echo e(route('organizer.bracket.generate', $tournament->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                            Acak Bracket & Simpan
                        </button>
                    </form>
                <?php elseif($tournament->status === 'mencari_peserta'): ?>
                    <form method="POST" action="<?php echo e(route('organizer.mulai-turnamen', $tournament->id)); ?>">
                        <?php echo csrf_field(); ?>
                        <button type="submit" class="inline-flex items-center justify-center gap-2 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                            Mulai Turnamen (Ubah Status ke Berjalan)
                        </button>
                    </form>
                <?php else: ?>
                    <?php if (isset($component)) { $__componentOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.ui.status-badge','data' => ['status' => $tournament->status]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('ui.status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($tournament->status)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8)): ?>
<?php $attributes = $__attributesOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8; ?>
<?php unset($__attributesOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8); ?>
<?php endif; ?>
<?php if (isset($__componentOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8)): ?>
<?php $component = $__componentOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8; ?>
<?php unset($__componentOriginaldf5a194c1ccdd1698e9a89f0cb5bf2c8); ?>
<?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <?php if($matches->isEmpty()): ?>
            <div class="mt-8 rounded-xl border border-dashed border-arena-line bg-white p-10 text-center">
                <p class="text-[15px] font-medium">Belum ada bracket</p>
                <p class="mt-1 text-sm text-arena-mute">
                    <?php if($isFull >= $tournament->quota): ?>
                        Bracket akan disimpan permanen setelah diacak, sehingga hasil tidak berubah saat halaman dimuat ulang.
                    <?php else: ?>
                        Kuota peserta harus penuh sebelum bracket bisa diacak.
                    <?php endif; ?>
                </p>
            </div>
        <?php else: ?>
            <div class="mt-8 rounded-xl border border-arena-line bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="font-heading text-lg font-bold">Upper Bracket</h2>
                    <p class="text-xs text-arena-mute">Klik nama tim untuk memilih pemenang. Pemenang maju otomatis, pecundang turun ke lower bracket.</p>
                </div>

                <div class="mt-5 overflow-x-auto pb-2">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-<?php echo e(max(3, $upperByRound->count())); ?>">
                        <?php $__currentLoopData = $upperByRound; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $round => $roundMatches): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <p class="mb-3 text-xs font-bold uppercase tracking-wide text-arena-mute">Round <?php echo e($round); ?></p>
                                <div class="space-y-4">
                                    <?php $__currentLoopData = $roundMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rounded-xl border border-arena-line bg-arena-cream p-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[11px] font-semibold uppercase tracking-wide text-arena-terra">Match <?php echo e($match->match_number); ?></p>
                                                <?php if($match->winner_id): ?>
                                                    <span class="text-[10px] text-[#42664A]">Selesai</span>
                                                <?php else: ?>
                                                    <span class="text-[10px] text-arena-mute">Room</span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="mt-2 space-y-2">
                                                <?php $__currentLoopData = [$match->team1_id, $match->team2_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $teamId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($match->winner_id): ?>
                                                        <div class="rounded-lg border px-3 py-2 text-sm font-semibold <?php echo e($teamId == $match->winner_id ? 'border-arena-sage bg-arena-sage/10 text-[#42664A]' : 'border-arena-line bg-white text-arena-mute'); ?>">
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
                                                                <button type="submit" class="block w-full rounded-lg border border-arena-line bg-white px-3 py-2 text-left text-sm font-semibold text-arena-ink transition hover:border-arena-ink/30 hover:text-arena-terra">
                                                                    <?php echo e($teamName($teamId)); ?>

                                                                </button>
                                                            </form>
                                                        <?php else: ?>
                                                            <div class="rounded-lg border border-dashed border-arena-line bg-white px-3 py-2 text-sm text-arena-mute">Menunggu lawan</div>
                                                        <?php endif; ?>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>

                                            <form method="POST" action="<?php echo e(route('organizer.match.room', $match->id)); ?>" class="mt-2 flex gap-1">
                                                <?php echo csrf_field(); ?>
                                                <input type="text" name="room_id" value="<?php echo e(old($match->id.'.room_id', $match->room_id)); ?>" placeholder="Room ID"
                                                    class="w-1/2 rounded-md border border-arena-line bg-white px-2 py-1.5 text-[11px] outline-none focus:border-arena-ink/30">
                                                <input type="text" name="room_password" value="<?php echo e(old($match->id.'.room_password', $match->room_password)); ?>" placeholder="Password"
                                                    class="w-1/2 rounded-md border border-arena-line bg-white px-2 py-1.5 text-[11px] outline-none focus:border-arena-ink/30">
                                                <button type="submit" class="rounded-md bg-arena-ink px-2 text-[11px] font-semibold text-white hover:bg-black">Simpan</button>
                                            </form>
                                        </div>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>

            <div class="mt-5 rounded-xl border border-arena-line bg-white p-5 shadow-sm">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="font-heading text-lg font-bold">Lower Bracket</h2>
                    <p class="text-xs text-arena-mute">Kekalahan dari upper bracket turun ke sini. Kalah dua kali berarti gugur.</p>
                </div>

                <div class="mt-5 overflow-x-auto pb-2">
                    <div class="grid grid-cols-1 gap-6 lg:grid-cols-<?php echo e(max(2, $lowerByRound->count())); ?>">
                        <?php $__currentLoopData = $lowerByRound; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $round => $roundMatches): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div>
                                <p class="mb-3 text-xs font-bold uppercase tracking-wide text-arena-mute">Lower Round <?php echo e($round); ?></p>
                                <div class="space-y-4">
                                    <?php $__currentLoopData = $roundMatches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $match): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <div class="rounded-xl border border-arena-line bg-arena-cream p-3">
                                            <div class="flex items-center justify-between">
                                                <p class="text-[11px] font-semibold uppercase tracking-wide text-arena-terra">Match <?php echo e($match->match_number); ?></p>
                                                <?php if($match->winner_id): ?>
                                                    <span class="text-[10px] text-[#42664A]">Selesai</span>
                                                <?php endif; ?>
                                            </div>

                                            <div class="mt-2 space-y-2">
                                                <?php $__currentLoopData = [$match->team1_id, $match->team2_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teamId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                    <?php if($match->winner_id): ?>
                                                        <div class="rounded-lg border px-3 py-2 text-sm font-semibold <?php echo e($teamId == $match->winner_id ? 'border-arena-sage bg-arena-sage/10 text-[#42664A]' : 'border-arena-line bg-white text-arena-mute'); ?>">
                                                            <?php echo e($teamName($teamId)); ?>

                                                        </div>
                                                    <?php elseif($teamId): ?>
                                                        <form method="POST" action="<?php echo e(route('organizer.match.winner', $match->id)); ?>">
                                                            <?php echo csrf_field(); ?>
                                                            <input type="hidden" name="winner_id" value="<?php echo e($teamId); ?>">
                                                            <button type="submit" class="block w-full rounded-lg border border-arena-line bg-white px-3 py-2 text-left text-sm font-semibold text-arena-ink transition hover:border-arena-ink/30 hover:text-arena-terra">
                                                                <?php echo e($teamName($teamId)); ?>

                                                            </button>
                                                        </form>
                                                    <?php else: ?>
                                                        <div class="rounded-lg border border-dashed border-arena-line bg-white px-3 py-2 text-sm text-arena-mute">Menunggu lawan</div>
                                                    <?php endif; ?>
                                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                            </div>

                                            <form method="POST" action="<?php echo e(route('organizer.match.room', $match->id)); ?>" class="mt-2 flex gap-1">
                                                <?php echo csrf_field(); ?>
                                                <input type="text" name="room_id" value="<?php echo e(old($match->id.'.room_id', $match->room_id)); ?>" placeholder="Room ID"
                                                    class="w-1/2 rounded-md border border-arena-line bg-white px-2 py-1.5 text-[11px] outline-none focus:border-arena-ink/30">
                                                <input type="text" name="room_password" value="<?php echo e(old($match->id.'.room_password', $match->room_password)); ?>" placeholder="Password"
                                                    class="w-1/2 rounded-md border border-arena-line bg-white px-2 py-1.5 text-[11px] outline-none focus:border-arena-ink/30">
                                                <button type="submit" class="rounded-md bg-arena-ink px-2 text-[11px] font-semibold text-white hover:bg-black">Simpan</button>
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
                <div class="mt-5 rounded-xl border border-arena-terra/30 bg-arena-terra/5 p-5">
                    <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-wide text-arena-terra">Grand Final</p>
                            <p class="mt-1 font-heading text-lg font-bold text-arena-ink"><?php echo e($tournament->title); ?></p>
                        </div>
                        <?php if($finalMatch->winner_id): ?>
                            <span class="inline-flex items-center gap-1.5 rounded-lg bg-white px-3 py-2 text-sm font-semibold text-[#42664A]">
                                Juara: <?php echo e($teamName($finalMatch->winner_id)); ?>

                            </span>
                        <?php else: ?>
                            <span class="text-xs text-arena-mute">Menunggu pemenang lower & upper bracket</span>
                        <?php endif; ?>
                    </div>

                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <?php $__currentLoopData = [$finalMatch->team1_id, $finalMatch->team2_id]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $teamId): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($finalMatch->winner_id): ?>
                                <div class="rounded-lg border border-white/60 bg-white px-3 py-3 text-sm font-semibold <?php echo e($teamId == $finalMatch->winner_id ? 'text-[#42664A]' : 'text-arena-mute'); ?>">
                                    <?php echo e($teamName($teamId)); ?>

                                </div>
                            <?php elseif($teamId): ?>
                                <form method="POST" action="<?php echo e(route('organizer.match.winner', $finalMatch->id)); ?>">
                                    <?php echo csrf_field(); ?>
                                    <input type="hidden" name="winner_id" value="<?php echo e($teamId); ?>">
                                    <button type="submit" class="w-full rounded-lg border border-arena-line bg-white px-3 py-3 text-sm font-semibold text-arena-ink transition hover:border-arena-terra hover:text-arena-terra">
                                        <?php echo e($teamName($teamId)); ?>

                                    </button>
                                </form>
                            <?php else: ?>
                                <div class="rounded-lg border border-dashed border-arena-terra/30 bg-white/70 px-3 py-3 text-sm text-arena-mute">TBD</div>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/organizer/brackets/show.blade.php ENDPATH**/ ?>