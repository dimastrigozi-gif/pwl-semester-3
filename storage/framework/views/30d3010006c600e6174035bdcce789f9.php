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

            <form method="POST" action="<?php echo e(route('pendaftaran.store', $t['id'])); ?>" class="mt-6 bg-white rounded-2xl shadow-sm border border-slate-200 p-8"
                x-data="{ step: 1, paymentMethod: '', accountDetail: '' }">
                <?php echo csrf_field(); ?>

                <?php if($errors->any()): ?>
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600"><?php echo e($errors->first()); ?></div>
                <?php endif; ?>

<!-- STEP 1: Biodata -->
<div x-show="step === 1" class="space-y-4">
    <h3 class="text-lg font-semibold">Informasi Tim</h3>
    <div>
        <label class="block text-sm font-semibold mb-1">Nama Tim</label>
        <input type="text" name="team_name" class="w-full border rounded p-2" placeholder="Masukkan Nama Tim" :required="step === 1">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Nama Kapten</label>
        <input type="text" name="captain_name" class="w-full border rounded p-2" placeholder="Masukkan Nama Kapten" :required="step === 1">
    </div>
    <div>
        <label class="block text-sm font-semibold mb-1">Game ID</label>
        <input type="text" name="game_id" class="w-full border rounded p-2" placeholder="Masukkan Game ID" :required="step === 1">
    </div>
    <button type="button" @click="step = 2" class="w-full bg-red-600 text-white py-2 rounded mt-4">Lanjutkan ke Pembayaran</button>
</div>

<!-- STEP 2: Metode & Detail -->
<div x-show="step === 2" class="space-y-4" style="display: none;">
    <h3 class="text-lg font-semibold">Proses Pembayaran</h3>
    <div class="bg-blue-50 p-3 rounded text-sm text-blue-800">
        Dana pendaftaran akan disimpan dengan aman oleh Super Admin.
    </div>
    
    <div>
        <label class="block text-sm font-semibold mb-2">Pilih Metode Pembayaran</label>
        <div class="space-y-2">
            <label class="flex items-center space-x-3">
                <input type="radio" name="payment_type" value="qris" x-model="paymentMethod" class="form-radio" :required="step >= 2">
                <span>QRIS</span>
            </label>
            <label class="flex items-center space-x-3">
                <input type="radio" name="payment_type" value="bank" x-model="paymentMethod" class="form-radio">
                <span>Transfer Bank</span>
            </label>
        </div>
    </div>

    <!-- Input for DANA / Bank Account -->
    <div x-show="paymentMethod !== ''" class="mt-4" style="display: none;">
        <label class="block text-sm font-semibold mb-1">Masukkan Nomor DANA / Rekening Anda</label>
        <input type="text" name="account_detail" x-model="accountDetail" class="w-full border rounded p-2" placeholder="Contoh: 08123456789 atau 1234567890" :required="step >= 2">
    </div>

    <!-- Info Rekening Super Admin (Only shows if Bank is selected) -->
    <div x-show="paymentMethod === 'bank'" class="bg-gray-100 p-3 rounded text-sm mt-2" style="display: none;">
        Silakan transfer ke rekening Super Admin: <strong>Bank BCA - 1234567890 (ArenaHub)</strong>
    </div>

    <div class="flex gap-2 mt-6">
        <button type="button" @click="step = 1" class="w-1/3 bg-gray-300 text-gray-800 py-2 rounded">Kembali</button>
        <button type="button" @click="step = 3" class="w-2/3 bg-red-600 text-white py-2 rounded">Lanjut ke QR / Selesai</button>
    </div>
</div>

<!-- STEP 3: QR Code View -->
<div x-show="step === 3" class="space-y-4 text-center" style="display: none;">
    <h3 class="text-lg font-semibold">Scan QRIS</h3>
    <p class="text-sm text-gray-500">Silakan scan kode QR di bawah ini untuk menyelesaikan pembayaran.</p>
    
    <div class="flex justify-center my-4">
        <!-- Placeholder Image for QR -->
        <img src="https://via.placeholder.com/250x250?text=QRIS+CODE" alt="QRIS" class="rounded-lg shadow-md border">
    </div>

    <button type="button" @click="step = 4" class="w-full bg-red-600 text-white py-2 rounded mt-4">Selesai Pembayaran</button>
</div>

<!-- STEP 4: Success View -->
<div x-show="step === 4" class="space-y-4 text-center" style="display: none;">
    <div class="flex justify-center mb-4">
        <svg class="w-20 h-20 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
    </div>
    <h3 class="text-2xl font-bold text-gray-800">Pembayaran Berhasil!</h3>
    <p class="text-sm text-gray-600">Dana Anda telah disimpan dengan aman. Silakan tunggu ID Room dibagikan dan pantau terus musuh serta ronde pertandingan di halaman Detail Turnamen.</p>
    <button type="submit" class="w-full bg-green-600 text-white py-2 rounded mt-6">Selesai & Kembali ke Beranda</button>
</div>
            </form>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/participant/registrations/create.blade.php ENDPATH**/ ?>