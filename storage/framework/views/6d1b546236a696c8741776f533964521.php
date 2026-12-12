<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['exclude' => []]));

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

foreach (array_filter((['exclude' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $menu = collect([
        ['label' => 'Dashboard Peserta', 'note' => 'Turnamen yang kamu ikuti', 'route' => 'peserta.dashboard'],
        ['label' => 'Dashboard Penyelenggara', 'note' => 'Kelola turnamen & bracket', 'route' => 'organizer.dashboard'],
        ['label' => 'Gelar Turnamen', 'note' => 'Buat turnamen baru', 'route' => 'organizer.buat-turnamen'],
        ['label' => 'Daftar Turnamen', 'note' => 'Cari turnamen terbuka', 'route' => 'daftar-turnamen'],
    ])->reject(fn ($item) => in_array($item['route'], $exclude, true))->values()->all();

    $gridCols = count($menu) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4';
?>

<div class="grid gap-2.5 sm:grid-cols-2 <?php echo e($gridCols); ?>">
    <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route($item['route'])); ?>" class="group flex items-center gap-3 rounded-xl border border-arena-line bg-white px-4 py-3.5 transition-colors hover:border-arena-ink/25">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-arena-cream text-arena-ink/70 transition-colors group-hover:bg-arena-ink group-hover:text-arena-cream">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-[12.5px] font-medium"><?php echo e($item['label']); ?></span>
                <span class="block truncate text-[10.5px] text-arena-mute"><?php echo e($item['note']); ?></span>
            </span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\components\dashboard-nav.blade.php ENDPATH**/ ?>