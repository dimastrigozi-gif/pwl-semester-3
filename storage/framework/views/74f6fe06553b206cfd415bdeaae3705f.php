<?php $__env->startSection('title', 'Dashboard — ArenaHub'); ?>
<?php $__env->startSection('description', 'Pusat navigasi dashboard ArenaHub: peserta, penyelenggara, daftar turnamen, dan gelar turnamen dalam satu tempat.'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
        <header>
            <p class="eyebrow">Dashboard</p>
            <h1 class="mt-2 font-heading text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.3rem]">Pilih Dashboard Anda</h1>
            <p class="mt-2 max-w-xl text-[13.5px] leading-relaxed text-arena-mute">Anda memiliki akses sebagai Peserta dan Penyelenggara.</p>
        </header>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
            
            <a href="<?php echo e(route('peserta.dashboard')); ?>"
                class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group">
                <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-2xl">👤</div>
                <h2 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-[#cc3333] transition-colors">Dashboard Peserta</h2>
                <p class="text-sm text-slate-500 leading-relaxed">Pantau turnamen yang kamu ikuti dan cek jadwal pertandinganmu.</p>
            </a>

            
            <a href="<?php echo e(route('penyelenggara.dashboard')); ?>"
                class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group">
                <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-2xl">💼</div>
                <h2 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-[#cc3333] transition-colors">Dashboard Penyelenggara</h2>
                <p class="text-sm text-slate-500 leading-relaxed">Kelola turnamen, lihat pendapatan komisi, dan atur bracket.</p>
            </a>

            
            <a href="<?php echo e(route('turnamen')); ?>"
                class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group">
                <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-2xl">🔍</div>
                <h2 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-[#cc3333] transition-colors">Daftar Turnamen</h2>
                <p class="text-sm text-slate-500 leading-relaxed">Temukan turnamen terbuka dan daftarkan tim kamu di sini.</p>
            </a>

            
            <a href="<?php echo e(route('paket-penyelenggara')); ?>"
                class="bg-white p-6 rounded-2xl border border-slate-200 shadow-sm hover:shadow-md hover:-translate-y-1 transition-all duration-300 cursor-pointer group">
                <div class="w-12 h-12 bg-slate-100 rounded-xl flex items-center justify-center mb-4 text-2xl">🏆</div>
                <h2 class="text-lg font-bold text-slate-900 mb-2 group-hover:text-[#cc3333] transition-colors">Gelar Turnamen</h2>
                <p class="text-sm text-slate-500 leading-relaxed">Buat turnamen baru, pilih paket, dan mulai cari peserta.</p>
            </a>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\dashboard-user.blade.php ENDPATH**/ ?>