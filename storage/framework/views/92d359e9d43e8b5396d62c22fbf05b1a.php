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
    $poster = $t['banner_image'] ?? null;
    if ($poster && ! \Illuminate\Support\Str::startsWith($poster, ['http://', 'https://', '/'])) {
        $poster = asset($poster);
    }
    $link = ! empty($t['slug'])
        ? route('detail-turnamen.premium', ['slug' => $t['slug']])
        : route('detail-turnamen', $t['id']);
    $teams = $t['teams'] ?? ((int) ($t['quota'] ?? 8) . ' TIM');
    $price = (int) ($t['price'] ?? 0);
    $priceLabel = $price > 0 ? 'Rp ' . number_format($price, 0, ',', '.') : 'Gratis';
    $badge = ucfirst($t['package'] ?? 'premium');
    $remaining = max(0, (int) ($t['quota'] ?? 0) - (int) ($t['participants'] ?? 0));
?>

<a href="<?php echo e($link); ?>"
    class="group relative aspect-[3/4] w-full cursor-pointer overflow-hidden rounded-2xl shadow-lg transition-all duration-300 ease-in-out hover:-translate-y-2 hover:shadow-2xl">
    <?php if($poster): ?>
        <img src="<?php echo e($poster); ?>" alt="<?php echo e($t['title']); ?>" class="absolute inset-0 z-0 h-full w-full object-cover object-top transition-transform duration-500 group-hover:scale-105"
            onerror="this.onerror=null;this.src='<?php echo e(asset('images/posters/poster1.jpg')); ?>';">
    <?php else: ?>
        <div class="absolute inset-0 z-0 h-full w-full bg-arena-ink"></div>
    <?php endif; ?>

    <div class="absolute inset-0 z-10 bg-gradient-to-t from-[#050B14] via-[#050B14]/90 to-transparent"></div>

    <span class="absolute left-4 top-4 z-20 rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-white backdrop-blur-md"><?php echo e($badge); ?></span>
    <span class="absolute right-4 top-4 z-20 rounded-full border border-white/20 bg-white/10 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.14em] text-white backdrop-blur-md"><?php echo e($teams); ?></span>
    <?php if($remaining === 1): ?>
        <span class="absolute right-4 top-12 z-20 bg-red-100 text-red-600 border border-red-200 px-2.5 py-1 rounded text-[10px] font-bold animate-pulse">SISA 1 SLOT</span>
    <?php endif; ?>

    <div class="absolute bottom-0 left-0 z-20 flex w-full flex-col gap-2 p-4">
        <h3 class="line-clamp-2 text-lg font-bold leading-snug text-white drop-shadow-md"><?php echo e($t['title']); ?></h3>

        <div class="flex w-full items-end justify-between gap-2 border-t border-white/20 pt-2">
            <div class="flex min-w-0 flex-col">
                <p class="text-[10px] uppercase tracking-wider text-gray-400">Pool Prize</p>
                <p class="money whitespace-nowrap text-sm font-extrabold text-white">
                    Rp <?php echo e(number_format($t['prize_pool'] ?? 0, 0, ',', '.')); ?>

                </p>
            </div>
            <div class="flex min-w-0 flex-col text-right">
                <p class="text-right text-[10px] uppercase tracking-wider text-gray-400">Harga</p>
                <p class="money whitespace-nowrap text-right text-sm font-bold text-amber-400"><?php echo e($priceLabel); ?></p>
            </div>
        </div>

        <span class="mt-4 flex w-full items-center justify-center gap-1.5 rounded-lg border border-white/20 bg-white/10 py-2 text-xs font-semibold text-white backdrop-blur-sm transition-all duration-300 hover:bg-white hover:text-black">
            Lihat Detail
            <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" />
            </svg>
        </span>
    </div>
</a>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/components/cards/poster-card.blade.php ENDPATH**/ ?>