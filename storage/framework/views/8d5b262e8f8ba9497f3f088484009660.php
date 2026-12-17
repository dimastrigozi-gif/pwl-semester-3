<?php $__env->startSection('title', 'Pengaturan & Bantuan - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
<div class="min-h-screen bg-[#F7F5F0]">
    <div class="mx-auto max-w-6xl px-4 py-8 sm:px-6 lg:px-8">

        <a href="<?php echo e(route('profil')); ?>" class="inline-flex items-center text-xs font-semibold text-[#DC2626] transition-colors hover:underline">
            ← Kembali ke Profil
        </a>
        <h1 class="text-3xl font-extrabold text-[#18181B] mt-2 mb-6">Pengaturan &amp; Bantuan</h1>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

            <!-- A. Pengaturan Privasi -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#18181B] mb-4">Pengaturan Privasi</h2>
                <div class="space-y-3">
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="profil_publik" class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#DC2626]" checked>
                        <span>Profil terlihat oleh publik</span>
                    </label>
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="tampilkan_whatsapp" class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#DC2626]">
                        <span>Tampilkan nomor WhatsApp ke tim</span>
                    </label>
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="sembunyikan_ewallet" class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#DC2626]" checked>
                        <span>Sembunyikan nomor e-wallet</span>
                    </label>
                </div>
            </div>

            <!-- B. Bahasa -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#18181B] mb-4">Bahasa</h2>
                <div class="space-y-3">
                    <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="radio" name="bahasa" value="id" class="h-4 w-4 border-slate-300 accent-[#DC2626]" checked>
                        <span>Bahasa Indonesia</span>
                    </label>
                    <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="radio" name="bahasa" value="en" class="h-4 w-4 border-slate-300 accent-[#DC2626]">
                        <span>English</span>
                    </label>
                </div>
            </div>

            <!-- C. Notifikasi -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#18181B] mb-4">Notifikasi</h2>
                <div class="space-y-3">
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="notif_jadwal" class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#DC2626]" checked>
                        <span>Jadwal dan Room ID</span>
                    </label>
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="notif_hasil" class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#DC2626]" checked>
                        <span>Hasil pertandingan</span>
                    </label>
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="notif_pencairan" class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#DC2626]" checked>
                        <span>Status pencairan dana</span>
                    </label>
                    <label class="flex items-start gap-2.5 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="notif_promo" class="mt-0.5 h-4 w-4 rounded border-slate-300 accent-[#DC2626]">
                        <span>Promo turnamen baru</span>
                    </label>
                </div>
            </div>

            <!-- D. Pusat Bantuan -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#18181B] mb-4">Pusat Bantuan</h2>
                <div class="space-y-2.5">
                    <details class="group rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                        <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-medium text-slate-700" style="list-style:none;">
                            <span class="text-[#DC2626] transition-transform group-open:rotate-90">▸</span>
                            <span>Kapan hadiah dicairkan?</span>
                        </summary>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">Hadiah dicairkan setelah turnamen selesai, pemenang diverifikasi, dan persetujuan admin diterima dalam 1–3 hari kerja.</p>
                    </details>
                    <details class="group rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                        <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-medium text-slate-700" style="list-style:none;">
                            <span class="text-[#DC2626] transition-transform group-open:rotate-90">▸</span>
                            <span>Bagaimana cara masuk room?</span>
                        </summary>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">Buka jadwal pertandingan di dashboard, lalu gunakan Room ID dan password yang tampil sebelum pertandingan dimulai.</p>
                    </details>
                    <details class="group rounded-xl border border-slate-200 bg-slate-50/70 px-4 py-3">
                        <summary class="flex cursor-pointer list-none items-center gap-2 text-sm font-medium text-slate-700" style="list-style:none;">
                            <span class="text-[#DC2626] transition-transform group-open:rotate-90">▸</span>
                            <span>Bagaimana mengganti e-wallet?</span>
                        </summary>
                        <p class="mt-2 text-xs leading-relaxed text-slate-500">Hubungi Dukungan melalui halaman ini atau email halo@arenahub.id untuk memperbarui nomor e-wallet terverifikasi.</p>
                    </details>
                </div>
            </div>

            <!-- E. Dukungan -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#18181B] mb-4">Dukungan</h2>
                <p class="text-sm leading-relaxed text-slate-600">Ada kendala pertandingan atau pembayaran? Hubungi tim ArenaHub.</p>
                <div class="mt-3 space-y-1 text-sm text-slate-700">
                    <p>Email: <a href="mailto:halo@arenahub.id" class="font-medium text-[#DC2626] hover:underline">halo@arenahub.id</a></p>
                    <p>WhatsApp: <a href="https://wa.me/6281234567890" target="_blank" rel="noopener" class="font-medium text-[#DC2626] hover:underline">0812-3456-7890</a></p>
                </div>
                <button type="button" id="btn-tiket" class="bg-[#18181B] text-white rounded-xl py-2.5 text-xs font-bold w-full mt-3 transition-colors hover:bg-black">
                    Buat Tiket Bantuan
                </button>
            </div>

            <!-- F. Kirim Saran -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-[#18181B] mb-4">Kirim Saran</h2>
                <textarea id="saran-input" placeholder="Tulis saran untuk ArenaHub" class="w-full rounded-xl border border-slate-200 p-3 text-sm min-h-[110px] focus:border-[#DC2626] focus:outline-none"></textarea>
                <button type="button" id="btn-kirim-saran" class="bg-[#DC2626] hover:bg-red-700 text-white rounded-xl py-2.5 text-xs font-bold w-full mt-3 transition-colors">
                    Kirim
                </button>
            </div>

        </div>

    </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var btnTiket = document.getElementById('btn-tiket');
        var btnKirim = document.getElementById('btn-kirim-saran');
        var saranInput = document.getElementById('saran-input');

        if (btnTiket) {
            btnTiket.addEventListener('click', function () {
                alert('Permintaan tiket bantuan dicatat. Tim ArenaHub akan menghubungi kamu melalui WhatsApp atau email.');
            });
        }

        if (btnKirim) {
            btnKirim.addEventListener('click', function () {
                alert('Saran berhasil dikirim.');
                if (saranInput) saranInput.value = '';
            });
        }
    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/participant/settings/index.blade.php ENDPATH**/ ?>