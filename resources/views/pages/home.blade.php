@extends('layouts.app')

@section('title', 'ArenaHub - Turnamen Esport yang Dikelola Rapi')

@section('content')
    {{-- HERO --}}
    <section class="bg-cream">
        <div class="mx-auto max-w-6xl px-4 py-14 md:py-20">
            <div class="grid grid-cols-1 items-center gap-10 md:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-black/10 bg-white px-3 py-1 text-xs font-semibold uppercase tracking-wide text-terracotta">
                        <span class="h-1.5 w-1.5 rounded-full bg-terracotta"></span> Turnamen Esport · Seluruh Indonesia
                    </span>

                    <h1 class="mt-5 font-sora text-4xl font-extrabold leading-[1.05] text-charcoal md:text-5xl">
                        Turnamen yang dikelola<br>seperti liga sungguhan.
                    </h1>

                    <p class="mt-4 max-w-xl text-base leading-relaxed text-[#7A7068]">
                        Gelar turnamen Mobile Legends, Valorant, dan eFootball dalam hitungan menit. Dana pendaftaran
                        disimpan utuh di escrow, bracket diacak otomatis, setiap turnamen diverifikasi admin.
                    </p>

                    <div class="mt-7 flex flex-col gap-3 sm:flex-row">
                        <a href="#semua-turnamen" class="inline-flex items-center justify-center gap-2 rounded-lg bg-terracotta px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                            Jelajahi Turnamen
                        </a>
                        <a href="{{ route('organizer.buat-turnamen') }}" class="inline-flex items-center justify-center gap-2 rounded-lg border border-terracotta px-5 py-2.5 text-sm font-semibold text-terracotta transition hover:bg-terracotta-50">
                            Gelar Turnamen
                        </a>
                    </div>

                    <div class="mt-10 grid grid-cols-3 gap-3">
                        <div class="rounded-xl border border-[#E8E0D6] bg-white p-4 shadow-sm">
                            <p class="font-mono text-2xl font-bold text-charcoal">
                                <span data-counter="{{ $stats['turnamen_terdaftar'] ?? 0 }}">0</span>
                            </p>
                            <p class="mt-1 text-xs font-medium text-[#7A7068]">Turnamen terdaftar</p>
                        </div>
                        <div class="rounded-xl border border-[#E8E0D6] bg-white p-4 shadow-sm">
                            <p class="font-mono text-2xl font-bold text-charcoal">
                                <span data-counter="{{ $stats['total_pool_prize'] ?? 0 }}" data-prefix="Rp ">0</span>
                            </p>
                            <p class="mt-1 text-xs font-medium text-[#7A7068]">Total pool prize</p>
                        </div>
                        <div class="rounded-xl border border-[#E8E0D6] bg-white p-4 shadow-sm">
                            <p class="font-mono text-2xl font-bold text-charcoal">
                                <span data-counter="{{ $stats['tim_bertanding'] ?? 0 }}">0</span>
                            </p>
                            <p class="mt-1 text-xs font-medium text-[#7A7068]">Tim bertanding</p>
                        </div>
                    </div>
                </div>

                <div class="relative">
                    <div class="rounded-2xl border border-[#E8E0D6] bg-charcoal p-6 text-cream shadow-lg">
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-xs uppercase tracking-wide text-cream/60">Escrow terkunci</p>
                            <span class="inline-flex items-center gap-1.5 rounded-md bg-sage/20 px-2 py-1 text-[11px] font-semibold text-sage-100">
                                <span class="h-1.5 w-1.5 rounded-full bg-sage-100"></span> Dana aman
                            </span>
                        </div>
                        <p class="mt-3 font-mono text-3xl font-bold text-white">
                            Rp {{ number_format($stats['escrow_terkunci'] ?? ($stats['total_pool_prize'] ?? 0), 0, ',', '.') }}
                        </p>
                        <p class="mt-2 text-sm text-cream/70">Dana hadiah aman sampai juara ditetapkan.</p>

                        <div class="mt-6 space-y-3 border-t border-white/10 pt-5">
                            <div class="flex items-start gap-2 text-sm">
                                <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-md bg-sage/20 text-sage-100">✓</span>
                                <span class="text-cream/80">Uang pendaftaran masuk kantong virtual.</span>
                            </div>
                            <div class="flex items-start gap-2 text-sm">
                                <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-md bg-sage/20 text-sage-100">✓</span>
                                <span class="text-cream/80">Admin mencairkan hadiah ke e-wallet juara.</span>
                            </div>
                            <div class="flex items-start gap-2 text-sm">
                                <span class="mt-0.5 grid h-5 w-5 shrink-0 place-items-center rounded-md bg-sage/20 text-sage-100">✓</span>
                                <span class="text-cream/80">Bracket diacak sekali klik.</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- TURNAMEN PALING DICARI --}}
    <section class="mx-auto max-w-6xl px-4 pt-10">
        <div class="mb-4 flex items-end justify-between gap-4">
            <div>
                <h2 class="font-sora text-xl font-bold md:text-2xl">Paling dicari pekan ini</h2>
                <p class="mt-1 text-sm text-charcoal-500">Geser untuk melihat turnamen terpopuler.</p>
            </div>
            <a href="{{ route('cari-turnamen') }}" class="shrink-0 text-sm font-semibold text-terracotta hover:underline">Lihat Semua</a>
        </div>

        <div class="flex overflow-x-auto gap-6 pb-6 snap-x snap-mandatory scrollbar-hide">
            @foreach($spotlight as $t)
                <div class="snap-start shrink-0 w-[85%] sm:w-[45%] md:w-[30%] lg:w-[calc(25%-1.125rem)]">
                    <x-tournament-card :t="$t" />
                </div>
            @endforeach
        </div>
    </section>

    {{-- SEMUA TURNAMEN --}}
    <section id="semua-turnamen" class="mx-auto max-w-6xl px-4 pt-12">
        <div class="mb-4 flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="font-sora text-xl font-bold md:text-2xl">Jadwal yang sedang dibuka</h2>
                <p class="mt-1 text-sm text-charcoal-500">Setiap turnamen melewati verifikasi admin sebelum tayang. Pendaftaran dibuka sampai kuota tim penuh.</p>
            </div>

            <div class="flex gap-2 overflow-x-auto pb-1 no-scrollbar">
                <button type="button" data-game-filter="all" class="shrink-0 rounded-lg border border-terracotta bg-terracotta px-3 py-1.5 text-xs font-semibold text-white transition">Semua Game</button>
                @foreach($games as $g)
                    <button type="button" data-game-filter="{{ $g['id'] }}" class="shrink-0 rounded-lg border border-black/10 bg-white px-3 py-1.5 text-xs font-semibold text-charcoal transition hover:border-terracotta/40">
                        {{ $g['name'] }}
                    </button>
                @endforeach
            </div>
        </div>

        <div id="semua-grid" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($turnamen as $t)
                <x-tournament-card :t="$t" :showBanner="false" />
            @endforeach
        </div>

        <div id="empty-filter" class="hidden rounded-xl border border-dashed border-black/15 bg-white p-10 text-center text-sm text-charcoal-400">
            Tidak ada turnamen untuk filter ini.
        </div>
    </section>

    {{-- 3 PILAR --}}
    <section class="mx-auto max-w-6xl px-4 pt-14">
        <div class="grid grid-cols-1 gap-5 md:grid-cols-3">
            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-sage-50 text-sage-700">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                    </svg>
                </span>
                <h3 class="mt-3 font-sora text-sm font-bold">Escrow 100% utuh</h3>
                <p class="mt-1 text-sm leading-relaxed text-charcoal-500">
                    Uang pendaftaran masuk kantong virtual. Admin mencairkan hadiah ke e-wallet juara.
                </p>
            </div>

            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-terracotta-50 text-terracotta">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </span>
                <h3 class="mt-3 font-sora text-sm font-bold">Bracket otomatis</h3>
                <p class="mt-1 text-sm leading-relaxed text-charcoal-500">
                    Kuota penuh, bracket diacak sekali klik. Upper dan lower bracket langsung terbentuk.
                </p>
            </div>

            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <span class="grid h-10 w-10 place-items-center rounded-lg bg-charcoal/5 text-charcoal">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0 1 15.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 0 1 3 6h-.75m0 0v11.25m0-11.25h16.5M3 6v11.25m16.5-11.25v11.25m0 0H3" />
                    </svg>
                </span>
                <h3 class="mt-3 font-sora text-sm font-bold">Tanpa langganan</h3>
                <p class="mt-1 text-sm leading-relaxed text-charcoal-500">
                    Bayar per turnamen. Reguler Rp 50.000, Promosi Rp 500.000, Premium Rp 2.000.000.
                </p>
                <a href="{{ route('paket-penyelenggara') }}" class="mt-3 inline-flex items-center text-sm font-semibold text-terracotta hover:underline">
                    Lihat Paket
                </a>
            </div>
        </div>
    </section>

    {{-- AJAKAN PENYELENGGARA --}}
    <section class="mx-auto max-w-6xl px-4 pt-14">
        <div class="rounded-2xl border border-[#E8E0D6] bg-white p-6 shadow-sm md:p-8">
            <div class="grid grid-cols-1 gap-6 md:grid-cols-[1.4fr_1fr] md:items-center">
                <div>
                    <h2 class="font-sora text-2xl font-extrabold md:text-3xl">Punya komunitas? Gelar turnamen malam ini juga.</h2>
                    <p class="mt-2 text-sm leading-relaxed text-charcoal-500">
                        Isi detail, bayar biaya platform, turnamen tayang setelah diverifikasi. Hadiah peserta dipegang escrow,
                        bukan rekening pribadi.
                    </p>
                    <div class="mt-5">
                        <a href="{{ route('paket-penyelenggara') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-terracotta px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                            Lihat Paket
                        </a>
                    </div>
                </div>
                <div class="rounded-xl bg-cream p-4 text-sm text-charcoal-500">
                    <ol class="space-y-2">
                        <li class="flex gap-2"><span class="font-mono font-bold text-terracotta">01</span> Isi detail turnamen</li>
                        <li class="flex gap-2"><span class="font-mono font-bold text-terracotta">02</span> Bayar biaya platform</li>
                        <li class="flex gap-2"><span class="font-mono font-bold text-terracotta">03</span> Turnamen tayang setelah diverifikasi</li>
                    </ol>
                </div>
            </div>
        </div>
    </section>

    <div class="h-8"></div>
@endsection

@push('scripts')
    <script>
        (function () {
            var grid = document.getElementById('semua-grid');
            if (!grid) return;

            var cards = Array.prototype.slice.call(grid.querySelectorAll('[data-tournament-card]'));
            var gameButtons = Array.prototype.slice.call(document.querySelectorAll('[data-game-filter]'));
            var empty = document.getElementById('empty-filter');

            var activeGame = 'all';

            var onClasses = ['border-terracotta', 'bg-terracotta', 'text-white'];
            var offClasses = ['border-black/10', 'bg-white', 'text-charcoal'];

            function setActive(buttons, target) {
                buttons.forEach(function (btn) {
                    if (btn === target) {
                        onClasses.forEach(function (c) { btn.classList.add(c); });
                        offClasses.forEach(function (c) { btn.classList.remove(c); });
                    } else {
                        onClasses.forEach(function (c) { btn.classList.remove(c); });
                        offClasses.forEach(function (c) { btn.classList.add(c); });
                    }
                });
            }

            function applyFilter() {
                var visible = 0;
                cards.forEach(function (card) {
                    var okGame = activeGame === 'all' || card.dataset.game === activeGame;
                    card.classList.toggle('hidden', !okGame);
                    if (okGame) visible++;
                });
                if (empty) empty.classList.toggle('hidden', visible !== 0);
            }

            gameButtons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeGame = btn.dataset.gameFilter;
                    setActive(gameButtons, btn);
                    applyFilter();
                });
            });
        })();
    </script>
@endpush