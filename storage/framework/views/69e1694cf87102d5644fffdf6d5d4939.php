<?php $__env->startSection('title', 'Pilih Paket Penyelenggara - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <section class="mx-auto max-w-6xl px-4 py-12 md:py-16">
        <div class="text-center">
            <h1 class="font-sora text-3xl font-extrabold text-charcoal md:text-4xl">Pilih Paket Penyelenggara</h1>
            <p class="mt-2 text-sm text-charcoal-500">Pilih paket yang sesuai untuk menggelar turnamenmu.</p>
        </div>

        <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-3">
            
            <div class="rounded-2xl border border-[#E8E0D6] bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-sora text-lg font-bold text-charcoal">Paket Reguler</h2>
                        <p class="mt-1 font-sora text-2xl font-extrabold text-terracotta">Rp50.000 <span class="text-sm font-medium text-charcoal-400">/ turnamen</span></p>
                    </div>
                </div>

                <ul class="mt-5 space-y-3 text-sm text-charcoal-500">
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Turnamen tayang setelah verifikasi admin
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Escrow 100% utuh
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Bracket otomatis 8/16 tim
                    </li>
                </ul>

                <a href="<?php echo e(route('organizer.buat-turnamen', ['paket' => 'reguler'])); ?>"
                    class="mt-6 inline-flex w-full items-center justify-center rounded-lg border-2 border-terracotta px-4 py-2.5 text-sm font-semibold text-terracotta transition hover:bg-terracotta-50">
                    Pilih Reguler
                </a>
            </div>

            
            <div class="rounded-2xl border border-[#E8E0D6] bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-sora text-lg font-bold text-charcoal">Paket Promosi</h2>
                        <p class="mt-1 font-sora text-2xl font-extrabold text-terracotta">Rp500.000 <span class="text-sm font-medium text-charcoal-400">/ turnamen</span></p>
                    </div>
                </div>

                <ul class="mt-5 space-y-3 text-sm text-charcoal-500">
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Akses Custom Banner (Upload Logo Sendiri)
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Promosi di Instagram &amp; TikTok ArenaHub
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Prioritas di Halaman Depan (Spotlight)
                    </li>
                </ul>

                <a href="<?php echo e(route('organizer.buat-turnamen', ['paket' => 'promosi'])); ?>"
                    class="mt-6 inline-flex w-full items-center justify-center rounded-lg border-2 border-terracotta px-4 py-2.5 text-sm font-semibold text-terracotta transition hover:bg-terracotta-50">
                    Pilih Promosi
                </a>
            </div>

            
            <div class="rounded-2xl border border-[#E8E0D6] bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-sora text-lg font-bold text-charcoal">Paket Premium</h2>
                        <p class="mt-1 font-sora text-2xl font-extrabold text-terracotta">Rp2.000.000 <span class="text-sm font-medium text-charcoal-400">/ turnamen</span></p>
                    </div>
                </div>

                <ul class="mt-5 space-y-3 text-sm text-charcoal-500">
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Semua fitur Paket Promosi
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Hak Siar (YouTube &amp; TikTok Live)
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Bantuan Pencarian Sponsor
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="mt-0.5 h-4 w-4 shrink-0 text-sage" fill="none" viewBox="0 0 24 24" stroke-width="2.2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m4.5 12.75 6 6 9-13.5" />
                        </svg>
                        Prioritas Support
                    </li>
                </ul>

                <a href="<?php echo e(route('organizer.buat-turnamen', ['paket' => 'premium'])); ?>"
                    class="mt-6 inline-flex w-full items-center justify-center rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                    Pilih Premium
                </a>
            </div>
        </div>
    </section>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/paket-penyelenggara.blade.php ENDPATH**/ ?>