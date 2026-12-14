<?php $__env->startSection('title', 'Buat Turnamen - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-5xl px-5 py-10 md:px-8">
        <a href="<?php echo e(route('organizer.dashboard')); ?>" class="inline-flex items-center gap-1.5 text-[12px] text-slate-500 transition-colors hover:text-slate-900">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" />
            </svg>
            Kembali ke dashboard
        </a>

        <div class="mt-5 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">Gelar Turnamen</p>
                <h1 class="mt-2 text-[1.9rem] font-bold tracking-[-0.03em] text-slate-900 md:text-[2.2rem]">Detail turnamen</h1>
                <p class="mt-1 text-sm text-slate-500">Isi detail di bawah untuk membuat draft turnamen baru.</p>
            </div>
            <div class="flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.14em]">
                <span class="text-[#cc3333]">01 Detail</span>
                <span class="h-px w-8 bg-slate-200"></span>
                <span class="text-slate-400">02 Bayar</span>
            </div>
        </div>

        <div id="paket-badge" class="mt-5 inline-flex hidden items-center gap-1 rounded-full border border-[#cc3333]/30 bg-[#cc3333]/5 px-3 py-1 text-xs font-semibold text-[#cc3333]">
            Anda mendaftar dengan Paket:
            <span id="paket-name" class="font-bold">Reguler</span>
        </div>

        <form method="POST" action="<?php echo e(route('organizer.status-pembayaran')); ?>" id="tournament-form" enctype="multipart/form-data" novalidate
            class="mt-6 flex flex-col gap-6 bg-white rounded-3xl shadow-[0_8px_30px_rgb(0,0,0,0.04)] border border-slate-200/60 p-6 md:p-10 max-w-5xl mx-auto"
            data-organizer="<?php echo e(auth()->user()->name ?? (session('user')['name'] ?? 'Budi Santoso')); ?>"
            data-redirect="<?php echo e(route('organizer.dashboard')); ?>">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="paket" value="<?php echo e(request('paket', 'reguler')); ?>">

            <?php if($errors->any()): ?>
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-600"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            
            <div id="step-1" class="flex flex-col gap-6">
                
                <div>
                    <label for="title" class="block text-sm font-bold text-slate-700 mb-2">Judul Turnamen</label>
                    <input type="text" name="title" id="title" value="<?php echo e(old('title')); ?>" required placeholder="Contoh: MLBB Campus Cup"
                        class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all placeholder:text-slate-400">
                </div>

                
                <div>
                    <label for="description" class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Turnamen</label>
                    <textarea name="description" id="description" rows="4" placeholder="Ceritakan aturan, jadwal, dan target peserta..."
                        class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all placeholder:text-slate-400"><?php echo e(old('description')); ?></textarea>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="game" class="block text-sm font-bold text-slate-700 mb-2">Game</label>
                        <select name="game" id="game" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all">
                            <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g['id']); ?>" <?php echo e(old('game') === $g['id'] ? 'selected' : ''); ?>><?php echo e($g['name']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="text-xs text-slate-500 mt-1.5">Pilihan game dibatasi: Mobile Legends, Valorant, eFootball.</p>
                    </div>

                    <div>
                        <label for="slot" class="block text-sm font-bold text-slate-700 mb-2">Pilihan Slot Tim</label>
                        <select name="quota" id="slot" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all">
                            <?php $__currentLoopData = [8, 16]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($slot); ?>" <?php echo e((string) old('quota', 8) === (string) $slot ? 'selected' : ''); ?>><?php echo e($slot); ?> Tim</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="text-xs text-slate-500 mt-1.5">Kuota peserta mengikuti pilihan slot tim.</p>
                    </div>
                </div>

                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div>
                        <label for="game_mode" class="block text-sm font-bold text-slate-700 mb-2">Mode Game</label>
                        <?php
                            $modeOptions = [
                                'mlbb' => ['1 vs 1', '5 vs 5'],
                                'valorant' => ['5 vs 5'],
                                'efootball' => ['1 vs 1', '2 vs 2'],
                            ];
                            $selectedGame = old('game', 'mlbb');
                            $selectedMode = old('game_mode');
                        ?>
                        <select name="game_mode" id="game_mode" required data-old="<?php echo e(old('game_mode')); ?>" class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all">
                            <?php $__currentLoopData = ($modeOptions[$selectedGame] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($mode); ?>" <?php echo e($selectedMode === $mode ? 'selected' : ''); ?>><?php echo e($mode); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="text-xs text-slate-500 mt-1.5">Pilihan mode mengikuti game yang dipilih.</p>
                    </div>

                    <div>
                        <label for="start_date" class="block text-sm font-bold text-slate-700 mb-2">Tanggal Mulai</label>
                        <input type="date" name="start_date" id="start_date" value="<?php echo e(old('start_date')); ?>" required
                            class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all">
                    </div>
                </div>

                
                <div>
                    <hr class="border-slate-100 my-4" />
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Pengaturan Pertandingan</h3>

                    <div>
                        <label class="block text-sm font-bold text-slate-700 mb-2">Format Bracket</label>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <label class="relative cursor-pointer border rounded-2xl p-4 flex flex-col gap-1 transition-all border-slate-200 bg-[#F8FAFC] hover:border-slate-300 hover:bg-white">
                                <input type="radio" name="bracket_format" value="double_elimination" class="peer sr-only"
                                    <?php echo e(old('bracket_format', 'double_elimination') === 'double_elimination' ? 'checked' : ''); ?>>
                                <span class="pointer-events-none absolute inset-0 rounded-2xl border border-transparent peer-checked:border-[#cc3333] peer-checked:bg-red-50/30 peer-checked:ring-1 peer-checked:ring-[#cc3333]" aria-hidden="true"></span>
                                <span class="relative font-bold text-slate-800">Sistem Bracket (Upper/Lower)</span>
                                <span class="relative text-xs text-slate-500">Format pertandingan dengan babak upper dan lower bracket.</span>
                            </label>

                            <label class="relative cursor-pointer border rounded-2xl p-4 flex flex-col gap-1 transition-all border-slate-200 bg-[#F8FAFC] hover:border-slate-300 hover:bg-white">
                                <input type="radio" name="bracket_format" value="single_elimination" class="peer sr-only"
                                    <?php echo e(old('bracket_format') === 'single_elimination' ? 'checked' : ''); ?>>
                                <span class="pointer-events-none absolute inset-0 rounded-2xl border border-transparent peer-checked:border-[#cc3333] peer-checked:bg-red-50/30 peer-checked:ring-1 peer-checked:ring-[#cc3333]" aria-hidden="true"></span>
                                <span class="relative font-bold text-slate-800">Sistem Gugur (Knockout)</span>
                                <span class="relative text-xs text-slate-500">Format pertandingan eliminasi langsung, kalah langsung tersingkir.</span>
                            </label>
                        </div>
                    </div>
                </div>

                
                <div id="custom-banner-field" style="display: none;" class="flex flex-col gap-4">
                    <p class="text-xs text-slate-500">Anda dapat fitur Custom Banner di paket ini. Silakan isi detail desain yang Anda inginkan.</p>
                    <div>
                        <label for="custom_banner_description" class="block text-sm font-bold text-slate-700 mb-2">Deskripsi Custom Brosur / Pamflet (Opsional)</label>
                        <textarea name="custom_banner_description" id="custom_banner_description" rows="4"
                            placeholder="Contoh: Tolong buatkan poster bernuansa merah hitam, ada logo kampus kami, dan tulisan 'Battle of Champions'."
                            class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all placeholder:text-slate-400"><?php echo e(old('custom_banner_description')); ?></textarea>
                        <p class="text-xs text-slate-500 mt-1.5">Kosongkan kolom ini jika Anda ingin tim desain ArenaHub yang membuatkan desain promosinya secara bebas.</p>
                    </div>

                    <div>
                        <label for="custom_banner_reference" class="block text-sm font-bold text-slate-700 mb-2">Upload Referensi Desain (Opsional)</label>
                        <input type="file" name="custom_banner_reference" id="custom_banner_reference" accept="image/png, image/jpeg, image/jpg"
                            class="block w-full cursor-pointer rounded-xl border border-slate-200 bg-[#F8FAFC] text-sm text-slate-500 file:mr-4 file:rounded-l-xl file:border-0 file:bg-[#cc3333] file:px-4 file:py-3 file:text-sm file:font-semibold file:text-white hover:file:bg-red-700 transition-all">
                        <p class="text-xs text-slate-500 mt-1.5">Format: JPG, PNG (Maks. 2MB). Kosongkan jika tidak ada referensi khusus.</p>
                    </div>
                </div>

                
                <div>
                    <hr class="border-slate-100 my-4" />
                    <h3 class="text-lg font-bold text-slate-900 mb-4">Biaya &amp; Hadiah</h3>

                    <div id="fee-card" class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm w-full">
                        <h3 id="fee-panel-title" class="text-sm font-bold text-slate-800 mb-4 uppercase tracking-wider">Rincian Paket PREMIUM — 8 Tim</h3>

                        <div class="flex justify-between items-center mb-2">
                            <span class="text-sm text-slate-600">Harga Tiket / Tim</span>
                            <span id="fee-display" class="font-semibold text-slate-900">Rp 750.000</span>
                        </div>
                        <div class="flex justify-between items-center mb-4">
                            <span class="text-sm text-slate-600">Total Pool Prize</span>
                            <span id="pool-prize" class="font-bold text-[#cc3333] text-lg">Rp 3.000.000</span>
                        </div>

                        <hr class="border-slate-100 my-4" />

                        <div class="flex flex-col gap-2 text-sm">
                            <div class="flex justify-between"><span class="text-slate-600">🥇 Juara 1</span><span id="prize-1" class="font-bold text-slate-900">Rp 1.800.000</span></div>
                            <div class="flex justify-between"><span class="text-slate-600">🥈 Juara 2</span><span id="prize-2" class="font-bold text-slate-900">Rp 900.000</span></div>
                            <div class="flex justify-between"><span class="text-slate-600">⭐ MVP</span><span id="prize-mvp" class="font-bold text-slate-900">Rp 300.000</span></div>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between rounded-xl border border-slate-200 bg-[#F8FAFC] px-4 py-3">
                    <span class="text-xs font-semibold text-slate-700">Mode Turnamen</span>
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-white px-2 py-1 text-[11px] font-semibold text-slate-700 border border-slate-200">
                        <span class="h-1.5 w-1.5 rounded-full bg-[#cc3333]"></span> Online Only
                    </span>
                </div>

                <p id="step-1-error" class="hidden rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-600">
                    Lengkapi semua data turnamen terlebih dahulu.
                </p>

                <button type="button" id="to-step-2"
                    class="w-full mt-2 bg-[#cc3333] text-white py-4 rounded-xl font-bold text-lg hover:bg-red-700 transition-all shadow-lg shadow-red-500/30">
                    Lanjut ke Pembayaran &rarr;
                </button>
            </div>

            
            <div id="step-2" style="display: none;" class="flex flex-col gap-6">
                <div class="rounded-2xl border border-[#cc3333]/20 bg-[#cc3333]/5 p-5">
                    <p class="text-sm font-bold text-slate-900">Pembayaran &amp; Publikasi</p>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Pastikan data sudah benar. Anda akan dikenakan biaya platform sebesar
                        <span id="platform-summary-amount" class="font-semibold text-slate-900">Rp 50.000</span>.
                    </p>
                </div>

                <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm font-bold text-slate-900">Pilih Metode Pembayaran Biaya Platform (<span id="platform-fee-label">Rp 50.000</span>)</p>

                    <?php $platformMethod = old('platform_payment_method', 'qris'); ?>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="platform_payment_method" value="qris" class="peer sr-only" <?php echo e($platformMethod === 'qris' ? 'checked' : ''); ?>>
                            <div class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 transition peer-checked:border-[#cc3333] peer-checked:bg-[#cc3333]/5">
                                <p class="text-sm font-semibold text-slate-900">QRIS</p>
                                <p class="mt-0.5 text-xs text-slate-500">DANA, OVO, GoPay, M-Banking</p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="platform_payment_method" value="bank_transfer" class="peer sr-only" <?php echo e($platformMethod === 'bank_transfer' ? 'checked' : ''); ?>>
                            <div class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 transition peer-checked:border-[#cc3333] peer-checked:bg-[#cc3333]/5">
                                <p class="text-sm font-semibold text-slate-900">Transfer Bank</p>
                                <p class="mt-0.5 text-xs text-slate-500">BCA dan bank lainnya</p>
                            </div>
                        </label>
                    </div>

                    <div id="qris-box" style="display: <?php echo e($platformMethod === 'qris' ? 'block' : 'none'); ?>;" class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-4 text-center">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg"
                            alt="QR Code pembayaran biaya platform" class="mx-auto h-48 w-48">
                        <p class="mt-3 text-xs leading-relaxed text-slate-500">
                            Silakan scan QR ini menggunakan aplikasi DANA, OVO, GoPay, atau M-Banking Anda.
                        </p>
                    </div>

                    <div id="bank-box" style="display: <?php echo e($platformMethod === 'bank_transfer' ? 'block' : 'none'); ?>;" class="rounded-xl border border-slate-200 bg-[#F8FAFC] p-4">
                        <p class="font-bold text-lg text-slate-900">Bank BCA - 1234567890 - a/n ArenaHub</p>
                        <p class="mt-1 text-xs leading-relaxed text-slate-500">
                            Silakan transfer tepat sebesar <span id="platform-bank-amount" class="font-semibold text-[#cc3333]">Rp 50.000</span> ke rekening di atas.
                        </p>
                    </div>
                </div>

                <div class="space-y-4 rounded-2xl border border-slate-200 bg-white p-5">
                    <p class="text-sm font-bold text-slate-900">Rekening Penerima Komisi Anda</p>
                    <p class="text-xs text-slate-500">Dana komisi dari pool prize akan dicairkan ke rekening/e-wallet ini.</p>

                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div>
                            <label for="payment_method" class="block text-sm font-bold text-slate-700 mb-2">Jenis Rekening / E-Wallet</label>
                            <select name="payment_method" id="payment_method" required class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all">
                                <optgroup label="E-Wallet">
                                    <?php $__currentLoopData = ['dana' => 'DANA', 'ovo' => 'OVO', 'gopay' => 'GoPay', 'shopeepay' => 'ShopeePay', 'linkaja' => 'LinkAja']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($value); ?>" <?php echo e(old('payment_method') === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </optgroup>
                                <optgroup label="Bank Transfer">
                                    <?php $__currentLoopData = ['bca' => 'BCA', 'bri' => 'BRI', 'bni' => 'BNI', 'mandiri' => 'Mandiri', 'bsi' => 'BSI (Bank Syariah Indonesia)', 'cimb_niaga' => 'CIMB Niaga']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($value); ?>" <?php echo e(old('payment_method') === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </optgroup>
                            </select>
                        </div>

                        <div>
                            <label for="payment_account" class="block text-sm font-bold text-slate-700 mb-2">Nomor Rekening / E-Wallet</label>
                            <input type="text" name="payment_account" id="payment_account" value="<?php echo e(old('payment_account')); ?>" required
                                placeholder="Contoh: 0812xxx (DANA) atau 123xxx (BCA)"
                                class="w-full bg-[#F8FAFC] border border-slate-200 rounded-xl px-4 py-3 text-sm text-slate-900 focus:outline-none focus:ring-2 focus:ring-[#cc3333]/20 focus:border-[#cc3333] transition-all placeholder:text-slate-400">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="button" id="back-to-step-1" class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 sm:w-auto">
                        &larr; Kembali
                    </button>
                    <button type="submit" class="w-full mt-2 bg-[#cc3333] text-white py-4 rounded-xl font-bold text-lg hover:bg-red-700 transition-all shadow-lg shadow-red-500/30">
                        Selesaikan &amp; Publikasikan Turnamen
                    </button>
                </div>
            </div>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var slot = document.getElementById('slot');
            var pool = document.getElementById('pool-prize');
            if (!slot || !pool) return;

            var packages = {
                reguler: { label: 'Reguler', fee: 'Rp 50.000' },
                promosi: { label: 'Promosi', fee: 'Rp 500.000' },
                premium: { label: 'Premium', fee: 'Rp 2.000.000' },
            };

            // Konfigurasi harga otomatis berdasarkan paket & jumlah slot tim.
            var PRIZE_CONFIG = {
                PREMIUM: {
                    16: { tiket: 500000, pool: 5000000, j1: 3000000, j2: 1500000, mvp: 500000 },
                    8:  { tiket: 750000, pool: 3000000, j1: 1800000, j2: 900000, mvp: 300000 }
                },
                PROMOSI: {
                    16: { tiket: 150000, pool: 1500000, j1: 900000, j2: 450000, mvp: 150000 },
                    8:  { tiket: 250000, pool: 1100000, j1: 660000, j2: 330000, mvp: 110000 }
                },
                REGULER: {
                    16: { tiket: 30000, pool: 330000, j1: 198000, j2: 99000, mvp: 33000 },
                    8:  { tiket: 50000, pool: 250000, j1: 150000, j2: 75000, mvp: 25000 }
                }
            };

            var params = new URLSearchParams(window.location.search);
            var paketParam = (params.get('paket') || '').toUpperCase();
            var selectedPackage = PRIZE_CONFIG[paketParam] ? paketParam : 'PREMIUM';
            var paket = selectedPackage.toLowerCase();

            var paketHidden = document.querySelector('input[name="paket"]');
            if (paketHidden) paketHidden.value = selectedPackage;

            var badge = document.getElementById('paket-badge');
            var badgeName = document.getElementById('paket-name');
            if (badge && badgeName) {
                badgeName.textContent = packages[paket].label;
                badge.classList.remove('hidden');
            }

            var customBannerField = document.getElementById('custom-banner-field');
            if (customBannerField && (paket === 'promosi' || paket === 'premium')) {
                customBannerField.style.display = 'flex';
            }

            var platformFeeLabel = document.getElementById('platform-fee-label');
            var platformSummaryAmount = document.getElementById('platform-summary-amount');
            var platformBankAmount = document.getElementById('platform-bank-amount');
            if (platformFeeLabel) platformFeeLabel.textContent = packages[paket].fee;
            if (platformSummaryAmount) platformSummaryAmount.textContent = packages[paket].fee;
            if (platformBankAmount) platformBankAmount.textContent = packages[paket].fee;

            var feeDisplay = document.getElementById('fee-display');
            var feeTitle = document.getElementById('fee-panel-title');

            function rupiah(n) {
                return 'Rp ' + Number(n).toLocaleString('id-ID');
            }

            function updatePoolPrize() {
                var selectedSlots = Number(slot.value);
                var data = PRIZE_CONFIG[selectedPackage][selectedSlots];
                if (!data) return;

                if (feeDisplay) feeDisplay.textContent = rupiah(data.tiket);
                pool.textContent = rupiah(data.pool);
                if (feeTitle) feeTitle.textContent = 'Rincian Paket ' + selectedPackage + ' — ' + selectedSlots + ' Tim';

                var set = function (id, value) {
                    var el = document.getElementById(id);
                    if (el) el.textContent = rupiah(value);
                };
                set('prize-1', data.j1);
                set('prize-2', data.j2);
                set('prize-mvp', data.mvp);
            }

            slot.addEventListener('change', updatePoolPrize);
            updatePoolPrize();
        })();

        (function () {
            var method = document.getElementById('payment_method');
            var account = document.getElementById('payment_account');
            if (!method || !account) return;

            var labels = {
                dana: 'DANA',
                ovo: 'OVO',
                gopay: 'GoPay',
                shopeepay: 'ShopeePay',
                linkaja: 'LinkAja',
                bca: 'BCA',
                bri: 'BRI',
                bni: 'BNI',
                mandiri: 'Mandiri',
                bsi: 'BSI',
                cimb_niaga: 'CIMB Niaga',
            };

            var bankMethods = ['bca', 'bri', 'bni', 'mandiri', 'bsi', 'cimb_niaga'];

            function updatePlaceholder() {
                var label = labels[method.value] || 'E-Wallet / Rekening';
                var prefix = bankMethods.indexOf(method.value) !== -1 ? 'Masukkan nomor rekening ' : 'Masukkan nomor ';
                account.placeholder = prefix + label + ' Anda';
            }

            method.addEventListener('change', updatePlaceholder);
            updatePlaceholder();
        })();

        (function () {
            var radios = document.querySelectorAll('input[name="platform_payment_method"]');
            var qrisBox = document.getElementById('qris-box');
            var bankBox = document.getElementById('bank-box');
            if (!radios.length || !qrisBox || !bankBox) return;

            function updatePlatformBoxes() {
                var selected = document.querySelector('input[name="platform_payment_method"]:checked');
                var value = selected ? selected.value : 'qris';
                qrisBox.style.display = value === 'qris' ? 'block' : 'none';
                bankBox.style.display = value === 'bank_transfer' ? 'block' : 'none';
            }

            radios.forEach(function (radio) {
                radio.addEventListener('change', updatePlatformBoxes);
            });

            updatePlatformBoxes();
        })();

        (function () {
            var game = document.getElementById('game');
            var mode = document.getElementById('game_mode');
            if (!game || !mode) return;

            var modes = {
                mlbb: ['1 vs 1', '5 vs 5'],
                valorant: ['5 vs 5'],
                efootball: ['1 vs 1', '2 vs 2'],
            };

            var oldMode = mode.getAttribute('data-old') || '';

            function populateModes() {
                var list = modes[game.value] || [];
                mode.innerHTML = '';

                list.forEach(function (label) {
                    var option = document.createElement('option');
                    option.value = label;
                    option.textContent = label;
                    if (oldMode && oldMode === label) option.selected = true;
                    mode.appendChild(option);
                });

                oldMode = '';
            }

            game.addEventListener('change', populateModes);
            populateModes();
        })();

        (function () {
            var form = document.getElementById('tournament-form');
            var step1 = document.getElementById('step-1');
            var step2 = document.getElementById('step-2');
            var toStep2 = document.getElementById('to-step-2');
            var back = document.getElementById('back-to-step-1');
            var error = document.getElementById('step-1-error');
            if (!form || !step1 || !step2 || !toStep2 || !back) return;

            function validateContainer(container) {
                var fields = container.querySelectorAll('input, select, textarea');

                for (var i = 0; i < fields.length; i++) {
                    if (!fields[i].checkValidity()) {
                        fields[i].reportValidity();
                        return false;
                    }
                }

                return true;
            }

            function showStep2() {
                if (!validateContainer(step1)) {
                    if (error) error.classList.remove('hidden');
                    return;
                }

                if (error) error.classList.add('hidden');
                step1.style.display = 'none';
                step2.style.display = 'block';
                step2.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            function showStep1() {
                step2.style.display = 'none';
                step1.style.display = 'block';
                step1.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }

            toStep2.addEventListener('click', showStep2);
            back.addEventListener('click', showStep1);

            form.addEventListener('submit', function (event) {
                if (step2.style.display === 'none') {
                    event.preventDefault();
                    showStep2();
                    return;
                }

                if (!validateContainer(step1) || !validateContainer(step2)) {
                    event.preventDefault();
                    return;
                }

                // Simulasi frontend: simpan turnamen ke localStorage (antrean verifikasi admin)
                event.preventDefault();

                var val = function (selector) {
                    var el = form.querySelector(selector);
                    return el ? el.value : '';
                };

                var quota = val('#slot');
                var poolEl = document.getElementById('pool-prize');
                var paketEl = form.querySelector('input[name="paket"]');
                var paket = (paketEl && paketEl.value ? paketEl.value : 'reguler').toUpperCase();

                var newTournament = {
                    id: Date.now(),
                    title: val('#title'),
                    description: val('textarea[name="description"]'),
                    game: val('#game'),
                    organizer: form.getAttribute('data-organizer') || 'Budi Santoso',
                    package: paket,
                    slots: '0/' + quota,
                    poolPrize: poolEl ? poolEl.textContent.trim() : 'Rp 0',
                    status: 'MENUNGGU VERIFIKASI',
                };

                var key = 'tournaments';
                var list = [];
                try {
                    list = JSON.parse(localStorage.getItem(key) || '[]');
                } catch (e) {
                    list = [];
                }
                if (!Array.isArray(list)) list = [];
                list.push(newTournament);
                localStorage.setItem(key, JSON.stringify(list));

                alert('Turnamen Berhasil Diajukan. Menunggu verifikasi Super Admin.');
                window.location.href = form.getAttribute('data-redirect');
            });

            form.addEventListener('input', function () {
                if (error) error.classList.add('hidden');
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/organizer/buat-turnamen.blade.php ENDPATH**/ ?>