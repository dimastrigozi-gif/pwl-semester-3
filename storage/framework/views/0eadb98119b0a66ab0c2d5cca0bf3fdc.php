<?php $__env->startSection('title', 'Cari Turnamen - ArenaHub'); ?>

<?php
    $activeTanggal = request('tanggal', 'all');
?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-4 py-8">
        <div class="mb-6">
            <h1 class="font-heading text-2xl font-extrabold md:text-3xl">Cari Turnamen</h1>
            <p class="mt-1 text-sm text-arena-mute">Temukan turnamen Mobile Legends, Valorant, dan eFootball yang cocok buat timmu.</p>
        </div>

        
        <form method="GET" action="<?php echo e(route('cari-turnamen')); ?>" class="rounded-xl border border-arena-line bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-arena-mute">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input type="text" name="q" value="<?php echo e($q); ?>" placeholder="Ketik nama turnamen..."
                        class="w-full rounded-lg border border-arena-line bg-arena-cream py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-arena-ink/30">
                </div>

                <?php if($game): ?>
                    <input type="hidden" name="game" value="<?php echo e($game); ?>">
                <?php endif; ?>

                <button type="submit" class="rounded-lg bg-arena-terra px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#AF3A32]">
                    Cari
                </button>
            </div>
        </form>

        
        <div class="mt-5 flex gap-2 overflow-x-auto pb-1 no-scrollbar">
            <a href="<?php echo e(route('cari-turnamen', ['q' => $q])); ?>"
                class="shrink-0 rounded-lg border px-4 py-2 text-sm font-medium transition <?php echo e($game === '' ? 'border-arena-terra bg-arena-terra text-white' : 'border-arena-line bg-white text-arena-ink hover:border-arena-ink/30'); ?>">
                Semua
            </a>
            <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('cari-turnamen', ['q' => $q, 'game' => $g['id']])); ?>"
                    class="shrink-0 rounded-lg border px-4 py-2 text-sm font-medium transition <?php echo e($game === $g['id'] ? 'border-arena-terra bg-arena-terra text-white' : 'border-arena-line bg-white text-arena-ink hover:border-arena-ink/30'); ?>">
                    <?php echo e($g['name']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        
        <div class="mt-2 flex gap-2 overflow-x-auto pb-1 no-scrollbar">
            <?php $__currentLoopData = $dateStrip; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $chip): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('cari-turnamen', ['q' => $q, 'game' => $game, 'tanggal' => $chip['value']])); ?>"
                    class="shrink-0 rounded-lg border px-3 py-1.5 text-xs font-medium transition <?php echo e($activeTanggal === $chip['value'] ? 'border-charcoal bg-arena-ink text-white' : 'border-arena-line bg-white text-arena-mute hover:border-charcoal/30'); ?>">
                    <?php echo e($chip['label']); ?>

                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <p class="mt-5 text-sm text-arena-mute">
            Menampilkan <span class="font-semibold text-arena-ink"><?php echo e(count($turnamen)); ?></span> turnamen
            <?php if($q): ?> untuk "<span class="font-semibold text-arena-ink"><?php echo e($q); ?></span>" <?php endif; ?>
        </p>

        <?php if(count($turnamen) === 0): ?>
            <div class="mt-4 rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-heading text-lg font-bold">Turnamen tidak ditemukan</p>
                <p class="mt-1 text-sm text-arena-mute">Coba kata kunci atau filter game lain.</p>
                <a href="<?php echo e(route('cari-turnamen')); ?>" class="mt-4 inline-block rounded-lg bg-arena-terra px-4 py-2 text-sm font-semibold text-white hover:bg-[#AF3A32]">
                    Reset Pencarian
                </a>
            </div>
        <?php else: ?>
            <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                <?php $__currentLoopData = $turnamen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $t): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if (isset($component)) { $__componentOriginal7384681052b528b37ea53bc390a6f2a1 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal7384681052b528b37ea53bc390a6f2a1 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.cards.tournament-card','data' => ['t' => $t]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('cards.tournament-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['t' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($t)]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal7384681052b528b37ea53bc390a6f2a1)): ?>
<?php $attributes = $__attributesOriginal7384681052b528b37ea53bc390a6f2a1; ?>
<?php unset($__attributesOriginal7384681052b528b37ea53bc390a6f2a1); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal7384681052b528b37ea53bc390a6f2a1)): ?>
<?php $component = $__componentOriginal7384681052b528b37ea53bc390a6f2a1; ?>
<?php unset($__componentOriginal7384681052b528b37ea53bc390a6f2a1); ?>
<?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/public/tournaments/search.blade.php ENDPATH**/ ?>