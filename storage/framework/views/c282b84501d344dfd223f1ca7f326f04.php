<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['t']));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['t']), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $games = [
        'mlbb' => ['short' => 'ML', 'accent' => '#C4453C'],
        'valorant' => ['short' => 'VAL', 'accent' => '#6B8F71'],
        'efootball' => ['short' => 'EFB', 'accent' => '#C99A3C'],
    ];
    $game = $games[$t['game_id']] ?? $games['mlbb'];
    $packages = ['reguler' => 'Reguler', 'promosi' => 'Promosi', 'premium' => 'Premium'];
    $pkg = $packages[$t['package'] ?? 'reguler'] ?? 'Reguler';
    $filled = (int) ($t['participants'] ?? 0);
    $slots = (int) ($t['quota'] ?? 8);
    $remaining = max(0, $slots - $filled);
    $link = ! empty($t['slug'])
        ? route('detail-turnamen.premium', ['slug' => $t['slug']])
        : route('detail-turnamen', $t['id']);
?>

<a href="<?php echo e($link); ?>"
    class="group flex items-center gap-4 rounded-xl border border-arena-line bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-arena-ink/15 hover:shadow-[0_22px_44px_-32px_rgba(44,38,34,0.55)]">
    <div class="grid h-14 w-14 shrink-0 place-items-center rounded-lg font-mono text-[12px] font-semibold tracking-wide"
        style="background-color: <?php echo e($game['accent']); ?>14; color: <?php echo e($game['accent']); ?>;">
        <?php echo e($game['short']); ?>

    </div>

    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <h3 class="truncate text-[14.5px] font-medium text-arena-ink"><?php echo e($t['title']); ?></h3>
            <span class="shrink-0 rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-700"><?php echo e($pkg); ?></span>
        </div>
        <p class="mt-1 truncate font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
            <?php echo e($t['mode']); ?> · <?php echo e($filled); ?>/<?php echo e($slots); ?> tim · <?php echo e($t['date_label']); ?>

        </p>
        <div class="mt-2">
            <?php if($remaining === 1): ?>
                <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-600 border border-red-200 px-2.5 py-1 rounded text-[10px] font-bold animate-pulse">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                    SISA 1 SLOT
                </span>
            <?php else: ?>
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
            <?php endif; ?>
        </div>
    </div>

    <div class="hidden shrink-0 text-right sm:block">
        <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Pool prize</p>
        <p class="money text-[14px] font-medium">Rp <?php echo e(number_format($t['prize_pool'], 0, ',', '.')); ?></p>
    </div>

    <svg class="h-4 w-4 shrink-0 text-arena-mute transition-all duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-arena-terra" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" />
    </svg>
</a>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\components\grid-card.blade.php ENDPATH**/ ?>