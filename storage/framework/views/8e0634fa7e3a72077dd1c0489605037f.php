<?php $__env->startSection('title', 'Dashboard User — ArenaHub'); ?>
<?php $__env->startSection('description', 'Pusat kendali ArenaHub: cari turnamen, gelar turnamen, dan pantau status kamu di satu tempat.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
        
        <header class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Dashboard User</p>
                <h1 class="mt-2 font-heading text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.3rem]">Halo, <?php echo e($user->name); ?>!</h1>
                <p class="mt-2 max-w-xl text-[13.5px] leading-relaxed text-arena-mute">Kelola turnamen, cari lawan, dan pantau status kamu di sini.</p>
            </div>
        </header>

        
        <section class="mt-9">
            <h2 class="font-heading text-[15px] font-semibold tracking-[-0.01em]">Navigasi Cepat</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                
                <a href="<?php echo e(route('daftar-turnamen')); ?>" class="group flex flex-col gap-6 rounded-2xl border border-arena-line bg-white p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-arena-cream text-arena-ink transition-colors duration-300 group-hover:bg-arena-ink group-hover:text-arena-cream">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <span class="flex items-end justify-between gap-3">
                        <span class="min-w-0">
                            <span class="block text-[15px] font-medium text-arena-ink">Cari Turnamen</span>
                            <span class="mt-1 block text-[12px] leading-relaxed text-arena-mute">Temukan turnamen terbuka dan daftarkan timmu.</span>
                        </span>
                        <svg class="h-4 w-4 shrink-0 text-arena-mute transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </span>
                </a>

                
                <?php if($canOrganize): ?>
                    <a href="<?php echo e(route('organizer.buat-turnamen')); ?>" class="group flex flex-col gap-6 rounded-2xl border border-arena-line bg-white p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <span class="grid h-12 w-12 place-items-center rounded-xl bg-arena-cream text-arena-ink transition-colors duration-300 group-hover:bg-arena-ink group-hover:text-arena-cream">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                            </svg>
                        </span>
                        <span class="flex items-end justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block text-[15px] font-medium text-arena-ink">Gelar Turnamen</span>
                                <span class="mt-1 block text-[12px] leading-relaxed text-arena-mute">Buat dan atur turnamen barumu sendiri.</span>
                            </span>
                            <svg class="h-4 w-4 shrink-0 text-arena-mute transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </span>
                    </a>
                <?php endif; ?>

                
                <a href="<?php echo e(route('peserta.dashboard')); ?>" class="group flex flex-col gap-6 rounded-2xl border border-arena-line bg-white p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                    <span class="grid h-12 w-12 place-items-center rounded-xl bg-arena-cream text-arena-ink transition-colors duration-300 group-hover:bg-arena-ink group-hover:text-arena-cream">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                        </svg>
                    </span>
                    <span class="flex items-end justify-between gap-3">
                        <span class="min-w-0">
                            <span class="block text-[15px] font-medium text-arena-ink">Dashboard Peserta</span>
                            <span class="mt-1 block text-[12px] leading-relaxed text-arena-mute">Pantau pendaftaran, pembayaran, dan bracket.</span>
                        </span>
                        <svg class="h-4 w-4 shrink-0 text-arena-mute transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
                        </svg>
                    </span>
                </a>

                
                <?php if($canOrganize): ?>
                    <a href="<?php echo e(route('organizer.dashboard')); ?>" class="group flex flex-col gap-6 rounded-2xl border border-arena-line bg-white p-6 transition-all duration-300 hover:-translate-y-1 hover:shadow-lg">
                        <span class="grid h-12 w-12 place-items-center rounded-xl bg-arena-cream text-arena-ink transition-colors duration-300 group-hover:bg-arena-ink group-hover:text-arena-cream">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </span>
                        <span class="flex items-end justify-between gap-3">
                            <span class="min-w-0">
                                <span class="block text-[15px] font-medium text-arena-ink">Dashboard Penyelenggara</span>
                                <span class="mt-1 block text-[12px] leading-relaxed text-arena-mute">Kelola turnamen, peserta, dan hasil pertandingan.</span>
                            </span>
                            <svg class="h-4 w-4 shrink-0 text-arena-mute transition-transform duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M7 17 17 7M7 7h10v10" />
                            </svg>
                        </span>
                    </a>
                <?php endif; ?>
            </div>
        </section>

        
        <section class="mt-10">
            <h2 class="font-heading text-[15px] font-semibold tracking-[-0.01em]">Ringkasan</h2>
            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-arena-line bg-white p-6">
                    <div class="flex items-center gap-2 text-arena-mute">
                        <span class="grid h-7 w-7 place-items-center rounded-lg bg-arena-terra/10 text-arena-terra">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                            </svg>
                        </span>
                        <p class="font-mono text-[9.5px] uppercase tracking-[0.16em]">Turnamen Diikuti (Peserta)</p>
                    </div>
                    <p class="money mt-3 text-[2rem] font-semibold leading-none text-arena-ink"><?php echo e($joinedCount); ?></p>
                    <p class="mt-2 text-[12px] text-arena-mute">Turnamen yang kamu ikuti sebagai peserta.</p>
                </div>

                <div class="rounded-2xl border border-arena-line bg-white p-6">
                    <div class="flex items-center gap-2 text-arena-mute">
                        <span class="grid h-7 w-7 place-items-center rounded-lg bg-arena-sage/15 text-arena-sage">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z" />
                            </svg>
                        </span>
                        <p class="font-mono text-[9.5px] uppercase tracking-[0.16em]">Turnamen Digelar (Penyelenggara)</p>
                    </div>
                    <p class="money mt-3 text-[2rem] font-semibold leading-none text-arena-ink"><?php echo e($organizedCount); ?></p>
                    <p class="mt-2 text-[12px] text-arena-mute">Turnamen yang kamu gelar sebagai penyelenggara.</p>
                </div>
            </div>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/dashboard-user.blade.php ENDPATH**/ ?>