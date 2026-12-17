<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['stats' => [], 'posters' => [], 'tournaments' => []]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['stats' => [], 'posters' => [], 'tournaments' => []]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars, $__key, $__value); ?>

<?php
    $compact = function ($value) {
        $n = (int) $value;
        if ($n >= 1000000) {
            return 'Rp ' . rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',') . 'jt';
        }
        if ($n >= 1000) {
            return 'Rp ' . number_format((int) round($n / 1000), 0, ',', '.') . 'rb';
        }
        return 'Rp ' . number_format($n, 0, ',', '.');
    };

    $defaults = [
        'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/985d8a2be27447c574983a15571bdb32_generated_image.png',
        'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/6d7b182014adce83e60bccefa2c868ae_generated_image.png',
    ];
    $heroPosters = array_values(array_filter($posters));
    if (count($heroPosters) < 2) {
        $heroPosters = array_slice(array_merge($heroPosters, $defaults), 0, 2);
    }
    $premiumCards = [];
    foreach (array_slice(array_values(array_filter($tournaments)), 0, 2) as $index => $t) {
        $price = (int) ($t['price'] ?? 0);
        $premiumCards[] = [
            'title' => $t['title'] ?? 'Turnamen Premium',
            'image' => $t['banner_image'] ?? ($heroPosters[$index] ?? $defaults[$index % count($defaults)]),
            'teams' => (int) ($t['quota'] ?? 8) . ' TIM',
            'pool' => 'Rp ' . number_format((int) ($t['prize_pool'] ?? 0), 0, ',', '.'),
            'prize_pool' => (int) ($t['prize_pool'] ?? 0),
            'ticket' => $price > 0 ? 'Rp ' . number_format($price, 0, ',', '.') : 'FREE',
            'url' => ! empty($t['slug'])
                ? route('detail-turnamen.premium', ['slug' => $t['slug']])
                : route('detail-turnamen', $t['id']),
        ];
    }

    if (count($premiumCards) === 0) {
        $premiumCards = [
            [
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'image' => $heroPosters[0],
                'teams' => '16 TIM',
                'pool' => 'Rp 5.000.000',
                'prize_pool' => 5000000,
                'ticket' => 'Rp 500.000',
                'url' => route('daftar-turnamen'),
            ],
            [
                'title' => 'MLBB Legends Cup — Premium 8 Team',
                'image' => $heroPosters[1],
                'teams' => '8 TIM',
                'pool' => 'Rp 3.000.000',
                'prize_pool' => 3000000,
                'ticket' => 'Rp 750.000',
                'url' => route('daftar-turnamen'),
            ],
        ];
    }
?>

<section class="relative overflow-hidden">
    <div class="pointer-events-none absolute -right-40 top-0 h-[520px] w-[520px] rounded-full bg-arena-terra/10 blur-3xl"></div>

    <div class="mx-auto max-w-6xl px-6 pb-6 pt-6 md:px-8 md:pb-8 md:pt-8 lg:px-10">
        <div class="grid items-center gap-14 md:grid-cols-[1.05fr_0.95fr]">
            <div class="fade-up">
                <h1 class="mt-0 text-[2.6rem] font-extrabold leading-[1.1] tracking-tight text-slate-900 md:text-[3.6rem]">
                    Turnamen yang dikelola<br class="hidden sm:block" /> seperti liga sungguhan.
                </h1>

                <p class="mt-6 max-w-md text-[14.5px] leading-relaxed text-slate-600">
                    Gelar turnamen Mobile Legends, Valorant, dan eFootball dalam hitungan menit. Dana pendaftaran
                    disimpan utuh di escrow, bracket diacak otomatis, setiap turnamen diverifikasi admin.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#turnamen" class="inline-flex items-center gap-2 rounded-lg bg-[#cc3333] px-5 py-3 text-[13.5px] font-medium text-white shadow-lg shadow-red-500/30 transition-all duration-300 hover:-translate-y-0.5 hover:bg-[#b32d2d] hover:shadow-red-500/50">
                        Jelajahi Turnamen
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </a>
                    <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-all duration-300 hover:bg-gray-50">
                        Gelar Turnamen
                    </a>
                </div>

                <div class="mt-10 flex flex-wrap gap-x-10 gap-y-4 border-t border-arena-line pt-6">
                    <div>
                        <p class="money text-[19px] font-medium"><span data-counter="<?php echo e($stats['turnamen_terdaftar'] ?? 0); ?>">0</span></p>
                        <p class="mt-0.5 font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Turnamen terdaftar</p>
                    </div>
                    <div>
                        <p class="money text-[19px] font-medium"><span data-counter="<?php echo e($stats['total_pool_prize'] ?? 0); ?>" data-prefix="Rp ">Rp 0</span></p>
                        <p class="mt-0.5 font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total pool prize</p>
                    </div>
                    <div>
                        <p class="money text-[19px] font-medium"><span data-counter="<?php echo e($stats['tim_bertanding'] ?? 0); ?>">0</span></p>
                        <p class="mt-0.5 font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Tim bertanding</p>
                    </div>
                </div>
            </div>

            
            <div class="relative mx-auto w-full max-w-[380px]">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <?php $__currentLoopData = $premiumCards; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $card): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php
                            $ticketRaw = $card['ticket'];
                            $isFree = stripos($ticketRaw, 'free') !== false;
                            $ticketValue = $isFree ? 'FREE' : trim(preg_replace('/^tiket\s*:\s*/i', '', $ticketRaw));
                        ?>
                        <a href="<?php echo e($card['url']); ?>"
                            class="group flex flex-col overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-[0_8px_30px_rgb(0,0,0,0.04)] transition-all duration-300 ease-in-out hover:-translate-y-2 hover:shadow-2xl hover:ring-1 hover:ring-amber-400/50 focus:outline-none focus-visible:ring-2 focus-visible:ring-arena-terra/50 <?php echo e($index === 0 ? 'sm:-rotate-[1.5deg]' : 'sm:mt-6 sm:rotate-[1.5deg]'); ?>">
                            <div class="relative aspect-[3/4] overflow-hidden">
                                <img src="<?php echo e($card['image']); ?>" alt="Poster <?php echo e($card['title']); ?>"
                                    class="h-full w-full object-cover transition-transform duration-700 ease-out group-hover:scale-[1.05]"
                                    onerror="this.onerror=null;this.src='<?php echo e(asset('images/posters/poster' . ($index + 1) . '.jpg')); ?>';">
                                <span class="absolute right-2 top-2 inline-flex items-center gap-1 rounded-full border border-white/20 bg-arena-ink/70 px-2 py-0.5 font-mono text-[8px] font-semibold uppercase tracking-[0.14em] text-white shadow-sm backdrop-blur-md">
                                    <span class="h-1 w-1 rounded-full bg-white/90"></span>
                                    Premium
                                </span>
                            </div>

                            <div class="flex flex-col bg-white">
                                <div class="flex flex-col gap-2 px-5 pb-3 pt-5">
                                    <div class="flex items-start justify-between gap-2">
                                        <h3 class="line-clamp-2 text-base font-bold leading-snug text-gray-900"><?php echo e($card['title']); ?></h3>
                                        <span class="mt-0.5 inline-flex shrink-0 items-center justify-center rounded-md border border-slate-200/50 bg-slate-100/50 px-3 py-1 align-middle text-xs font-bold text-slate-700 shadow-sm backdrop-blur-sm"><?php echo e($card['teams']); ?></span>
                                    </div>
                                    <?php if(($card['prize_pool'] ?? 0) === 5000000): ?>
                                        <p class="text-red-600 font-bold text-xs">Tinggal 1 Slot Lagi!</p>
                                    <?php endif; ?>
                                    <div class="mt-1 flex flex-col gap-0.5">
                                        <p class="text-[10px] font-semibold uppercase tracking-widest text-slate-500">Pool Prize</p>
                                        <p class="money whitespace-nowrap text-xl font-black tracking-tight text-slate-900"><?php echo e($card['pool']); ?></p>
                                    </div>
                                </div>

                                <div class="relative">
                                    <div class="border-t-2 border-dashed border-gray-200"></div>
                                    <span class="absolute -left-2 -top-2 h-4 w-4 rounded-full bg-[#F7F5F0]"></span>
                                    <span class="absolute -right-2 -top-2 h-4 w-4 rounded-full bg-[#F7F5F0]"></span>
                                </div>

                                <div class="mt-auto flex items-center justify-between rounded-b-2xl bg-gray-50/50 p-3">
                                    <span class="text-[10px] font-bold uppercase tracking-widest text-slate-500"><?php echo e($isFree ? 'Entry' : 'Tiket'); ?></span>
                                    <span class="text-base font-bold text-slate-900"><?php echo e($ticketValue); ?></span>
                                </div>
                            </div>
                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
        </div>
    </div>
</section>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/components/sections/hero.blade.php ENDPATH**/ ?>