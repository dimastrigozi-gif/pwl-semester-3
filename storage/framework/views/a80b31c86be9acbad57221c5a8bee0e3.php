<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['status' => 'upcoming', 'label' => null]));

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

foreach (array_filter((['status' => 'upcoming', 'label' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $meta = [
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'chip' => 'bg-arena-amber/10 text-[#8A6614] border-arena-amber/30', 'dot' => 'bg-arena-amber'],
        'mencari_peserta' => ['label' => 'Buka Pendaftaran', 'chip' => 'bg-arena-sage/10 text-[#42664A] border-arena-sage/30', 'dot' => 'bg-arena-sage'],
        'upcoming' => ['label' => 'Buka Pendaftaran', 'chip' => 'bg-arena-sage/10 text-[#42664A] border-arena-sage/30', 'dot' => 'bg-arena-sage'],
        'berjalan' => ['label' => 'Live Now', 'chip' => 'bg-arena-amber/10 text-[#8A6614] border-arena-amber/30', 'dot' => 'bg-arena-amber'],
        'selesai' => ['label' => 'Selesai', 'chip' => 'bg-arena-ink/5 text-arena-ink/70 border-arena-ink/15', 'dot' => 'bg-arena-ink/50'],
    ][$status] ?? ['label' => 'Buka Pendaftaran', 'chip' => 'bg-arena-sage/10 text-[#42664A] border-arena-sage/30', 'dot' => 'bg-arena-sage'];
?>

<span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.12em] <?php echo e($meta['chip']); ?>">
    <span class="h-1.5 w-1.5 rounded-full <?php echo e($meta['dot']); ?>"></span>
    <?php echo e($label ?? $meta['label']); ?>

</span>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/components/ui/status-badge.blade.php ENDPATH**/ ?>