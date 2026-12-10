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
        $open = $t['status'] === 'mencari_peserta' && ! $full;
        $pool = (int) $t['prize_pool'];
        $prizeRows = [
            ['label' => 'Juara 1', 'amount' => (int) ($t['prize_1'] ?? round($pool * 0.5))],
            ['label' => 'Juara 2', 'amount' => (int) ($t['prize_2'] ?? round($pool * 0.3))],
            ['label' => 'MVP', 'amount' => (int) ($t['prize_mvp'] ?? $pool - round($pool * 0.5) - round($pool * 0.3))],
        ];
        $organizerName = $t['organizer_name'] ?? 'ArenaHub';
    ?>

    <div class="mx-auto max-w-6xl px-5 py-8 md:px-8 md:py-12">
        <a href="<?php echo e(route('home')); ?>#turnamen" class="inline-flex items-center gap-1.5 text-[12px] text-arena-mute transition-colors hover:text-arena-ink">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" /></svg>
            Semua turnamen
        </a>

        <div class="mt-6 grid gap-8 lg:grid-cols-[340px_1fr]">
            <div class="lg:sticky lg:top-24 lg:h-fit">
                <div class="overflow-hidden rounded-xl border border-arena-line bg-white">
                    <div class="aspect-[3/4] w-full bg-arena-ink">
                        <img src="<?php echo e($image); ?>" alt="<?php echo e($t['title']); ?>" class="h-full w-full object-cover"
                            onerror="this.onerror=null;this.src='<?php echo e(asset('images/posters/poster1.jpg')); ?>';">
                    </div>
                    <div class="p-5">
                        <p class="eyebrow">Pool prize</p>
                        <p class="money mt-1.5 text-[1.6rem] font-medium">Rp <?php echo e(number_format($pool, 0, ',', '.')); ?></p>
                        <div class="mt-3 flex items-center gap-2 rounded-lg bg-arena-sage/10 px-3 py-2">
                            <svg class="h-4 w-4 shrink-0 text-arena-sage" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" /></svg>
                            <p class="text-[11px] leading-relaxed text-arena-ink/70">Ditahan di escrow sampai juara ditetapkan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-arena-sand px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-ink/60">Paket <?php echo e($pkg); ?></span>
                    <?php if (isset($component)) { $__componentOriginal8c81617a70e11bcf247c4db924ab1b62 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.status-badge','data' => ['status' => $t['status']]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('status-badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['status' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t['status'])]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $attributes = $__attributesOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__attributesOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62)): ?>
<?php $component = $__componentOriginal8c81617a70e11bcf247c4db924ab1b62; ?>
<?php unset($__componentOriginal8c81617a70e11bcf247c4db924ab1b62); ?>
<?php endif; ?>
                </div>

                <h1 class="mt-4 text-[2rem] font-semibold leading-tight tracking-[-0.035em] md:text-[2.5rem]"><?php echo e($t['title']); ?></h1>
                <p class="mt-3 font-mono text-[11px] uppercase tracking-[0.12em] text-arena-mute">
                    <?php echo e($game['name']); ?> · <?php echo e($t['mode']); ?> · <?php echo e($filled); ?>/<?php echo e($slots); ?> tim · oleh <?php echo e($organizerName); ?>

                </p>

                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22M18 2H6v7a6 6 0 0 0 12 0V2Z" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Biaya pendaftaran</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium"><?php echo e($t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis'); ?> / tim</p>
                    </div>
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" /><circle cx="12" cy="10" r="3" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Tanggal mulai</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium"><?php echo e($t['date_label']); ?></p>
                    </div>
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Kuota tim</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium"><?php echo e($filled); ?> dari <?php echo e($slots); ?> tim</p>
                    </div>
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Format</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium">Sistem gugur · upper & lower</p>
                    </div>
                </div>

                <?php if(! empty($t['description'])): ?>
                    <div class="mt-7">
                        <p class="eyebrow">Tentang turnamen</p>
                        <p class="mt-2.5 text-[13.5px] leading-relaxed text-arena-ink/75"><?php echo e($t['description']); ?></p>
                    </div>
                <?php endif; ?>

                <div class="mt-7 rounded-xl border border-arena-line bg-white p-5">
                    <p class="eyebrow">Pembagian hadiah</p>
                    <div class="mt-4 space-y-3">
                        <?php $__currentLoopData = $prizeRows; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $prize): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php $share = $pool > 0 ? (int) round(($prize['amount'] / $pool) * 100) : 0; ?>
                            <div>
                                <div class="flex items-baseline justify-between gap-4">
                                    <span class="text-[12.5px] text-arena-ink/75"><?php echo e($prize['label']); ?></span>
                                    <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-arena-mute"><?php echo e($share); ?>%</span>
                                </div>
                                <div class="mt-1.5 flex items-center gap-3">
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-arena-sand">
                                        <div class="h-full rounded-full bg-arena-terra" style="width: <?php echo e($share); ?>%"></div>
                                    </div>
                                    <span class="money w-24 text-right text-[12px]">Rp <?php echo e(number_format($prize['amount'], 0, ',', '.')); ?></span>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>

                <?php if($t['status'] === 'berjalan'): ?>
                    <div class="mt-5 rounded-xl border border-arena-terra/25 bg-arena-terra/5 p-5">
                        <p class="eyebrow">Turnamen berjalan</p>
                        <p class="mt-2 text-[13px] text-arena-ink/80">Room ID dan password dibagikan penyelenggara di halaman bracket.</p>
                        <a href="<?php echo e(route('organizer.bracket', $t['id'])); ?>" class="mt-3 inline-flex rounded-lg bg-arena-ink px-4 py-2 text-[12px] font-medium text-arena-cream">Buka Bracket</a>
                    </div>
                <?php endif; ?>

                <div class="mt-7">
                    <div class="flex items-end justify-between">
                        <p class="eyebrow">Peserta terdaftar</p>
                        <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-arena-mute"><?php echo e($filled); ?>/<?php echo e($slots); ?></span>
                    </div>
                    <?php if(empty($participants)): ?>
                        <p class="mt-3 rounded-xl border border-dashed border-arena-line p-5 text-[12.5px] text-arena-mute">Belum ada tim terdaftar. Jadilah yang pertama.</p>
                    <?php else: ?>
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            <?php $__currentLoopData = $participants; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $participant): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex items-center gap-3 rounded-lg border border-arena-line bg-white px-3.5 py-2.5">
                                    <span class="grid h-7 w-7 place-items-center rounded-md bg-arena-cream font-mono text-[10.5px] text-arena-mute"><?php echo e(str_pad($participant['seed'], 2, '0', STR_PAD_LEFT)); ?></span>
                                    <div class="min-w-0">
                                        <p class="truncate text-[12.5px] font-medium"><?php echo e($participant['team_name']); ?></p>
                                        <p class="truncate text-[10.5px] text-arena-mute">Kapten <?php echo e($participant['captain_name'] ?: '—'); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="mt-8 rounded-xl border border-arena-line bg-white p-6">
                    <?php if($open): ?>
                        <a href="<?php echo e(route('organizer.buat-turnamen', ['paket' => 'premium'])); ?>"
                            class="mb-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-arena-terra px-5 py-2.5 text-[13px] font-semibold text-white transition-colors hover:bg-[#AF3A32]">
                            Daftar Turnamen
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                        </a>
                        <?php if($user): ?>
                            <form method="POST" action="<?php echo e(route('pendaftaran.store', $t['id'])); ?>">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="game_id" value="<?php echo e($t['game_id']); ?>">
                                <p class="text-[15px] font-medium">Daftarkan tim kamu</p>
                                <p class="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">
                                    Biaya <?php echo e($t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis'); ?> per tim masuk ke kantong escrow dan dikembalikan 100% sebagai hadiah.
                                </p>
                                <?php if($errors->any()): ?>
                                    <p class="mt-2 text-[11.5px] text-arena-terra"><?php echo e($errors->first()); ?></p>
                                <?php endif; ?>
                                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="team_name" class="text-[12px] font-medium">Nama tim</label>
                                        <input id="team_name" name="team_name" value="<?php echo e(old('team_name')); ?>" placeholder="Contoh: Garuda Esport" class="mt-1.5 h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none focus:border-arena-ink/30">
                                    </div>
                                    <div>
                                        <label for="captain_name" class="text-[12px] font-medium">Nama kapten</label>
                                        <input id="captain_name" name="captain_name" value="<?php echo e(old('captain_name', $user['name'] ?? '')); ?>" placeholder="Nama lengkap" class="mt-1.5 h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none focus:border-arena-ink/30">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="whatsapp" class="text-[12px] font-medium">Kontak (WhatsApp / e-wallet)</label>
                                        <input id="whatsapp" name="whatsapp" value="<?php echo e(old('whatsapp')); ?>" placeholder="08xx atau email" class="mt-1.5 h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none focus:border-arena-ink/30">
                                    </div>
                                </div>
                                <button type="submit" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-arena-terra px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                                    Daftar &amp; Bayar ke Escrow
                                </button>
                            </form>
                        <?php else: ?>
                            <p class="text-[15px] font-medium">Masuk untuk mendaftarkan tim</p>
                            <p class="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">Biaya pendaftaran masuk ke escrow dan dikembalikan 100% sebagai hadiah.</p>
                            <a href="<?php echo e(route('signin')); ?>" class="mt-4 inline-flex rounded-lg bg-arena-ink px-5 py-2.5 text-[13px] font-medium text-arena-cream">Masuk</a>
                        <?php endif; ?>
                    <?php else: ?>
                        <div>
                            <p class="text-[14px] font-medium"><?php echo e($full ? 'Kuota peserta penuh' : 'Pendaftaran belum dibuka'); ?></p>
                            <p class="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">
                                <?php echo e($full ? 'Penyelenggara akan mengacak bracket dan memulai turnamen.' : 'Turnamen ini masih menunggu verifikasi admin sebelum pendaftaran dibuka.'); ?>

                            </p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\detail-turnamen.blade.php ENDPATH**/ ?>