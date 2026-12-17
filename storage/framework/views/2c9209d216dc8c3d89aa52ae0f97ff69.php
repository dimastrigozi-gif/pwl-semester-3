<?php $__env->startSection('title', 'Dashboard — ArenaHub'); ?>
<?php $__env->startSection('description', 'Dashboard pusat untuk pengguna multi-role'); ?>

<?php $__env->startSection('content'); ?>
    <div class="min-h-screen bg-[#F7F5F0]">
        <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8 lg:py-10">

            <div class="flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">

                <div>
                    <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-slate-500">Dashboard</p>
                    <h1 class="mt-2 text-3xl font-extrabold tracking-tight text-slate-900 sm:text-4xl">Halo, Budi Santoso!</h1>
                    <p class="mt-2 text-sm text-slate-500">Kelola turnamen, cari lawan, dan pantau status kamu di sini.</p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="<?php echo e(route('profil')); ?>" class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-50">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.5 20.1a7.5 7.5 0 0 1 15 0"/></svg>
                        Edit Profil
                    </a>
                    <a href="<?php echo e(route('daftar-turnamen')); ?>" class="inline-flex items-center gap-2 rounded-full bg-arena-ink px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition-all duration-200 hover:-translate-y-0.5 hover:bg-arena-cream">
                        <svg class="h-4 w-4 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-8h10l1.2-7.2a.6.6 0 0 0-.9-.6L14 8l-1.6-4.3a.45.45 0 0 0-.8 0L10 8 5.7 5.2a.6.6 0 0 0-.9.6L6 13Z"/></svg>
                        Cari Turnamen
                    </a>
                </div>
            </div>

            <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Card Cari Turnamen -->
                <a href="<?php echo e(route('turnamen')); ?>" class="group rounded-2xl border border-slate-200/80 bg-slate-100 p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-pointer flex flex-col justify-between min-h-[160px]">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Cari Turnamen</p>
                        <p class="mt-2 text-xl font-bold text-slate-900">Temukan turnamen terbuka dan daftarkan timmu.</p>
                        <p class="mt-1 text-[11px] text-slate-500">Cari turnamen yang sesuai dengan interesimu.</p>
                    </div>
                    <div class="absolute right-2 top-2 grid h-4 w-4 place-items-center rounded-full bg-white px-1 text-[10px] font-bold text-slate-600">↗</div>
                </a>

                <!-- Card Gelar Turnamen -->
                <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="group rounded-2xl border border-slate-200/80 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-pointer flex flex-col justify-between min-h-[160px]">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Gelar Turnamen</p>
                        <p class="mt-2 text-xl font-bold text-slate-900">Buat dan atur turnamen barumu sendiri.</p>
                        <p class="mt-1 text-[11px] text-slate-500">Buat turnamen baru dari paket reguler atau promosi.</p>
                    </div>
                    <div class="absolute right-2 top-2 grid h-4 w-4 place-items-center rounded-full bg-white px-1 text-[10px] font-bold text-slate-600">+</div>
                </a>

                <!-- Card Dashboard Peserta -->
                <a href="<?php echo e(route('profil')); ?>" class="group rounded-2xl border border-slate-200/80 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-pointer flex flex-col justify-between min-h-[160px]">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Dashboard Peserta</p>
                        <p class="mt-2 text-xl font-bold text-slate-900">Pantau pendaftaran, pembayaran, dan bracket.</p>
                        <p class="mt-1 text-[11px] text-slate-500">Lihat status pendaftaran dan pertandinganmu.</p>
                    </div>
                    <div class="absolute right-2 top-2 grid h-4 w-4 place-items-center rounded-full bg-white px-1 text-[10px] font-bold text-slate-600">👤</div>
                </a>

                <!-- Card Dashboard Penyelenggara -->
                <a href="<?php echo e(route('penyelenggara.dashboard')); ?>" class="group rounded-2xl border border-slate-200/80 bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-0.5 transition-all cursor-pointer flex flex-col justify-between min-h-[160px]">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-500">Dashboard Penyelenggara</p>
                        <p class="mt-2 text-xl font-bold text-slate-900">Kelola turnamen, peserta, dan hasil pertandingan.</p>
                        <p class="mt-1 text-[11px] text-slate-500">Kelola turnamen dan lihat hasil pertandingan.</p>
                    </div>
                    <div class="absolute right-2 top-2 grid h-4 w-4 place-items-center rounded-full bg-white px-1 text-[10px] font-bold text-slate-600">📊</div>
                </a>
            </div>

            <!-- Ringkasan Section -->
            <div class="mt-8 mb-6">
                <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-slate-900 mb-4">Ringkasan</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Card Turnamen Diikuti -->
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="grid h-6 w-6 flex-shrink-0 place-items-center rounded-xl bg-red-50 text-red-600">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-8h10l1.2-7.2a.6.6 0 0 0-.9-.6L14 8l-1.6-4.3a.45.45 0 0 0-.8 0L10 8 5.7 5.2a.6.6 0 0 0-.9.6L6 13Z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-900">1</p>
                                <p class="mt-0.5 text-xs text-slate-500">Turnamen yang kamu ikuti sebagai peserta.</p>
                            </div>
                        </div>
                    </div>

                    <!-- Card Turnamen Digelar -->
                    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                        <div class="flex items-start gap-3">
                            <div class="grid h-6 w-6 flex-shrink-0 place-items-center rounded-xl bg-emerald-50 text-emerald-600">
                                <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12V7.5a.75.75 0 0 0-.75-.75H5.25A2.25 2.25 0 0 1 3 4.5m18 7.5v4.5a.75.75 0 0 1-.75.75H5.25A2.25 2.25 0 0 1 3 15V4.5m0 0A2.25 2.25 0 0 1 5.25 2.25h13.5M17.25 13.5h.008v.008h-.008V13.5Z"/></svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-slate-900">2</p>
                                <p class="mt-0.5 text-xs text-slate-500">Turnamen yang kamu gelar sebagai penyelenggara.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/peserta/dashboard-hub.blade.php ENDPATH**/ ?>