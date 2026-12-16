<?php $__env->startSection('title', 'Pengaturan - ArenaHub'); ?>
<?php $__env->startSection('description', 'Pengaturan panel admin ArenaHub.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="max-w-3xl">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-[#DC2626]">Pengaturan</p>
        <h1 class="mt-2 text-3xl font-bold tracking-tight text-stone-900">Pengaturan Admin</h1>
        <p class="mt-2 text-sm text-slate-500">Halaman pengaturan panel sedang disiapkan. Navigasi ini dibuat aktif agar alur admin tetap konsisten.</p>

        <div class="mt-6 rounded-2xl border border-stone-200/70 bg-white p-6 shadow-sm">
            <div class="flex items-start gap-4">
                <div class="grid h-11 w-11 flex-shrink-0 place-items-center rounded-2xl bg-amber-50 text-amber-600">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/></svg>
                </div>
                <div>
                    <p class="text-sm font-semibold text-stone-900">Modul pengaturan belum diaktifkan</p>
                    <p class="mt-1 text-sm leading-relaxed text-slate-500">Gunakan menu lain untuk mengelola turnamen, user, aktivitas, dan laporan. Rute ini sengaja disediakan agar sidebar tidak mengarah ke tautan kosong.</p>
                    <a href="<?php echo e(route('admin.laporan')); ?>" class="mt-4 inline-flex items-center gap-2 rounded-xl bg-[#DC2626] px-4 py-2.5 text-xs font-semibold text-white transition-colors hover:bg-red-700">
                        Buka Laporan
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                </div>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-panel', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\admin\pengaturan.blade.php ENDPATH**/ ?>