<?php $__env->startSection('title', 'Buat Turnamen - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-5xl px-5 py-10 md:px-8">
        <a href="<?php echo e(route('organizer.dashboard')); ?>" class="inline-flex items-center gap-1.5 text-[12px] text-arena-mute transition-colors hover:text-arena-ink">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" />
            </svg>
            Kembali ke dashboard
        </a>

        <div class="mt-5 flex flex-col gap-4 border-b border-arena-line pb-8 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="eyebrow">Gelar Turnamen</p>
                <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">Detail turnamen</h1>
            </div>
            <div class="flex items-center gap-2 font-mono text-[10px] uppercase tracking-[0.14em]">
                <span class="text-arena-terra">01 Detail</span>
                <span class="h-px w-8 bg-arena-line"></span>
                <span class="text-arena-mute">02 Bayar</span>
            </div>
        </div>

        <div id="paket-badge" class="mt-5 inline-flex hidden items-center gap-1 rounded-full border border-arena-terra/30 bg-arena-terra/5 px-3 py-1 text-xs font-semibold text-arena-terra">
            Anda mendaftar dengan Paket:
            <span id="paket-name" class="font-bold">Reguler</span>
        </div>

        <form method="POST" action="<?php echo e(route('organizer.status-pembayaran')); ?>" id="tournament-form" enctype="multipart/form-data" novalidate class="mt-6 space-y-4 rounded-xl border border-arena-line bg-white p-6 md:p-7">
            <?php echo csrf_field(); ?>
            <input type="hidden" name="paket" value="<?php echo e(request('paket', 'reguler')); ?>">

            <?php if($errors->any()): ?>
                <div class="rounded-lg bg-arena-terra/5 px-3 py-2 text-sm text-arena-terra"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            
            <div id="step-1" class="space-y-4">
                <div>
                    <label class="mb-1 block text-sm font-semibold">Judul Turnamen</label>
                    <input type="text" name="title" id="title" value="<?php echo e(old('title')); ?>" required placeholder="Contoh: MLBB Campus Cup"
                        class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Deskripsi Turnamen</label>
                    <textarea name="description" rows="3" placeholder="Ceritakan aturan, jadwal, dan target peserta..."
                        class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30"><?php echo e(old('description')); ?></textarea>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Game</label>
                        <select name="game" id="game" required class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
                            <?php $__currentLoopData = $games; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($g['id']); ?>" <?php echo e(old('game') === $g['id'] ? 'selected' : ''); ?>><?php echo e($g['name']); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="mt-1 text-xs text-arena-mute">Pilihan game dibatasi: Mobile Legends, Valorant, eFootball.</p>

                        <div class="mt-3">
                            <label class="mb-1 block text-sm font-semibold">Mode Game</label>
                            <?php
                                $modeOptions = [
                                    'mlbb' => ['1 vs 1', '5 vs 5'],
                                    'valorant' => ['5 vs 5'],
                                    'efootball' => ['1 vs 1', '2 vs 2'],
                                ];
                                $selectedGame = old('game', 'mlbb');
                                $selectedMode = old('game_mode');
                            ?>
                            <select name="game_mode" id="game_mode" required data-old="<?php echo e(old('game_mode')); ?>" class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
                                <?php $__currentLoopData = ($modeOptions[$selectedGame] ?? []); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $mode): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($mode); ?>" <?php echo e($selectedMode === $mode ? 'selected' : ''); ?>><?php echo e($mode); ?></option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="mb-1 block text-sm font-semibold">Pilihan Slot Tim</label>
                        <select name="quota" id="slot" required class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
                            <?php $__currentLoopData = [8, 16]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($slot); ?>" <?php echo e((string) old('quota', 8) === (string) $slot ? 'selected' : ''); ?>><?php echo e($slot); ?> Tim</option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <p class="mt-1 text-xs text-arena-mute">Kuota peserta mengikuti pilihan slot tim.</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Tanggal Mulai</label>
                        <input type="date" name="start_date" value="<?php echo e(old('start_date')); ?>" required
                            class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
                    </div>
                    <div>
                        <label class="mb-1 block text-sm font-semibold">Biaya Pendaftaran</label>
                        <input type="number" name="price" value="<?php echo e(old('price', 0)); ?>" min="0" step="1000" required
                            class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
                    </div>
                </div>

                <div>
                    <label class="mb-1 block text-sm font-semibold">Format Bracket</label>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <label class="relative cursor-pointer border rounded-xl p-4 flex flex-col gap-1 transition-all border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50">
                            <input type="radio" name="bracket_format" value="double_elimination" class="peer sr-only"
                                <?php echo e(old('bracket_format', 'double_elimination') === 'double_elimination' ? 'checked' : ''); ?>>
                            <span class="pointer-events-none absolute inset-0 rounded-xl border border-transparent peer-checked:border-[#cc3333] peer-checked:bg-red-50/30 peer-checked:ring-1 peer-checked:ring-[#cc3333]" aria-hidden="true"></span>
                            <span class="relative font-bold text-slate-800">Sistem Bracket (Upper/Lower)</span>
                            <span class="relative text-xs text-slate-500">Format pertandingan dengan babak upper dan lower bracket.</span>
                        </label>

                        <label class="relative cursor-pointer border rounded-xl p-4 flex flex-col gap-1 transition-all border-slate-200 bg-white hover:border-slate-300 hover:bg-slate-50">
                            <input type="radio" name="bracket_format" value="single_elimination" class="peer sr-only"
                                <?php echo e(old('bracket_format') === 'single_elimination' ? 'checked' : ''); ?>>
                            <span class="pointer-events-none absolute inset-0 rounded-xl border border-transparent peer-checked:border-[#cc3333] peer-checked:bg-red-50/30 peer-checked:ring-1 peer-checked:ring-[#cc3333]" aria-hidden="true"></span>
                            <span class="relative font-bold text-slate-800">Sistem Gugur (Knockout)</span>
                            <span class="relative text-xs text-slate-500">Format pertandingan eliminasi langsung, kalah langsung tersingkir.</span>
                        </label>
                    </div>
                </div>

                <div id="custom-banner-field" style="display: none;" class="space-y-1">
                    <p class="text-xs text-arena-mute">Anda dapat fitur Custom Banner di paket ini. Silakan isi detail desain yang Anda inginkan.</p>
                    <label class="mb-1 block text-sm font-semibold">Deskripsi Custom Brosur / Pamflet (Opsional)</label>
                    <textarea name="custom_banner_description" rows="4"
                        placeholder="Contoh: Tolong buatkan poster bernuansa merah hitam, ada logo kampus kami, dan tulisan 'Battle of Champions'."
                        class="w-full rounded-md border border-arena-line bg-white px-3 py-2.5 text-sm text-arena-ink outline-none transition focus:border-arena-ink/30"><?php echo e(old('custom_banner_description')); ?></textarea>
                    <p class="text-xs text-arena-mute">Kosongkan kolom ini jika Anda ingin tim desain ArenaHub yang membuatkan desain promosinya secara bebas.</p>

                    <div class="mt-2">
                        <label for="custom_banner_reference" class="mb-1 block text-sm font-semibold">Upload Referensi Desain (Opsional)</label>
                        <input type="file" name="custom_banner_reference" id="custom_banner_reference" accept="image/png, image/jpeg, image/jpg"
                            class="block w-full cursor-pointer rounded-md border border-arena-line text-sm text-gray-500 file:mr-4 file:rounded-md file:border-0 file:bg-[#F7F3EE] file:px-4 file:py-2 file:text-sm file:font-semibold file:text-[#C4453C] hover:file:bg-[#E8E0D6]">
                        <p class="mt-1 text-xs text-arena-mute">Format: JPG, PNG (Maks. 2MB). Kosongkan jika tidak ada referensi khusus.</p>
                    </div>
                </div>

                <div class="rounded-lg border border-arena-terra/30 bg-arena-terra/5 px-4 py-3">
                    <div class="flex items-center justify-between gap-3">
                        <div>
                            <p class="text-xs font-semibold uppercase tracking-wide text-arena-terra">Total Pool Prize</p>
                            <p class="mt-0.5 text-[11px] text-arena-mute">Otomatis mengikuti pilihan slot tim.</p>
                        </div>
                        <p id="pool-prize" class="shrink-0 font-mono text-xl font-extrabold text-arena-terra">Rp 300.000</p>
                    </div>
                </div>

                <div class="flex items-center justify-between rounded-lg bg-arena-sage/10 px-3 py-2.5">
                    <span class="text-xs font-semibold text-[#42664A]">Mode Turnamen</span>
                    <span class="inline-flex items-center gap-1.5 rounded-md bg-white px-2 py-1 text-[11px] font-semibold text-[#42664A]">
                        <span class="h-1.5 w-1.5 rounded-full bg-arena-sage"></span> Online Only
                    </span>
                </div>

                <p id="step-1-error" class="hidden rounded-lg bg-arena-terra/5 px-3 py-2 text-sm text-arena-terra">
                    Lengkapi semua data turnamen terlebih dahulu.
                </p>

                <button type="button" id="to-step-2" class="w-full rounded-lg bg-arena-terra px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#AF3A32]">
                    Lanjut ke Pembayaran &rarr;
                </button>
            </div>

            
            <div id="step-2" style="display: none;" class="space-y-4">
                <div class="rounded-lg border border-arena-terra/30 bg-arena-terra/5 p-4">
                    <p class="text-sm font-bold text-arena-ink">Pembayaran &amp; Publikasi</p>
                    <p class="mt-2 text-sm leading-relaxed text-arena-mute">
                        Pastikan data sudah benar. Anda akan dikenakan biaya platform sebesar
                        <span id="platform-summary-amount" class="font-semibold text-arena-ink">Rp 50.000</span>.
                    </p>
                </div>

                <div class="space-y-3 rounded-lg border border-arena-line bg-arena-cream p-4">
                    <p class="text-sm font-bold">Pilih Metode Pembayaran Biaya Platform (<span id="platform-fee-label">Rp 50.000</span>)</p>

                    <?php $platformMethod = old('platform_payment_method', 'qris'); ?>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="cursor-pointer">
                            <input type="radio" name="platform_payment_method" value="qris" class="peer sr-only" <?php echo e($platformMethod === 'qris' ? 'checked' : ''); ?>>
                            <div class="rounded-lg border border-arena-line bg-white p-3 transition peer-checked:border-arena-terra peer-checked:bg-arena-terra/5">
                                <p class="text-sm font-semibold text-arena-ink">QRIS</p>
                                <p class="mt-0.5 text-xs text-arena-mute">DANA, OVO, GoPay, M-Banking</p>
                            </div>
                        </label>

                        <label class="cursor-pointer">
                            <input type="radio" name="platform_payment_method" value="bank_transfer" class="peer sr-only" <?php echo e($platformMethod === 'bank_transfer' ? 'checked' : ''); ?>>
                            <div class="rounded-lg border border-arena-line bg-white p-3 transition peer-checked:border-arena-terra peer-checked:bg-arena-terra/5">
                                <p class="text-sm font-semibold text-arena-ink">Transfer Bank</p>
                                <p class="mt-0.5 text-xs text-arena-mute">BCA dan bank lainnya</p>
                            </div>
                        </label>
                    </div>

                    <div id="qris-box" style="display: <?php echo e($platformMethod === 'qris' ? 'block' : 'none'); ?>;" class="rounded-lg border border-arena-line bg-white p-4 text-center">
                        <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg"
                            alt="QR Code pembayaran biaya platform" class="mx-auto h-48 w-48">
                        <p class="mt-3 text-xs leading-relaxed text-arena-mute">
                            Silakan scan QR ini menggunakan aplikasi DANA, OVO, GoPay, atau M-Banking Anda.
                        </p>
                    </div>

                    <div id="bank-box" style="display: <?php echo e($platformMethod === 'bank_transfer' ? 'block' : 'none'); ?>;" class="rounded-lg border border-arena-line bg-white p-4">
                        <p class="font-heading text-lg font-extrabold text-arena-ink">Bank BCA - 1234567890 - a/n ArenaHub</p>
                        <p class="mt-1 text-xs leading-relaxed text-arena-mute">
                            Silakan transfer tepat sebesar <span id="platform-bank-amount" class="font-semibold text-arena-terra">Rp 50.000</span> ke rekening di atas.
                        </p>
                    </div>
                </div>

                <div class="space-y-3 rounded-lg border border-arena-line bg-arena-cream p-4">
                    <p class="text-sm font-bold">Rekening Penerima Komisi Anda</p>
                    <p class="text-xs text-arena-mute">Dana komisi dari pool prize akan dicairkan ke rekening/e-wallet ini.</p>

                    <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <div>
                            <label class="mb-1 block text-sm font-semibold">Jenis Rekening / E-Wallet</label>
                            <select name="payment_method" id="payment_method" required class="w-full rounded-lg border border-arena-line bg-white px-3 py-2.5 text-sm text-arena-ink outline-none transition focus:border-arena-ink/30">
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
                            <label class="mb-1 block text-sm font-semibold">Nomor Rekening / E-Wallet</label>
                            <input type="text" name="payment_account" id="payment_account" value="<?php echo e(old('payment_account')); ?>" required
                                placeholder="Contoh: 0812xxx (DANA) atau 123xxx (BCA)"
                                class="w-full rounded-lg border border-arena-line bg-white px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
                        </div>
                    </div>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <button type="button" id="back-to-step-1" class="w-full rounded-lg border border-arena-line bg-white px-4 py-2.5 text-sm font-semibold text-arena-ink transition hover:border-arena-ink/30 sm:w-auto">
                        &larr; Kembali
                    </button>
                    <button type="submit" class="w-full rounded-lg bg-arena-terra px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#AF3A32]">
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
                reguler: { label: 'Reguler', fee: 'Rp 50.000', prize: { '8': 'Rp 300.000', '12': 'Rp 900.000', '16': 'Rp 1.500.000' } },
                promosi: { label: 'Promosi', fee: 'Rp 500.000', prize: { '8': 'Rp 600.000', '12': 'Rp 1.000.000', '16': 'Rp 2.400.000' } },
                premium: { label: 'Premium', fee: 'Rp 2.000.000', prize: { '8': 'Rp 1.000.000', '12': 'Rp 2.000.000', '16': 'Rp 4.000.000' } },
            };

            var params = new URLSearchParams(window.location.search);
            var paketParam = params.get('paket');
            var paket = packages[paketParam] ? paketParam : 'reguler';

            var badge = document.getElementById('paket-badge');
            var badgeName = document.getElementById('paket-name');
            if (badge && badgeName) {
                badgeName.textContent = packages[paket].label;
                badge.classList.remove('hidden');
            }

            var customBannerField = document.getElementById('custom-banner-field');
            if (customBannerField && (paket === 'promosi' || paket === 'premium')) {
                customBannerField.style.display = 'block';
            }

            var platformFeeLabel = document.getElementById('platform-fee-label');
            var platformSummaryAmount = document.getElementById('platform-summary-amount');
            var platformBankAmount = document.getElementById('platform-bank-amount');
            if (platformFeeLabel) platformFeeLabel.textContent = packages[paket].fee;
            if (platformSummaryAmount) platformSummaryAmount.textContent = packages[paket].fee;
            if (platformBankAmount) platformBankAmount.textContent = packages[paket].fee;

            function updatePoolPrize() {
                pool.textContent = packages[paket].prize[slot.value] || 'Rp 0';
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
                }
            });

            form.addEventListener('input', function () {
                if (error) error.classList.add('hidden');
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\organizer\buat-turnamen.blade.php ENDPATH**/ ?>