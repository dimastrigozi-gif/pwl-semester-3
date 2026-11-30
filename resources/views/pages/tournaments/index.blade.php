@extends('layouts.app')

@section('title', 'Daftar Turnamen - ArenaHub')

@php
    $statusStyle = [
        'mencari_peserta' => 'bg-sage-50 text-sage-700',
        'berjalan' => 'bg-blue-50 text-blue-700',
        'selesai' => 'bg-charcoal/10 text-charcoal-500',
        'upcoming' => 'bg-cream text-charcoal-500',
    ];
    $gameMark = [
        'mlbb' => 'ML',
        'valorant' => 'VAL',
        'efootball' => 'EFO',
    ];
    $gameSoftBg = [
        'mlbb' => 'bg-terracotta-50',
        'valorant' => 'bg-charcoal/5',
        'efootball' => 'bg-sage-50',
    ];
    $gameSoftText = [
        'mlbb' => 'text-terracotta',
        'valorant' => 'text-charcoal-500',
        'efootball' => 'text-sage-700',
    ];
    $packageBadge = [
        'promosi' => 'PROMOSI',
        'premium' => 'PREMIUM',
    ];
@endphp

@section('content')
    <section class="bg-cream">
        <div class="mx-auto max-w-6xl px-4 py-10 md:py-14">
            <h1 class="font-sora text-3xl font-extrabold text-charcoal md:text-4xl">Daftar Turnamen</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-charcoal-500 md:text-base">
                Temukan turnamen Mobile Legends, Valorant, dan eFootball. Daftar sekarang, hadiah dikunci aman di escrow.
            </p>

            {{-- Filter game --}}
            <div class="mt-6 flex flex-wrap gap-2" id="tournaments-game-filter">
                <button type="button" data-game-filter="all"
                    class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $game === 'all' ? 'border-terracotta bg-terracotta text-white' : 'border-black/10 bg-white text-charcoal hover:border-terracotta/40' }}">
                    Semua Game
                </button>
                @foreach($games as $g)
                    <button type="button" data-game-filter="{{ $g['id'] }}"
                        class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ $game === $g['id'] ? 'border-terracotta bg-terracotta text-white' : 'border-black/10 bg-white text-charcoal hover:border-terracotta/40' }}">
                        {{ $g['name'] }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Spotlight: paket promosi & premium --}}
    <section class="mx-auto max-w-6xl px-4 pt-12">
        <div class="mb-6">
            <h2 class="font-sora text-2xl font-extrabold text-charcoal md:text-3xl">Spotlight</h2>
            <p class="mt-1 text-sm text-charcoal-500">Paket Promosi &amp; Premium. Hadiah besar untuk tim terbaik.</p>
        </div>

        @if(count($spotlightTournaments) > 0)
            <div id="spotlight-grid" class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($spotlightTournaments as $t)
                    <div data-game="{{ $t['game_id'] }}" data-section="spotlight" class="group flex flex-col overflow-hidden rounded-2xl bg-charcoal shadow-xl">
                        <div class="relative overflow-hidden">
                            @if(!empty($t['banner_image']))
                                <img src="{{ $t['banner_image'] }}" alt="{{ $t['title'] }}" class="aspect-[3/4] w-full object-cover object-top transition duration-300 group-hover:scale-105">
                            @else
                                <div class="aspect-[3/4] w-full bg-gradient-to-br from-[#C4453C] to-[#7A2A24]"></div>
                            @endif
                            <span class="absolute left-3 top-3 rounded-md bg-terracotta px-2.5 py-1 text-[10px] font-bold uppercase tracking-wide text-white shadow-lg">
                                {{ $packageBadge[$t['package']] ?? 'PROMOSI' }}
                            </span>
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <p class="text-[11px] font-semibold uppercase tracking-wide text-cream/60">{{ $t['game'] }}</p>
                            <h3 class="mt-1 font-sora text-lg font-bold text-white">{{ $t['title'] }}</h3>
                            <p class="mt-1 text-xs text-cream/60">{{ $t['game'] }} • Slot {{ $t['quota'] }} Tim</p>

                            <div class="mt-4 flex items-center justify-between gap-3 border-t border-white/10 pt-4">
                                <div>
                                    <p class="text-[10px] font-semibold uppercase tracking-wide text-cream/50">Pool Prize</p>
                                    <p class="mt-0.5 font-sora text-xl font-extrabold text-white">Rp {{ number_format($t['prize_pool'], 0, ',', '.') }}</p>
                                </div>
                                <a href="{{ route('detail-turnamen', $t['id']) }}" class="inline-flex items-center justify-center rounded-lg bg-white px-4 py-2 text-sm font-semibold text-charcoal transition group-hover:bg-cream">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div id="spotlight-empty" class="hidden rounded-xl border border-dashed border-black/15 bg-white p-10 text-center text-sm text-charcoal-400">
                Belum ada paket spotlight untuk game ini.
            </div>
        @else
            <div class="rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-sora text-lg font-bold text-charcoal">Belum ada turnamen spotlight</p>
                <p class="mt-1 text-sm text-charcoal-500">Paket Promosi &amp; Premium belum tersedia untuk saat ini.</p>
            </div>
        @endif
    </section>

    {{-- Jadwal yang sedang dibuka --}}
    <section class="mx-auto max-w-6xl px-4 pb-16 pt-12">
        <div class="mb-6">
            <h2 class="font-sora text-2xl font-extrabold text-charcoal md:text-3xl">Jadwal yang Sedang Dibuka</h2>
            <p class="mt-1 text-sm text-charcoal-500">Setiap turnamen melewati verifikasi admin sebelum tayang. Pendaftaran dibuka sampai kuota tim penuh.</p>
        </div>

        @if(count($regularTournaments) > 0)
            <div id="jadwal-list" class="grid grid-cols-1 gap-5 md:grid-cols-2">
                @foreach($regularTournaments as $t)
                    <div data-game="{{ $t['game_id'] }}" data-section="jadwal" class="flex items-start gap-4 rounded-xl border border-[#E8E0D6] bg-white p-5 shadow-sm">
                        <span class="grid h-12 w-12 shrink-0 place-items-center rounded-lg {{ $gameSoftBg[$t['game_id']] ?? 'bg-cream' }} font-sora text-sm font-extrabold {{ $gameSoftText[$t['game_id']] ?? 'text-charcoal' }}">
                            {{ $gameMark[$t['game_id']] ?? strtoupper(substr($t['game'], 0, 3)) }}
                        </span>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <h3 class="font-sora text-base font-bold text-charcoal">{{ $t['title'] }}</h3>
                                <span class="rounded-md px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide {{ $statusStyle[$t['status']] ?? $statusStyle['upcoming'] }}">
                                    {{ $t['status_label'] }}
                                </span>
                            </div>
                            <p class="mt-1 text-xs text-charcoal-500">
                                Slot {{ $t['quota'] }} Tim • Terisi {{ $t['participants'] }}/{{ $t['quota'] }} • {{ $t['date_label'] }} {{ $t['time'] }} WIB
                            </p>
                        </div>

                        <div class="flex items-center justify-between gap-3 sm:flex-col sm:items-end">
                            <div class="text-left sm:text-right">
                                <p class="text-[10px] font-semibold uppercase tracking-wide text-charcoal-400">Pool Prize</p>
                                <p class="mt-0.5 font-mono text-base font-bold text-charcoal">Rp {{ number_format($t['prize_pool'], 0, ',', '.') }}</p>
                            </div>
                            <a href="{{ route('detail-turnamen', $t['id']) }}" class="grid h-9 w-9 shrink-0 place-items-center rounded-lg border border-black/10 text-charcoal-500 transition hover:border-terracotta hover:text-terracotta" aria-label="Lihat detail turnamen">
                                ↗
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
            <div id="jadwal-empty" class="hidden rounded-xl border border-dashed border-black/15 bg-white p-10 text-center text-sm text-charcoal-400">
                Belum ada turnamen untuk game ini.
            </div>
        @else
            <div class="rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-sora text-lg font-bold text-charcoal">Belum ada turnamen</p>
                <p class="mt-1 text-sm text-charcoal-500">Jadwal turnamen belum tersedia untuk saat ini.</p>
            </div>
        @endif
    </section>
@endsection

@push('scripts')
    <script>
        (function () {
            var grids = [
                { id: 'spotlight-grid', empty: 'spotlight-empty' },
                { id: 'jadwal-list', empty: 'jadwal-empty' },
            ];

            var filters = Array.prototype.slice.call(document.querySelectorAll('[data-game-filter]'));
            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-game]'));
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
                grids.forEach(function (grid) {
                    var container = document.getElementById(grid.id);
                    var empty = document.getElementById(grid.empty);
                    if (!container || !empty) return;

                    var visible = 0;
                    var containerCards = Array.prototype.slice.call(container.querySelectorAll('[data-game]'));

                    containerCards.forEach(function (card) {
                        var okGame = activeGame === 'all' || card.getAttribute('data-game') === activeGame;
                        card.classList.toggle('hidden', !okGame);
                        if (okGame) visible++;
                    });

                    empty.classList.toggle('hidden', visible !== 0);
                });
            }

            filters.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    activeGame = btn.getAttribute('data-game-filter');
                    setActive(filters, btn);
                    applyFilter();
                });
            });
        })();
    </script>
@endpush
