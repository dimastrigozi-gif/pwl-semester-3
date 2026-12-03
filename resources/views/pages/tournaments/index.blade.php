@extends('layouts.app')

@section('title', 'Daftar Turnamen — ArenaHub')
@section('description', 'Turnamen esports yang sedang mencari peserta. Daftarkan timmu dalam sekali klik.')

@section('content')
    @php
        $user = auth()->user() ?? session('user');
        $games = [
            'mlbb' => ['name' => 'Mobile Legends', 'short' => 'ML', 'accent' => '#C4453C'],
            'valorant' => ['name' => 'Valorant', 'short' => 'VAL', 'accent' => '#6B8F71'],
            'efootball' => ['name' => 'eFootball', 'short' => 'EFB', 'accent' => '#C99A3C'],
        ];
        $all = collect($spotlightTournaments)->merge($regularTournaments)
            ->reject(fn ($t) => ($t['status'] ?? '') === 'menunggu_verifikasi')
            ->unique('id')
            ->sortBy('sort_date')
            ->values();

        $statusFilters = [
            'all' => 'Semua',
            'open' => 'Buka Pendaftaran',
            'berjalan' => 'Live Now',
            'selesai' => 'Hall of Fame',
        ];
        $gameFilters = [
            'all' => 'Semua Game',
            'mlbb' => 'MLBB',
            'valorant' => 'Valorant',
            'efootball' => 'eFootball',
        ];
    @endphp

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14"
        x-data="{
            status: 'all',
            game: 'all',
            visibleCount: {{ $all->count() }},
            okStatus(s) {
                if (this.status === 'all') return true;
                if (this.status === 'open') return s === 'mencari_peserta' || s === 'upcoming';
                return s === this.status;
            },
            okGame(g) { return this.game === 'all' || g === this.game; },
            isVisible(s, g) { return this.okStatus(s) && this.okGame(g); },
            recount() {
                let n = 0;
                this.$root.querySelectorAll('[data-tcard]').forEach(el => {
                    if (el.style.display !== 'none') n++;
                });
                this.visibleCount = n;
            },
            setStatus(v) { this.status = v; this.$nextTick(() => this.recount()); },
            setGame(v) { this.game = v; this.$nextTick(() => this.recount()); }
        }">
        {{-- Safelist kelas dinamis agar tetap dihasilkan Tailwind --}}
        <span class="hidden bg-arena-ink text-arena-cream border-arena-ink border-arena-line bg-white text-arena-ink/70 hover:border-arena-ink/25 hover:text-arena-ink"></span>

        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Daftar Turnamen</p>
                <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">Turnamen yang mencari peserta</h1>
                <p class="mt-2 text-[13px] text-arena-mute">Pilih turnamen, daftarkan tim, dan biaya masuk otomatis ke escrow.</p>
            </div>
            @if($user)
                <a href="{{ route('peserta.dashboard') }}" class="inline-flex items-center gap-2 rounded-lg border border-arena-line bg-white px-4 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25">
                    Dashboard Peserta
                </a>
            @endif
        </div>

        @if(! $user)
            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 rounded-xl border border-arena-amber/30 bg-arena-amber/5 px-5 py-4">
                <p class="text-[12.5px] text-arena-ink/80">Masuk sebagai peserta untuk mendaftarkan tim dan memantau bracket.</p>
                <a href="{{ route('signin') }}" class="rounded-lg bg-arena-ink px-3.5 py-2 text-[12px] font-medium text-arena-cream">Masuk</a>
            </div>
        @endif

        {{-- BAR FILTER --}}
        <div class="mt-7 rounded-2xl border border-arena-line bg-white/70 p-4 backdrop-blur md:p-5">
            <div class="flex flex-col gap-4">
                <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-4">
                    <span class="shrink-0 font-mono text-[10px] uppercase tracking-[0.16em] text-arena-mute md:w-16">Status</span>
                    <div class="no-scrollbar -mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
                        @foreach($statusFilters as $key => $label)
                            <button type="button" @click="setStatus('{{ $key }}')"
                                class="shrink-0 rounded-full border px-3.5 py-1.5 text-[12px] font-medium transition-colors"
                                :class="status === '{{ $key }}'
                                    ? 'border-arena-ink bg-arena-ink text-arena-cream'
                                    : 'border-arena-line bg-white text-arena-ink/70 hover:border-arena-ink/25 hover:text-arena-ink'">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="flex flex-col gap-2 border-t border-arena-line/70 pt-4 md:flex-row md:items-center md:gap-4 md:border-t-0 md:pt-0">
                    <span class="shrink-0 font-mono text-[10px] uppercase tracking-[0.16em] text-arena-mute md:w-16">Game</span>
                    <div class="no-scrollbar -mx-1 flex gap-2 overflow-x-auto px-1 pb-1">
                        @foreach($gameFilters as $key => $label)
                            <button type="button" @click="setGame('{{ $key }}')"
                                class="shrink-0 rounded-full border px-3.5 py-1.5 text-[12px] font-medium transition-colors"
                                :class="game === '{{ $key }}'
                                    ? 'border-arena-ink bg-arena-ink text-arena-cream'
                                    : 'border-arena-line bg-white text-arena-ink/70 hover:border-arena-ink/25 hover:text-arena-ink'">
                                {{ $label }}
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="mt-4 flex items-center justify-between border-t border-arena-line/70 pt-3">
                <p class="text-[11.5px] text-arena-mute">
                    Menampilkan <span class="font-medium text-arena-ink" x-text="visibleCount"></span> dari {{ $all->count() }} turnamen
                </p>
                <button type="button" x-show="status !== 'all' || game !== 'all'" x-cloak
                    @click="status = 'all'; game = 'all'; $nextTick(() => recount())"
                    class="text-[11.5px] font-medium text-arena-terra transition-colors hover:text-[#AF3A32]">
                    Reset filter
                </button>
            </div>
        </div>

        <div class="mt-8 grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse($all as $t)
                @php
                    $game = $games[$t['game_id']] ?? $games['mlbb'];
                    $filled = (int) $t['participants'];
                    $slots = (int) $t['quota'];
                    $isOpen = in_array($t['status'], ['mencari_peserta', 'upcoming'], true) && $filled < $slots;
                @endphp
                <div data-tcard
                    x-show="isVisible('{{ $t['status'] }}', '{{ $t['game_id'] }}')"
                    class="flex flex-col rounded-xl border border-arena-line bg-white p-5 transition-all duration-300 hover:-translate-y-1 hover:border-arena-ink/15 hover:shadow-lg">
                    <div class="flex items-start justify-between gap-3">
                        <div class="grid h-11 w-11 place-items-center rounded-lg font-mono text-[10.5px] font-semibold"
                            style="background-color: {{ $game['accent'] }}14; color: {{ $game['accent'] }};">
                            {{ $game['short'] }}
                        </div>
                        <x-status-badge :status="$t['status']" />
                    </div>

                    <h2 class="mt-3.5 text-[14.5px] font-medium leading-snug">{{ $t['title'] }}</h2>
                    <p class="mt-1 text-[11.5px] text-arena-mute">{{ $game['name'] }} · {{ $t['mode'] }}</p>

                    <div class="mt-3.5 space-y-1.5 border-t border-arena-line pt-3.5 text-[11.5px] text-arena-mute">
                        <p class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" /></svg>
                                Slot terisi
                            </span>
                            <span class="font-medium text-arena-ink">{{ $filled }}/{{ $slots }} tim</span>
                        </p>
                        <p class="flex items-center justify-between gap-2">
                            <span class="inline-flex items-center gap-1.5">
                                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M8 2v4M16 2v4M3 10h18M5 4h14a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2Z" /></svg>
                                Mulai
                            </span>
                            <span class="font-medium text-arena-ink">{{ $t['date_label'] }}</span>
                        </p>
                        <p class="flex items-center justify-between gap-2">
                            <span>Biaya tiket</span>
                            <span class="money font-medium text-arena-ink">{{ $t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis' }}</span>
                        </p>
                        <p class="flex items-center justify-between gap-2">
                            <span>Pool prize</span>
                            <span class="money font-medium text-arena-ink">Rp {{ number_format($t['prize_pool'], 0, ',', '.') }}</span>
                        </p>
                    </div>

                    <div class="mt-4 flex items-center gap-2">
                        @if(! $isOpen)
                            <span class="flex-1 cursor-not-allowed rounded-lg bg-arena-ink/5 px-3.5 py-2.5 text-center text-[12.5px] font-medium text-arena-mute">Pendaftaran ditutup</span>
                        @elseif($user)
                            <a href="{{ route('pendaftaran', $t['id']) }}" class="flex-1 rounded-lg bg-arena-terra px-3.5 py-2.5 text-center text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]">Daftar</a>
                        @else
                            <a href="{{ route('signin') }}" class="flex-1 rounded-lg bg-arena-ink/10 px-3.5 py-2.5 text-center text-[12.5px] font-medium text-arena-mute">Masuk untuk daftar</a>
                        @endif
                        <a href="{{ route('detail-turnamen', $t['id']) }}" class="rounded-lg border border-arena-line px-3.5 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25">Detail</a>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center sm:col-span-2 lg:col-span-3">
                    <p class="text-[14px] font-medium">Belum ada turnamen yang membuka pendaftaran</p>
                    <p class="mt-1.5 text-[12.5px] text-arena-mute">Cek lagi nanti, atau pantau turnamen yang sedang berjalan di beranda.</p>
                </div>
            @endforelse

            <div x-show="visibleCount === 0" x-cloak
                class="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center sm:col-span-2 lg:col-span-3">
                <p class="text-[14px] font-medium">Tidak ada turnamen untuk filter ini</p>
                <p class="mt-1.5 text-[12.5px] text-arena-mute">Coba pilih status atau game lain.</p>
            </div>
        </div>
    </div>
@endsection
