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
    $isLive = ($t['status'] ?? null) === 'berjalan';
    $isFinished = ($t['status'] ?? null) === 'selesai';
    $isOpen = ! $isLive && ! $isFinished;
    $currentRound = $t['current_round'] ?? 'Round 2 (Semifinal)';
    $statusBorder = $isLive
        ? 'border-l-red-500'
        : ($isFinished ? 'border-l-slate-300' : 'border-l-green-500');
?>

<a href="<?php echo e($link); ?>"
    class="group relative flex h-full flex-col justify-between rounded-2xl border border-slate-200 border-l-4 <?php echo e($statusBorder); ?> bg-white p-4 shadow-sm transition-all duration-300 hover:-translate-y-0.5 hover:shadow-md">
    <div class="mb-2 flex w-full items-start justify-between">
        <div class="flex min-w-0 items-center gap-2">
            <div class="grid h-10 w-10 shrink-0 place-items-center rounded-lg font-mono text-[10px] font-semibold tracking-wide"
                style="background-color: <?php echo e($game['accent']); ?>14; color: <?php echo e($game['accent']); ?>;">
                <?php echo e($game['short']); ?>

            </div>

            <div class="min-w-0">
                <div class="flex min-w-0 items-center gap-2">
                    <h3 class="line-clamp-1 min-w-0 flex-1 text-sm font-bold text-slate-900"><?php echo e($t['title']); ?></h3>
                    <span class="shrink-0 rounded-md bg-slate-100 px-2 py-0.5 text-[9px] font-bold uppercase tracking-wide text-slate-700"><?php echo e($pkg); ?></span>
                </div>

                <?php if($isLive): ?>
                    <p class="mt-0.5 text-[11px] font-medium text-red-400">Sedang berjalan di: <?php echo e($currentRound); ?></p>
                <?php endif; ?>
            </div>
        </div>

        <svg class="h-3.5 w-3.5 shrink-0 text-slate-400 transition-colors group-hover:text-[#cc3333]" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" />
        </svg>
    </div>

    <p class="mb-2 flex flex-wrap items-center gap-2 text-[11px] font-medium text-slate-500">
        <span><?php echo e($t['mode']); ?></span>
        <span class="text-slate-300">·</span>
        <span><?php echo e($filled); ?>/<?php echo e($slots); ?> tim</span>
        <span class="text-slate-300">·</span>
        <span><?php echo e($t['date_label']); ?></span>
    </p>

    <div class="mt-auto flex w-full items-end justify-between border-t border-slate-100 pt-3">
        <div class="flex flex-col gap-1">
            <?php if($isLive): ?>
                <span class="flex items-center gap-1 rounded-md border border-red-200 bg-red-50 px-2 py-0.5 text-[9px] font-bold text-red-600">
                    <span class="h-1 w-1 rounded-full bg-red-500 animate-pulse"></span>
                    LIVE NOW
                </span>
            <?php elseif($isFinished): ?>
                <span class="rounded-md border border-slate-200 bg-slate-100 px-2 py-0.5 text-[9px] font-bold text-slate-500">
                    SELESAI
                </span>
            <?php else: ?>
                <span class="rounded-md border border-green-200 bg-green-50 px-2 py-0.5 text-[9px] font-bold text-green-600">
                    BUKA PENDAFTARAN
                </span>
            <?php endif; ?>

            <?php if($isOpen && $remaining === 1): ?>
                <span class="text-[8px] font-bold uppercase tracking-widest text-red-500">SISA 1 SLOT</span>
            <?php endif; ?>
        </div>

        <div class="text-right">
            <p class="text-[8px] font-bold uppercase tracking-widest text-slate-400">Pool prize</p>
            <p class="mt-0.5 text-base font-extrabold leading-none text-slate-900">Rp <?php echo e(number_format($t['prize_pool'], 0, ',', '.')); ?></p>
        </div>
    </div>
</a>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/components/cards/grid-card.blade.php ENDPATH**/ ?>