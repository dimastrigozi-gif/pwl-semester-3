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

<?php
    $escrow = $stats['escrow_terkunci'] ?? ($stats['total_pool_prize'] ?? 29500000);
?>

<div class="relative overflow-hidden rounded-2xl bg-charcoal p-6 text-cream shadow-[0_50px_90px_-45px_rgba(44,38,34,0.65)] md:p-7">
    <div class="pointer-events-none absolute -right-16 -top-20 h-56 w-56 rounded-full bg-terracotta/25 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 -left-10 h-48 w-48 rounded-full bg-sage/20 blur-3xl"></div>

    <div class="relative">
        <div class="flex items-center justify-between gap-3">
            <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-cream/50">Escrow terkunci</p>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-sage/20 px-2.5 py-1 text-[11px] font-semibold text-sage-100">
                <span class="h-1.5 w-1.5 rounded-full bg-sage-100"></span> Dana aman
            </span>
        </div>

        <p class="money mt-4 text-4xl font-semibold tracking-tight text-white">
            Rp <?php echo e(number_format($escrow, 0, ',', '.')); ?>

        </p>
        <p class="mt-2 text-[13px] text-cream/60">Dana hadiah aman sampai juara ditetapkan.</p>

        <div class="mt-6 space-y-3 border-t border-white/10 pt-5">
            <?php $__currentLoopData = [
                'Uang pendaftaran masuk kantong virtual.',
                'Admin mencairkan hadiah ke e-wallet juara.',
                'Bracket diacak sekali klik.',
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="flex items-start gap-2.5 text-[13px]">
                    <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-md bg-sage/20 text-sage-100">
                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                    </span>
                    <span class="text-cream/80"><?php echo e($item); ?></span>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\components\escrow-card.blade.php ENDPATH**/ ?>