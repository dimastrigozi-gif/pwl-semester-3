<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['t', 'index' => 0]));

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

foreach (array_filter((['t', 'index' => 0]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $packages = ['reguler' => 'Reguler', 'promosi' => 'Promosi', 'premium' => 'Premium'];
    $pkg = $packages[$t['package'] ?? 'reguler'] ?? 'Reguler';
    $poster = $t['banner_image'] ?? null;
    if ($poster && ! \Illuminate\Support\Str::startsWith($poster, ['http://', 'https://', '/'])) {
        $poster = asset($poster);
    }
?>

<a href="<?php echo e(route('detail-turnamen', $t['id'])); ?>"
    class="group relative block w-[248px] shrink-0 snap-start overflow-hidden rounded-xl bg-arena-ink sm:w-[286px]">
    <div class="relative aspect-[3/4] w-full">
        <?php if($poster): ?>
            <img src="<?php echo e($poster); ?>" alt="<?php echo e($t['title']); ?>"
                class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                onerror="this.onerror=null;this.src='<?php echo e(asset('images/posters/poster1.jpg')); ?>';">
        <?php else: ?>
            <div class="h-full w-full bg-arena-ink"></div>
        <?php endif; ?>

        <div class="absolute inset-0 bg-gradient-to-t from-[#171310] via-[#171310]/35 to-transparent"></div>

        <div class="absolute inset-x-0 top-0 flex items-start justify-between p-4">
            <span class="rounded-full border border-white/25 bg-white/10 px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-white/90 backdrop-blur">
                <?php echo e($pkg); ?>

            </span>
            <span class="font-mono text-[10px] tracking-[0.14em] text-white/45">
                <?php echo e(str_pad($index + 1, 2, '0', STR_PAD_LEFT)); ?>

            </span>
        </div>

        <div class="absolute inset-x-0 bottom-0 p-4">
            <p class="font-mono text-[10px] uppercase tracking-[0.18em] text-white/60">
                <?php echo e($t['game'] ?? 'Game'); ?> &middot; <?php echo e($t['mode'] ?? 'Online'); ?>

            </p>
            <h3 class="mt-1.5 font-heading text-[19px] font-semibold leading-snug text-white">
                <?php echo e($t['title']); ?>

            </h3>
            <div class="mt-3 flex items-end justify-between">
                <div>
                    <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-white/50">Pool prize</p>
                    <p class="money text-[15px] font-medium text-white">
                        Rp <?php echo e(number_format($t['prize_pool'] ?? 0, 0, ',', '.')); ?>

                    </p>
                </div>
                <span class="inline-flex items-center gap-1 rounded-lg bg-white px-3 py-2 text-[11.5px] font-medium text-arena-ink transition-all duration-300 group-hover:bg-arena-terra group-hover:text-white">
                    Lihat Detail
                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" />
                    </svg>
                </span>
            </div>
        </div>
    </div>
</a>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\components\poster-card.blade.php ENDPATH**/ ?>