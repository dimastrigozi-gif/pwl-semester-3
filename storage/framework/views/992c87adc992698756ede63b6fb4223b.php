<?php $__env->startSection('title', 'Pendaftaran - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="min-h-screen bg-[#F7F5F0] py-12">
        <div class="mx-auto max-w-2xl px-4">
            <a href="<?php echo e(route('detail-turnamen', $t['id'])); ?>" class="inline-flex items-center gap-1.5 text-sm text-slate-500 transition-colors hover:text-slate-900">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
                </svg>
                Kembali ke detail
            </a>

            <div class="mt-6">
                <h1 class="text-3xl font-extrabold text-slate-900 mb-2">Pendaftaran Turnamen</h1>
                <p class="text-lg text-slate-600 mb-6"><?php echo e($t['title']); ?></p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-slate-200 p-6 flex flex-wrap gap-6 justify-between items-center">
                <div class="flex items-center gap-2 rounded-lg bg-emerald-50 px-3 py-2 text-xs font-semibold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Online Only
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Jadwal</p>
                    <p class="mt-1 font-semibold text-slate-900"><?php echo e($t['date_label']); ?> &middot; <?php echo e($t['time']); ?> WIB</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Biaya</p>
                    <p class="mt-1 font-mono font-semibold text-slate-900">Rp 150.000</p>
                </div>
                <div>
                    <p class="text-xs text-slate-500 uppercase tracking-wide">Slot</p>
                    <p class="mt-1 font-semibold text-slate-900"><?php echo e($t['participants']); ?>/<?php echo e($t['quota']); ?></p>
                </div>
            </div>

            <?php if(auth()->guard()->guest()): ?>
                <div class="mt-6 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                    Kamu harus <a href="<?php echo e(route('signin')); ?>" class="font-semibold underline">masuk</a> sebelum mendaftar turnamen.
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('pendaftaran.store', $t['id'])); ?>" class="mt-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-8">
                <?php echo csrf_field(); ?>

                <?php if($errors->any()): ?>
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600"><?php echo e($errors->first()); ?></div>
                <?php endif; ?>

                <div class="space-y-5">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Tim</label>
                        <input type="text" name="team_name" value="<?php echo e(old('team_name')); ?>" required placeholder="Isi nama tim..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333] focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nama Captain</label>
                        <input type="text" name="captain_name" value="<?php echo e(old('captain_name')); ?>" required placeholder="Isi nama captain..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333] focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Game ID</label>
                        <input type="text" name="game_id" value="<?php echo e(old('game_id')); ?>" required placeholder="Isi game id..."
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333] focus:border-transparent transition-all">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-2">Nomor WhatsApp</label>
                        <input type="text" name="whatsapp" value="<?php echo e(old('whatsapp')); ?>" required placeholder="08xxxxxxxxxx"
                            class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333] focus:border-transparent transition-all">
                    </div>
                </div>

                <div class="mt-6 flex items-start gap-2 rounded-xl bg-slate-50 px-4 py-3 text-xs leading-relaxed text-slate-600">
                    <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                    Biaya pendaftaran masuk ke wadah escrow dan dikembalikan penuh jika turnamen dibatalkan.
                </div>

                <button type="submit" <?php if(auth()->guard()->guest()): ?> disabled <?php endif; ?>
                    class="w-full mt-8 bg-[#cc3333] text-white font-bold py-3.5 rounded-xl hover:bg-red-700 transition-all shadow-lg shadow-red-500/30 disabled:cursor-not-allowed disabled:opacity-50">
                    Lanjutkan Pendaftaran
                </button>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\pendaftaran.blade.php ENDPATH**/ ?>