<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['t', 'showBanner' => true]));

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

foreach (array_filter((['t', 'showBanner' => true]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $styles = [
        'mlbb' => ['gradient' => 'from-[#C4453C] to-[#7A2A24]', 'badge' => 'bg-terracotta-50 text-terracotta', 'mark' => 'ML'],
        'valorant' => ['gradient' => 'from-[#2C2622] to-[#4C4039]', 'badge' => 'bg-charcoal/10 text-charcoal', 'mark' => 'VAL'],
        'efootball' => ['gradient' => 'from-[#6B8F71] to-[#3F5A45]', 'badge' => 'bg-sage-50 text-sage-700', 'mark' => 'eF'],
    ];
    $style = $styles[$t['game_id']] ?? $styles['mlbb'];
    $percent = $t['quota'] > 0 ? min(100, round($t['participants'] / $t['quota'] * 100)) : 0;
    $isFinished = ($t['status'] ?? '') === 'selesai';
?>

<article data-tournament-card data-date="<?php echo e($t['date_key']); ?>" data-game="<?php echo e($t['game_id']); ?>"
    class="group flex flex-col overflow-hidden rounded-xl border border-[#E8E0D6] bg-white shadow-sm transition duration-200 hover:-translate-y-1 hover:shadow-md">

    <?php if($showBanner && !empty($t['banner_image'])): ?>
        <div class="relative overflow-hidden">
            <img src="<?php echo e(asset($t['banner_image'])); ?>" alt="<?php echo e($t['title']); ?>" class="w-full aspect-[3/4] object-cover object-top"
                onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1542751371-adc38448a05e?q=80&w=800&auto=format&fit=crop';">

            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-md bg-black/25 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-white backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-sage-100"></span> Online Only
            </span>

            <span class="absolute right-3 top-3 rounded-md px-2 py-1 text-[11px] font-semibold <?php echo e($style['badge']); ?> bg-white/90">
                <?php echo e($t['game']); ?>

            </span>

            <?php if($isFinished): ?>
                <span class="absolute bottom-3 right-3 rounded-md bg-sage px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-white">
                    Selesai
                </span>
            <?php endif; ?>
        </div>
    <?php else: ?>
        <div class="relative h-36 overflow-hidden bg-gradient-to-br <?php echo e($style['gradient']); ?>">
            <div class="absolute inset-0 opacity-25"
                style="background-image: radial-gradient(circle at 18% 22%, #fff 0, transparent 34%), radial-gradient(circle at 82% 78%, #fff 0, transparent 30%);"></div>

            <span class="absolute left-3 top-3 inline-flex items-center gap-1 rounded-md bg-black/25 px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-white backdrop-blur">
                <span class="h-1.5 w-1.5 rounded-full bg-sage-100"></span> Online Only
            </span>

            <span class="absolute right-3 top-3 rounded-md px-2 py-1 text-[11px] font-semibold <?php echo e($style['badge']); ?>">
                <?php echo e($t['game']); ?>

            </span>

            <span class="absolute bottom-3 left-4 font-sora text-3xl font-extrabold tracking-tight text-white/90">
                <?php echo e($style['mark']); ?>

            </span>

            <?php if($isFinished): ?>
                <span class="absolute bottom-3 right-3 rounded-md bg-sage px-2 py-1 text-[10px] font-semibold uppercase tracking-wide text-white">
                    Selesai
                </span>
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <div class="flex flex-1 flex-col p-4">
        <h3 class="font-sora text-[15px] font-bold leading-snug line-clamp-2"><?php echo e($t['title']); ?></h3>

        <p class="mt-1.5 flex items-center gap-1.5 text-xs text-charcoal-400">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5" />
            </svg>
            <?php echo e($t['date_label']); ?> &middot; <?php echo e($t['time']); ?> WIB
        </p>

        <div class="mt-3">
            <div class="flex items-center justify-between text-xs">
                <span class="text-charcoal-500">Kuota peserta</span>
                <span class="font-semibold"><?php echo e($t['participants']); ?>/<?php echo e($t['quota']); ?></span>
            </div>
            <div class="mt-1.5 h-1.5 w-full overflow-hidden rounded-full bg-black/5">
                <div class="h-full rounded-full bg-terracotta" style="width: <?php echo e($percent); ?>%"></div>
            </div>
        </div>

        <div class="mt-3 flex items-center justify-between rounded-lg bg-cream px-3 py-2 text-xs">
            <div>
                <p class="text-charcoal-400">Tiket</p>
                <p class="font-mono font-semibold"><?php echo e($t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis'); ?></p>
            </div>
            <div class="text-right">
                <p class="text-charcoal-400">Hadiah</p>
                <p class="font-mono font-semibold text-terracotta">Rp <?php echo e(number_format($t['prize_pool'], 0, ',', '.')); ?></p>
            </div>
        </div>

        <a href="<?php echo e(route('detail-turnamen', $t['id'])); ?>"
            class="mt-3 inline-flex items-center justify-center gap-1 rounded-lg bg-charcoal px-3 py-2 text-sm font-semibold text-white transition hover:bg-black">
            Lihat Detail
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
            </svg>
        </a>
    </div>
</article>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/components/cards/tournament-card.blade.php ENDPATH**/ ?>