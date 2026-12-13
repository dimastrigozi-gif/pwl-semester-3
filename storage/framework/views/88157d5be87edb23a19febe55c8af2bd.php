<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['stats' => []]));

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

foreach (array_filter((['stats' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<div class="mt-12 grid grid-cols-1 gap-3.5 sm:grid-cols-3 md:mt-16">
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <p class="money text-2xl font-semibold text-charcoal">
            <span data-counter="<?php echo e($stats['turnamen_terdaftar'] ?? 0); ?>">0</span>
        </p>
        <p class="mt-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-charcoal-400">Turnamen terdaftar</p>
    </div>
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <p class="money text-2xl font-semibold text-charcoal">
            <span data-counter="<?php echo e($stats['total_pool_prize'] ?? 0); ?>" data-prefix="Rp ">Rp 0</span>
        </p>
        <p class="mt-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-charcoal-400">Total pool prize</p>
    </div>
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <p class="money text-2xl font-semibold text-charcoal">
            <span data-counter="<?php echo e($stats['tim_bertanding'] ?? 0); ?>">0</span>
        </p>
        <p class="mt-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-charcoal-400">Tim bertanding</p>
    </div>
</div>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\components\stat-cards.blade.php ENDPATH**/ ?>