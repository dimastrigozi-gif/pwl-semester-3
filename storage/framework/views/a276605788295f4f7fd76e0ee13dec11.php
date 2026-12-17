<?php $__env->startSection('title', 'Profil Saya - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
<?php
    if (! isset($joinedTournaments)) {
        $joinedTournaments = collect();
        $profileUser = auth()->user();
        if ($profileUser && method_exists($profileUser, 'registrations')) {
            try {
                $joinedTournaments = $profileUser->registrations()
                    ->with('tournament')
                    ->get()
                    ->pluck('tournament')
                    ->filter()
                    ->unique('id')
                    ->values();
            } catch (\Throwable $e) {
                $joinedTournaments = collect();
            }
        }
    }

    $joinedCount = is_countable($joinedTournaments) ? count($joinedTournaments) : 0;

    if ($joinedCount > 0) {
        $firstJoined = is_object($joinedTournaments) && method_exists($joinedTournaments, 'first')
            ? $joinedTournaments->first()
            : (is_array($joinedTournaments) ? reset($joinedTournaments) : null);
        $activeTournamentTitle = is_object($firstJoined)
            ? ($firstJoined->title ?? 'Turnamen Berjalan')
            : (is_array($firstJoined) ? ($firstJoined['title'] ?? 'Turnamen Berjalan') : 'Turnamen Berjalan');
    } else {
        $activeTournamentTitle = null;
    }
?>
<div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">

    <!-- Header -->
    <div class="mb-8 text-left">
        <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-slate-500">PROFIL PESERTA</p>
        <h1 class="mt-1 text-3xl font-extrabold tracking-tight text-slate-900">Profil Saya</h1>
    </div>

    <!-- Grid Utama -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

        <!-- Kolom Kiri -->
        <div class="lg:col-span-4">
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 flex flex-col items-center">
                <div class="h-24 w-24 rounded-2xl bg-[#18181B] text-white flex items-center justify-center">
                    <span class="text-xl font-extrabold">BS</span>
                </div>
                <h2 class="mt-4 text-lg font-bold text-slate-900">Budi Santoso</h2>
                <p class="mt-0.5 text-sm text-slate-500">Kapten · Nusantara Wolves</p>
                <span class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-700">
                    ✓ Akun terverifikasi
                </span>

                <button type="button" class="mt-4 w-full rounded-full border border-slate-200 bg-white px-4 py-2.5 text-xs font-semibold text-slate-700 transition-all duration-200 hover:-translate-y-0.5 hover:bg-slate-50">
                    Ganti Foto
                </button>

                <!-- Total Pendapatan Hadiah -->
                <div class="mt-4 w-full rounded-2xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-amber-600">TOTAL PENDAPATAN HADIAH</p>
                    <p class="mt-1.5 text-2xl font-bold tabular-nums text-slate-900">Rp 1.800.000</p>
                    <p class="mt-1 text-[11px] leading-relaxed text-slate-600">Cuan nyata dari turnamen yang berhasil kamu menangkan. Terus bertanding dan raih hadiah lebih besar!</p>
                </div>

                <a href="<?php echo e(route('peserta.pengaturan')); ?>" class="mt-5 w-full text-left text-xs font-semibold uppercase tracking-wider text-slate-500 transition-colors hover:text-[#DC2626]">
                    PENGATURAN LAINNYA &gt;
                </a>
            </div>
        </div>

        <!-- Kolom Kanan -->
        <div class="lg:col-span-8 flex flex-col gap-5">

            <!-- Card Biodata -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-2.5">
                        <span class="h-5 w-1 rounded-full bg-[#DC2626]"></span>
                        <h2 class="text-sm font-bold tracking-wider text-slate-700 uppercase">BIODATA</h2>
                    </div>
                    <div class="flex items-center gap-2">
                        <button type="button" id="btn-ubah-biodata" class="inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-700 hover:border-slate-300 hover:bg-slate-50 transition-colors">
                            Ubah Biodata
                        </button>
                        <button type="button" id="btn-simpan-biodata" class="hidden inline-flex items-center gap-1.5 rounded-full bg-[#DC2626] px-4 py-1.5 text-xs font-semibold text-white transition-colors hover:bg-red-700">
                            Simpan
                        </button>
                        <button type="button" id="btn-batal-biodata" class="hidden inline-flex items-center gap-1.5 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs font-semibold text-slate-700 transition-colors hover:bg-slate-100">
                            Batal
                        </button>
                    </div>
                </div>

                <div id="biodata-alert" class="mt-3 hidden rounded-lg border border-emerald-200 bg-emerald-50 px-3 py-2 text-[11.5px] font-medium text-emerald-700">
                    Biodata berhasil diperbarui.
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-5">
                    <label class="block">
                        <span class="text-[10px] font-bold tracking-widest text-slate-400 uppercase mb-1.5 block">Nama Lengkap</span>
                        <input type="text" id="bio-nama" class="bio-input w-full bg-gradient-to-br from-slate-50 to-white border border-slate-200/80 rounded-xl px-4 py-3 text-sm font-semibold text-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition-all focus:outline-none" value="Budi Santoso" readonly>
                    </label>
                    <label class="block">
                        <span class="text-[10px] font-bold tracking-widest text-slate-400 uppercase mb-1.5 block">Username / Nickname Game</span>
                        <input type="text" id="bio-nickname" class="bio-input w-full bg-gradient-to-br from-slate-50 to-white border border-slate-200/80 rounded-xl px-4 py-3 text-sm font-semibold text-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition-all focus:outline-none" value="WolfBud" readonly>
                    </label>
                    <label class="block">
                        <span class="text-[10px] font-bold tracking-widest text-slate-400 uppercase mb-1.5 block">Email</span>
                        <input type="email" id="bio-email" class="bio-input w-full bg-gradient-to-br from-slate-50 to-white border border-slate-200/80 rounded-xl px-4 py-3 text-sm font-semibold text-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition-all focus:outline-none" value="budi.santoso@email.com" readonly>
                    </label>
                    <label class="block">
                        <span class="text-[10px] font-bold tracking-widest text-slate-400 uppercase mb-1.5 block">No. WhatsApp</span>
                        <input type="text" id="bio-phone" class="bio-input w-full bg-gradient-to-br from-slate-50 to-white border border-slate-200/80 rounded-xl px-4 py-3 text-sm font-semibold text-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition-all focus:outline-none" value="0812-8899-7788" readonly>
                    </label>
                    <label class="block md:col-span-2">
                        <span class="text-[10px] font-bold tracking-widest text-slate-400 uppercase mb-1.5 block">Kota Domisili</span>
                        <input type="text" id="bio-kota" class="bio-input w-full bg-gradient-to-br from-slate-50 to-white border border-slate-200/80 rounded-xl px-4 py-3 text-sm font-semibold text-slate-800 shadow-[0_1px_2px_rgba(0,0,0,0.02)] transition-all focus:outline-none" value="Banyuwangi" readonly>
                    </label>
                </div>
            </div>

            <!-- Card E-Wallet Pembayaran -->
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center justify-between gap-4">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">E-WALLET PEMBAYARAN</p>
                    <p class="text-xl font-extrabold text-[#18181B] tracking-wide mt-1">0812 **** 8899</p>
                    <p class="text-xs text-slate-500 mt-1">Nama akun: Budi Santoso</p>
                </div>
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full bg-emerald-50 px-3 py-1.5 text-[11px] font-semibold text-emerald-700">
                    ✓ Terverifikasi
                </span>
            </div>

            <!-- Tab Navigasi -->
            <div class="flex gap-2 bg-slate-100 p-1.5 rounded-full w-max">
                <button type="button" class="bg-[#18181B] text-white rounded-full px-5 py-2 text-xs font-bold">
                    Turnamen Diikuti (<?php echo e($joinedCount ?? 0); ?>)
                </button>
                <button type="button" class="text-slate-600 rounded-full px-5 py-2 text-xs font-semibold transition-colors hover:bg-white">
                    Riwayat Turnamen
                </button>
            </div>

            <?php if(($joinedCount ?? 0) == 0): ?>
                <!-- Empty State Turnamen -->
                <div class="bg-slate-50/90 border border-dashed border-slate-300/80 rounded-2xl p-8 text-center flex flex-col items-center justify-center gap-2">
                    <div class="w-12 h-12 rounded-2xl bg-slate-200/70 text-slate-500 flex items-center justify-center mb-1">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 21h8m-4-4v4m-5-11h10V6a2 2 0 0 0-2-2H9a2 2 0 0 0-2 2v4Zm0 0H5.5A1.5 1.5 0 0 1 4 8.5v-.6A2.4 2.4 0 0 1 6.4 5.5H7m10 0h.6A2.4 2.4 0 0 1 20 7.9v.6a1.5 1.5 0 0 1-1.5 1.5H17" />
                        </svg>
                    </div>
                    <h3 class="text-sm font-bold text-slate-700">Anda belum mengikuti turnamen</h3>
                    <p class="text-xs text-slate-500 max-w-sm leading-relaxed">Turnamen yang Anda ikuti akan muncul di sini beserta jadwal dan bracket pertandingan.</p>
                    <a href="<?php echo e(route('daftar-turnamen')); ?>" class="mt-3 inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                        Cari Turnamen
                    </a>
                </div>
            <?php else: ?>
                <!-- Card Turnamen Aktif (non-gelap) -->
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center justify-between gap-4">
                    <div>
                        <p class="text-[10px] font-bold uppercase tracking-wider text-[#DC2626]">TURNAMEN AKTIF</p>
                        <h3 class="mt-1 text-base font-bold text-slate-900"><?php echo e($activeTournamentTitle ?? 'Turnamen Aktif'); ?></h3>
                        <p class="mt-1 text-xs text-slate-500">Lihat jadwal dan bracket pertandinganmu.</p>
                    </div>
                    <a href="<?php echo e(route('daftar-turnamen')); ?>" class="shrink-0 inline-flex items-center gap-1.5 rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100 transition-colors">
                        Lihat detail →
                    </a>
                </div>
            <?php endif; ?>

        </div>

    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var inputs = Array.prototype.slice.call(document.querySelectorAll('.bio-input'));
        var btnUbah = document.getElementById('btn-ubah-biodata');
        var btnSimpan = document.getElementById('btn-simpan-biodata');
        var btnBatal = document.getElementById('btn-batal-biodata');
        var alertBox = document.getElementById('biodata-alert');

        if (!inputs.length || !btnUbah || !btnSimpan || !btnBatal) return;

        var initialValues = inputs.map(function (input) { return input.value; });
        var alertTimer = null;

        try {
            var stored = localStorage.getItem('arenahub_biodata_v2');
            if (stored) {
                var parsed = JSON.parse(stored);
                if (Array.isArray(parsed) && parsed.length === inputs.length) {
                    inputs.forEach(function (input, index) {
                        if (parsed[index] != null && parsed[index] !== '') input.value = parsed[index];
                    });
                    initialValues = inputs.map(function (input) { return input.value; });
                }
            }
        } catch (e) {}

        function setEditing(active) {
            inputs.forEach(function (input) {
                input.readOnly = !active;
                if (active) {
                    input.classList.remove('bg-gradient-to-br', 'from-slate-50', 'to-white', 'border-slate-200/80');
                    input.classList.add('bg-white', 'border-[#DC2626]', 'ring-2', 'ring-red-100');
                } else {
                    input.classList.remove('bg-white', 'border-[#DC2626]', 'ring-2', 'ring-red-100');
                    input.classList.add('bg-gradient-to-br', 'from-slate-50', 'to-white', 'border-slate-200/80');
                }
            });
            btnUbah.classList.toggle('hidden', active);
            btnSimpan.classList.toggle('hidden', !active);
            btnBatal.classList.toggle('hidden', !active);
        }

        function hideAlert() {
            if (alertTimer) {
                clearTimeout(alertTimer);
                alertTimer = null;
            }
            if (alertBox) alertBox.classList.add('hidden');
        }

        function showAlert() {
            if (!alertBox) return;
            hideAlert();
            alertBox.classList.remove('hidden');
            alertTimer = setTimeout(function () {
                alertBox.classList.add('hidden');
            }, 3000);
        }

        setEditing(false);
        hideAlert();

        btnUbah.addEventListener('click', function () {
            hideAlert();
            setEditing(true);
            inputs[0].focus();
        });

        btnSimpan.addEventListener('click', function () {
            initialValues = inputs.map(function (input) { return input.value; });
            try { localStorage.setItem('arenahub_biodata_v2', JSON.stringify(initialValues)); } catch (e) {}
            setEditing(false);
            showAlert();
        });

        btnBatal.addEventListener('click', function () {
            inputs.forEach(function (input, index) {
                input.value = initialValues[index];
            });
            hideAlert();
            setEditing(false);
        });

    });
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/participant/profile/index.blade.php ENDPATH**/ ?>