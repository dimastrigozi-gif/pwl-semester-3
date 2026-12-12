@extends('layouts.app')

@section('title', 'Dashboard Penyelenggara — ArenaHub')
@section('description', 'Kelola turnamen, pantau kuota, dan acak bracket.')

@section('content')
    @php
        $turnamen = [
            [
                'id' => 7,
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'game' => 'Mobile Legends',
                'date' => '20 Des 2026',
                'status' => 'mencari_peserta',
                'participants' => 15,
                'quota' => 16,
                'package' => 'premium',
                'pool_prize' => 5000000,
            ],
            [
                'id' => 3,
                'slug' => 'ukm-rpb-cup-efootball',
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'game' => 'eFootball',
                'date' => '27 Des 2026',
                'status' => 'mencari_peserta',
                'participants' => 15,
                'quota' => 16,
                'package' => 'promosi',
                'pool_prize' => 1500000,
            ],
        ];

        $games = [
            'Mobile Legends' => ['short' => 'ML', 'accent' => '#C4453C'],
            'Valorant' => ['short' => 'VAL', 'accent' => '#6B8F71'],
            'eFootball' => ['short' => 'EFB', 'accent' => '#C99A3C'],
        ];
        $totalPrize = array_sum(array_column($turnamen, 'pool_prize'));
        $escrow = array_sum(array_map(fn ($t) => $t['status'] !== 'selesai' ? (int) $t['pool_prize'] : 0, $turnamen));
        $teams = array_sum(array_column($turnamen, 'participants'));
        $finished = array_values(array_filter($turnamen, fn ($t) => $t['status'] === 'selesai'));
        $authName = auth()->user()?->name ?? (session('user')['name'] ?? 'Penyelenggara');
        $firstName = explode(' ', trim($authName))[0];
    @endphp

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Dashboard Penyelenggara</p>
                <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">Halo, {{ $firstName }}</h1>
                <p class="mt-2 text-[13px] text-arena-mute">{{ count($turnamen) }} turnamen digelar · {{ $teams }} tim terdaftar</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('organizer.dashboard') }}" class="rounded-lg border border-arena-line bg-white px-4 py-2.5 text-[12.5px] font-medium transition-colors hover:border-arena-ink/25">Muat ulang</a>
                <a href="{{ route('organizer.buat-turnamen') }}" class="inline-flex items-center gap-2 rounded-lg bg-arena-terra px-4 py-2.5 text-[12.5px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                    Buat Turnamen
                </a>
            </div>
        </div>

        <div class="mt-8 grid gap-3.5 sm:grid-cols-3">
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total pool prize</p>
                <p class="money mt-2 text-[1.35rem] font-medium">Rp {{ number_format($totalPrize, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-arena-sage/30 bg-arena-sage/10 p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Dana di escrow</p>
                <p class="money mt-2 text-[1.35rem] font-medium">Rp {{ number_format($escrow, 0, ',', '.') }}</p>
            </div>
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Tim terdaftar</p>
                <p class="money mt-2 text-[1.35rem] font-medium">{{ $teams }} tim</p>
            </div>
        </div>

        <div class="mt-6 rounded-xl border border-arena-line bg-white p-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow">Pendapatan komisi</p>
                    <p class="mt-1.5 text-[12px] text-arena-mute">Komisi bersih dari turnamen yang sudah selesai.</p>
                </div>
                <p class="money text-[1.5rem] font-medium">Rp 0</p>
            </div>
            @if(count($finished) === 0)
                <p class="mt-4 border-t border-arena-line pt-4 text-[12px] text-arena-mute">Belum ada turnamen selesai. Komisi dicairkan setelah juara 1 ditetapkan.</p>
            @else
                <div class="mt-4 divide-y divide-arena-line border-t border-arena-line">
                    @foreach($finished as $t)
                        <div class="flex items-center justify-between gap-3 py-2.5">
                            <span class="truncate text-[12.5px]">{{ $t['title'] }}</span>
                            <span class="money shrink-0 text-[12.5px]">Rp {{ number_format($t['pool_prize'], 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-6"><x-dashboard-nav :exclude="['organizer.dashboard']" /></div>

        <div class="mt-8 space-y-3">
            @forelse($turnamen as $t)
                @php
                    $game = $games[$t['game']] ?? ['short' => 'AH', 'accent' => '#7A7068'];
                    $full = (int) $t['participants'] >= (int) $t['quota'];
                    $remaining = max(0, (int) $t['quota'] - (int) $t['participants']);
                    $detailUrl = ! empty($t['slug'])
                        ? route('detail-turnamen.premium', ['slug' => $t['slug']])
                        : route('detail-turnamen', $t['id']);
                @endphp
                <div class="rounded-xl border border-arena-line bg-white p-5 transition-colors hover:border-arena-ink/15">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3.5">
                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-lg font-mono text-[11px] font-semibold"
                                style="background-color: {{ $game['accent'] }}14; color: {{ $game['accent'] }};">{{ $game['short'] }}</div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-[14.5px] font-medium">{{ $t['title'] }}</h2>
                                    <span class="inline-flex items-center rounded bg-arena-sand px-2 py-0.5 font-mono text-[9px] uppercase tracking-[0.12em] text-arena-ink/60">{{ ucfirst($t['package']) }}</span>
                                    @if($remaining === 1)
                                        <span class="inline-flex items-center gap-1.5 bg-red-100 text-red-600 border border-red-200 px-2.5 py-1 rounded text-[10px] font-bold animate-pulse">
                                            <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                                            SISA 1 SLOT
                                        </span>
                                    @endif
                                </div>
                                <p class="mt-1 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
                                    {{ $t['game'] }} · {{ $t['participants'] }}/{{ $t['quota'] }} tim · {{ $t['date'] }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Pool prize</p>
                            <p class="money text-[14px] font-medium">Rp {{ number_format($t['pool_prize'], 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center gap-2 border-t border-arena-line pt-4">
                        <p class="mr-auto text-[12px] text-arena-mute">
                            {{ $remaining === 1 ? 'Mencari peserta. Menunggu 1 tim terakhir untuk memulai bracket.' : ($remaining > 0 ? "Mencari peserta. Menunggu {$remaining} tim lagi." : 'Kuota penuh. Bracket siap diacak.') }}
                        </p>

                        @if($t['status'] !== 'menunggu_verifikasi')
                            <a href="{{ route('organizer.bracket', $t['id']) }}" class="{{ $t['status'] === 'mencari_peserta' && $full ? 'inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-3.5 py-2 text-[12px] font-medium text-white transition-colors hover:bg-[#AF3A32]' : 'inline-flex items-center gap-1.5 rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25' }}">
                                {{ $t['status'] === 'mencari_peserta' && $full ? 'Acak Bracket & Mulai Turnamen' : 'Buka Bracket' }}
                            </a>
                        @endif

                        <a href="{{ $detailUrl }}" class="inline-flex items-center gap-1.5 rounded-lg px-3 py-2 text-[12px] font-medium text-arena-ink/70 transition-colors hover:bg-arena-cream hover:text-arena-ink">
                            Lihat Detail
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" /></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center">
                    <p class="text-[14px] font-medium">Belum ada turnamen yang dibuat</p>
                    <p class="mx-auto mt-1.5 max-w-sm text-[12.5px] leading-relaxed text-arena-mute">Mulai dari paket reguler gratis biaya promosi, atau pilih Promosi agar turnamen tampil di spotlight.</p>
                    <a href="{{ route('organizer.buat-turnamen') }}" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-arena-ink px-4 py-2.5 text-[12.5px] font-medium text-arena-cream">Buat Turnamen Baru</a>
                </div>
            @endforelse
        </div>
    </div>
@endsection
