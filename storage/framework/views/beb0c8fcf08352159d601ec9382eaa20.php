<?php $__env->startSection('title', 'ArenaHub - Turnamen esports yang dikelola rapi'); ?>
<?php $__env->startSection('description', 'Jelajahi turnamen Mobile Legends, Valorant, dan eFootball dari seluruh Indonesia. Gelar turnamen sendiri dengan escrow aman dan bracket otomatis.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $heroPosters = collect($spotlight)
            ->map(fn ($t) => $t['banner_image'] ?? null)
            ->filter()
            ->take(2)
            ->values()
            ->all();

        $premiumCards = [
            [
                'id' => 7,
                'slug' => 'mlbb-16-team',
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'teams' => '16 TIM',
                'quota' => 16,
                'participants' => 12,
                'prize_pool' => 5000000,
                'price' => 500000,
                'package' => 'premium',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 20 Desember 2026',
                'time' => '19:00',
                'status' => 'upcoming',
                'description' => 'MLBB Legends Cup premium untuk 16 tim terbaik. Pertandingan online dengan bracket double elimination, upper dan lower bracket, serta hadiah dikunci di escrow ArenaHub.',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'prize_1' => 3000000,
                'prize_2' => 1500000,
                'prize_mvp' => 500000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/mlbb-16-team'),
            ],
            [
                'id' => 8,
                'slug' => 'mlbb-8-team',
                'title' => 'MLBB Legends Cup — Premium 8 Team',
                'teams' => '8 TIM',
                'quota' => 8,
                'participants' => 6,
                'prize_pool' => 3000000,
                'price' => 750000,
                'package' => 'premium',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Minggu, 21 Desember 2026',
                'time' => '20:00',
                'status' => 'upcoming',
                'description' => 'MLBB Legends Cup premium untuk 8 tim pilihan. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'banner_image' => asset('images/posters/poster2.jpg'),
                'prize_1' => 1800000,
                'prize_2' => 900000,
                'prize_mvp' => 300000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/mlbb-8-team'),
            ],
        ];

        $promosiCards = [
            [
                'id' => 3,
                'slug' => 'ukm-rpb-cup-efootball',
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'teams' => '16 TIM',
                'quota' => 16,
                'participants' => 8,
                'prize_pool' => 1500000,
                'price' => 150000,
                'package' => 'promosi',
                'game_id' => 'efootball',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 27 Desember 2026',
                'time' => '19:00',
                'status' => 'upcoming',
                'description' => 'Turnamen UKM RPB Cup eFootball untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
                'banner_image' => asset('images/posters/poster3.jpg'),
                'prize_1' => 900000,
                'prize_2' => 450000,
                'prize_mvp' => 150000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/ukm-rpb-cup-efootball'),
            ],
            [
                'id' => 1,
                'slug' => 'mlbb-poliwangi-cup',
                'title' => 'TURNAMEN MLBB POLIWANGI CUP',
                'teams' => '8 TIM',
                'quota' => 8,
                'participants' => 4,
                'prize_pool' => 1100000,
                'price' => 250000,
                'package' => 'promosi',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Minggu, 28 Desember 2026',
                'time' => '20:00',
                'status' => 'upcoming',
                'description' => 'Turnamen MLBB Poliwangi Cup untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'prize_1' => 660000,
                'prize_2' => 330000,
                'prize_mvp' => 110000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/mlbb-poliwangi-cup'),
            ],
        ];

        $regulerCards = [
            [
                'id' => 1,
                'slug' => 'reguler-16-team',
                'title' => 'Turnamen Reguler 16 Tim',
                'teams' => '16 TIM',
                'quota' => 16,
                'participants' => 10,
                'prize_pool' => 330000,
                'price' => 30000,
                'package' => 'reguler',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 3 Januari 2027',
                'time' => '19:00',
                'status' => 'upcoming',
                'description' => 'Turnamen reguler untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'prize_1' => 198000,
                'prize_2' => 99000,
                'prize_mvp' => 33000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/reguler-16-team'),
            ],
            [
                'id' => 3,
                'slug' => 'reguler-8-team',
                'title' => 'Turnamen Reguler 8 Tim',
                'teams' => '8 TIM',
                'quota' => 8,
                'participants' => 5,
                'prize_pool' => 250000,
                'price' => 50000,
                'package' => 'reguler',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Minggu, 4 Januari 2027',
                'time' => '20:00',
                'status' => 'upcoming',
                'description' => 'Turnamen reguler untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'banner_image' => asset('images/posters/poster2.jpg'),
                'prize_1' => 150000,
                'prize_2' => 75000,
                'prize_mvp' => 25000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/reguler-8-team'),
            ],
        ];

        $spotlightCards = [$premiumCards[0], $premiumCards[1], $promosiCards[0], $promosiCards[1]];
        $jadwalCards = [$premiumCards[0], $premiumCards[1], $promosiCards[0], $promosiCards[1], $regulerCards[0], $regulerCards[1]];
    ?>

    <?php if (isset($component)) { $__componentOriginal04f02f1e0f152287a127192de01fe241 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal04f02f1e0f152287a127192de01fe241 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.hero','data' => ['stats' => $stats,'posters' => $heroPosters,'tournaments' => $premiumCards]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('hero'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['stats' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($stats),'posters' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($heroPosters),'tournaments' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($premiumCards)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal04f02f1e0f152287a127192de01fe241)): ?>
<?php $attributes = $__attributesOriginal04f02f1e0f152287a127192de01fe241; ?>
<?php unset($__attributesOriginal04f02f1e0f152287a127192de01fe241); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal04f02f1e0f152287a127192de01fe241)): ?>
<?php $component = $__componentOriginal04f02f1e0f152287a127192de01fe241; ?>
<?php unset($__componentOriginal04f02f1e0f152287a127192de01fe241); ?>
<?php endif; ?>

    
    <section id="turnamen" class="scroll-mt-20 pt-8 pb-6 md:pt-10 md:pb-8">
        <div class="mx-auto max-w-6xl px-6 md:px-8 lg:px-10">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Turnamen Paling Dicari</p>
                    <h2 class="mt-2 text-[1.75rem] font-semibold tracking-[-0.03em] md:text-[2rem]">Paling dicari pekan ini</h2>
                </div>
                <span class="hidden font-mono text-[10px] uppercase tracking-[0.16em] text-arena-mute md:block">Geser &rarr;</span>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <?php $__empty_1 = true; $__currentLoopData = $spotlightCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                    <?php if (isset($component)) { $__componentOriginal49ae7f4cdab31d85d68d8c0fec9d3918 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal49ae7f4cdab31d85d68d8c0fec9d3918 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.poster-card','data' => ['t' => $t,'index' => $index]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('poster-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['t' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t),'index' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($index)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal49ae7f4cdab31d85d68d8c0fec9d3918)): ?>
<?php $attributes = $__attributesOriginal49ae7f4cdab31d85d68d8c0fec9d3918; ?>
<?php unset($__attributesOriginal49ae7f4cdab31d85d68d8c0fec9d3918); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal49ae7f4cdab31d85d68d8c0fec9d3918)): ?>
<?php $component = $__componentOriginal49ae7f4cdab31d85d68d8c0fec9d3918; ?>
<?php unset($__componentOriginal49ae7f4cdab31d85d68d8c0fec9d3918); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                    <p class="rounded-xl border border-dashed border-arena-line p-6 text-[12.5px] text-arena-mute">
                        Belum ada turnamen spotlight. Pilih paket Promosi atau Premium untuk tampil di sini.
                    </p>
                <?php endif; ?>
            </div>
        </div>
    </section>

    
    <section class="mx-auto mt-5 max-w-6xl px-6 md:mt-6 md:px-8 lg:px-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Semua Turnamen</p>
                <h2 class="mt-2 text-[1.75rem] font-semibold tracking-[-0.03em] md:text-[2.1rem]">Jadwal yang sedang dibuka</h2>
            </div>
        </div>

        <div class="mt-7 grid gap-4 md:grid-cols-2">
            <?php $__currentLoopData = array_slice($jadwalCards, 0, 6); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php if (isset($component)) { $__componentOriginal04af38ce61168f4ee73c581cf8cd0675 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal04af38ce61168f4ee73c581cf8cd0675 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.grid-card','data' => ['t' => $t]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('grid-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['t' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal04af38ce61168f4ee73c581cf8cd0675)): ?>
<?php $attributes = $__attributesOriginal04af38ce61168f4ee73c581cf8cd0675; ?>
<?php unset($__attributesOriginal04af38ce61168f4ee73c581cf8cd0675); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal04af38ce61168f4ee73c581cf8cd0675)): ?>
<?php $component = $__componentOriginal04af38ce61168f4ee73c581cf8cd0675; ?>
<?php unset($__componentOriginal04af38ce61168f4ee73c581cf8cd0675); ?>
<?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>

    <?php if (isset($component)) { $__componentOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.feature-grid','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('feature-grid'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b)): ?>
<?php $attributes = $__attributesOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b; ?>
<?php unset($__attributesOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b)): ?>
<?php $component = $__componentOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b; ?>
<?php unset($__componentOriginalbb2a15a1005b683cb0ec5a1ed8d6ab5b); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginala649cfbd6b1ff6fb80672d9879217508 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginala649cfbd6b1ff6fb80672d9879217508 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cta','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cta'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginala649cfbd6b1ff6fb80672d9879217508)): ?>
<?php $attributes = $__attributesOriginala649cfbd6b1ff6fb80672d9879217508; ?>
<?php unset($__attributesOriginala649cfbd6b1ff6fb80672d9879217508); ?>
<?php endif; ?>
<?php if (isset($__componentOriginala649cfbd6b1ff6fb80672d9879217508)): ?>
<?php $component = $__componentOriginala649cfbd6b1ff6fb80672d9879217508; ?>
<?php unset($__componentOriginala649cfbd6b1ff6fb80672d9879217508); ?>
<?php endif; ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/home.blade.php ENDPATH**/ ?>