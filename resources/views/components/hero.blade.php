@props(['stats' => [], 'posters' => []])

@php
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
    $escrow = $stats['total_pool_prize'] ?? 4850000;
@endphp

<section class="relative overflow-hidden">
    <div class="pointer-events-none absolute -right-40 top-0 h-[520px] w-[520px] rounded-full bg-arena-terra/10 blur-3xl"></div>

    <div class="mx-auto max-w-6xl px-5 pb-16 pt-14 md:px-8 md:pb-24 md:pt-20">
        <div class="grid items-center gap-14 md:grid-cols-[1.05fr_0.95fr]">
            <div class="fade-up">
                <span class="inline-flex items-center gap-2 rounded-full border border-arena-line bg-white/70 px-3 py-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-arena-sage"></span>
                    <span class="font-mono text-[10px] uppercase tracking-[0.18em] text-arena-ink/60">Turnamen esports · Seluruh Indonesia</span>
                </span>

                <h1 class="mt-6 text-[2.6rem] font-semibold leading-[1.03] tracking-[-0.035em] md:text-[3.6rem]">
                    Turnamen yang dikelola<br class="hidden sm:block" /> seperti liga sungguhan.
                </h1>

                <p class="mt-6 max-w-md text-[14.5px] leading-relaxed text-arena-mute">
                    Gelar turnamen Mobile Legends, Valorant, dan eFootball dalam hitungan menit. Dana pendaftaran
                    disimpan utuh di escrow, bracket diacak otomatis, setiap turnamen diverifikasi admin.
                </p>

                <div class="mt-8 flex flex-wrap items-center gap-3">
                    <a href="#turnamen" class="inline-flex items-center gap-2 rounded-lg bg-arena-terra px-5 py-3 text-[13.5px] font-medium text-white transition-all duration-300 hover:bg-[#AF3A32] hover:shadow-[0_16px_30px_-16px_rgba(196,69,60,0.7)]">
                        Jelajahi Turnamen
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                        </svg>
                    </a>
                    <a href="{{ route('organizer.buat-turnamen') }}" class="inline-flex items-center gap-2 rounded-lg border border-arena-ink/15 bg-white px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-colors hover:border-arena-ink/30">
                        Gelar Turnamen
                    </a>
                </div>

                <div class="mt-10 flex flex-wrap gap-x-10 gap-y-4 border-t border-arena-line pt-6">
                    <div>
                        <p class="money text-[19px] font-medium"><span data-counter="{{ $stats['turnamen_terdaftar'] ?? 0 }}">0</span></p>
                        <p class="mt-0.5 font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Turnamen terdaftar</p>
                    </div>
                    <div>
                        <p class="money text-[19px] font-medium"><span data-counter="{{ $stats['total_pool_prize'] ?? 0 }}" data-prefix="Rp ">Rp 0</span></p>
                        <p class="mt-0.5 font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total pool prize</p>
                    </div>
                    <div>
                        <p class="money text-[19px] font-medium"><span data-counter="{{ $stats['tim_bertanding'] ?? 0 }}">0</span></p>
                        <p class="mt-0.5 font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Tim bertanding</p>
                    </div>
                </div>
            </div>

            {{-- Poster bertumpuk + card escrow kecil --}}
            <div class="relative mx-auto hidden w-full max-w-sm md:block">
                <div class="relative z-0 ml-auto w-[74%] -rotate-[4deg] overflow-hidden rounded-xl border border-white/60 shadow-[0_50px_90px_-45px_rgba(44,38,34,0.65)]">
                    <div class="aspect-[3/4]">
                        <img src="{{ $heroPosters[0] }}" alt="Poster turnamen" class="h-full w-full object-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/posters/poster1.jpg') }}';">
                    </div>
                </div>

                <div class="relative -mt-28 ml-2 w-[58%] rotate-[5deg] overflow-hidden rounded-xl border-[6px] border-arena-cream shadow-[0_30px_60px_-30px_rgba(44,38,34,0.6)]">
                    <div class="aspect-[3/4]">
                        <img src="{{ $heroPosters[1] }}" alt="Poster turnamen" class="h-full w-full object-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/posters/poster2.jpg') }}';">
                    </div>
                </div>

                <div class="relative -mt-40 ml-auto w-[62%] rounded-xl border border-arena-line bg-white/95 px-4 py-3 shadow-[0_24px_50px_-30px_rgba(44,38,34,0.5)] backdrop-blur">
                    <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Escrow terkunci</p>
                    <p class="money mt-1 text-lg font-medium">{{ $compact($escrow) }}</p>
                    <p class="mt-1 text-[11px] text-arena-mute">Dana hadiah aman sampai juara ditetapkan.</p>
                </div>
            </div>
        </div>
    </div>
</section>
