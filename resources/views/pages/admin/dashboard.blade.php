@extends('layouts.app')

@section('title', 'Dashboard Admin — ArenaHub')
@section('description', 'Verifikasi turnamen dan pantau kantong escrow.')

@section('content')
    @php
        $games = [
            'Mobile Legends' => ['short' => 'ML', 'accent' => '#C4453C'],
            'Valorant' => ['short' => 'VAL', 'accent' => '#6B8F71'],
            'eFootball' => ['short' => 'EFB', 'accent' => '#C99A3C'],
        ];
        $tournaments = $data['turnamen'] ?? [];
        $pending = count(array_filter($tournaments, fn ($t) => $t['status'] === 'menunggu_verifikasi'));
        $teams = array_sum(array_column($tournaments, 'participants'));
        $escrow = $data['saldo_escrow'] ?? 0;
        $filters = [
            'semua' => 'Semua',
            'menunggu_verifikasi' => 'Menunggu Verifikasi',
            'mencari_peserta' => 'Mencari Peserta',
            'berjalan' => 'Berjalan',
            'selesai' => 'Selesai',
        ];
    @endphp

    <div class="mx-auto max-w-6xl px-5 py-10 md:px-8 md:py-14">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Dashboard Admin</p>
                <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em] md:text-[2.2rem]">Verifikasi & escrow</h1>
                <p class="mt-2 text-[13px] text-arena-mute">{{ $pending }} menunggu verifikasi · {{ count($tournaments) }} turnamen terdaftar</p>
            </div>
        </div>

        <div class="mt-8"><x-dashboard-nav /></div>

        <div class="mt-6 grid gap-3.5 sm:grid-cols-3">
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total turnamen dikelola</p>
                <p class="money mt-2 text-[1.35rem] font-medium">{{ count($tournaments) }} turnamen</p>
            </div>
            <div class="rounded-xl border border-arena-line bg-white p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total tim pendaftar</p>
                <p class="money mt-2 text-[1.35rem] font-medium">{{ $teams }} tim</p>
            </div>
            <div class="rounded-xl border border-arena-sage/30 bg-arena-sage/10 p-5">
                <p class="font-mono text-[9.5px] uppercase tracking-[0.16em] text-arena-mute">Total dana escrow disimpan</p>
                <p class="money mt-2 text-[1.35rem] font-medium">Rp {{ number_format($escrow, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="mt-8 flex flex-wrap gap-2">
            @foreach($filters as $key => $label)
                <button type="button" data-admin-filter="{{ $key }}"
                    class="{{ $key === 'semua' ? 'rounded-full bg-arena-ink px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-cream' : 'rounded-full border border-arena-line bg-white px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-ink/60 transition-colors hover:border-arena-ink/25' }}">
                    {{ $label }}
                </button>
            @endforeach
        </div>

        <div class="mt-5 space-y-3">
            @forelse($tournaments as $t)
                @php
                    $game = $games[$t['game']] ?? ['short' => 'AH', 'accent' => '#7A7068'];
                @endphp
                <div data-admin-row data-status="{{ $t['status'] }}" class="rounded-xl border border-arena-line bg-white p-5">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div class="flex min-w-0 items-start gap-3.5">
                            <div class="grid h-12 w-12 shrink-0 place-items-center rounded-lg font-mono text-[11px] font-semibold"
                                style="background-color: {{ $game['accent'] }}14; color: {{ $game['accent'] }};">{{ $game['short'] }}</div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="text-[14.5px] font-medium">{{ $t['title'] }}</h2>
                                    <x-status-badge :status="$t['status']" />
                                </div>
                                <p class="mt-1 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
                                    ArenaHub · {{ ucfirst($t['package']) }} · {{ $t['participants'] }}/{{ $t['quota'] }} tim · {{ $t['created_at'] }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-4">
                            <div class="text-right">
                                <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Biaya platform</p>
                                <p class="money text-[13px] font-medium">Rp {{ number_format($t['platform_fee'], 0, ',', '.') }}</p>
                            </div>
                            @if($t['status'] === 'menunggu_verifikasi')
                                <form method="POST" action="{{ route('admin.verifikasi-turnamen', $t['id']) }}">
                                    @csrf
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-lg bg-arena-terra px-3.5 py-2 text-[12px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                                        <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                                        Verifikasi &amp; Terbitkan
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('detail-turnamen', $t['id']) }}" class="inline-flex rounded-lg border border-arena-line px-3.5 py-2 text-[12px] font-medium transition-colors hover:border-arena-ink/25">Lihat</a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center text-[13px] text-arena-mute">Tidak ada turnamen pada filter ini.</div>
            @endforelse
            <div id="admin-empty" class="hidden rounded-xl border border-dashed border-arena-line bg-white/60 p-10 text-center text-[13px] text-arena-mute">Tidak ada turnamen pada filter ini.</div>
        </div>

        <div class="mt-10 rounded-xl border border-arena-line bg-white p-5">
            <div class="flex flex-wrap items-end justify-between gap-3">
                <div>
                    <p class="eyebrow">Pencairan hadiah</p>
                    <p class="mt-1.5 text-[12px] text-arena-mute">Antrean: {{ $data['antrean_pencairan'] ?? 0 }} · bulan ini Rp {{ number_format($data['pencairan_bulan_ini'] ?? 0, 0, ',', '.') }}</p>
                </div>
                <p class="money text-[1.4rem] font-medium">Rp {{ number_format($data['komisi_platform'] ?? 0, 0, ',', '.') }}</p>
            </div>
            <div class="mt-4 space-y-2">
                @forelse($data['pencairan'] ?? [] as $p)
                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-arena-line px-4 py-3">
                        <div class="min-w-0">
                            <p class="truncate text-[12.5px] font-medium">{{ $p['turnamen'] }}</p>
                            <p class="truncate text-[11px] text-arena-mute">{{ $p['pemenang'] }} · {{ $p['tanggal'] }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="money text-[12.5px]">Rp {{ number_format($p['jumlah'], 0, ',', '.') }}</span>
                            @if($p['status'] !== 'Dibayar')
                                <form method="POST" action="{{ route('admin.cairkan-pencairan', $p['id']) }}">
                                    @csrf
                                    <button type="submit" class="rounded-lg bg-arena-ink px-3 py-1.5 text-[11.5px] font-medium text-arena-cream">Cairkan</button>
                                </form>
                            @else
                                <span class="rounded-full bg-arena-sage/10 px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.12em] text-[#42664A]">Dibayar</span>
                            @endif
                        </div>
                    </div>
                @empty
                    <p class="rounded-lg border border-dashed border-arena-line p-4 text-center text-[12px] text-arena-mute">Belum ada antrean pencairan.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var buttons = Array.prototype.slice.call(document.querySelectorAll('[data-admin-filter]'));
            var rows = Array.prototype.slice.call(document.querySelectorAll('[data-admin-row]'));
            var empty = document.getElementById('admin-empty');
            if (!buttons.length) return;

            function setActive(target) {
                buttons.forEach(function (btn) {
                    var active = btn === target;
                    btn.className = active
                        ? 'rounded-full bg-arena-ink px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-cream'
                        : 'rounded-full border border-arena-line bg-white px-3.5 py-1.5 font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-ink/60 transition-colors hover:border-arena-ink/25';
                });
            }

            buttons.forEach(function (btn) {
                btn.addEventListener('click', function () {
                    var filter = btn.dataset.adminFilter;
                    var visible = 0;
                    rows.forEach(function (row) {
                        var show = filter === 'semua' || row.dataset.status === filter;
                        row.classList.toggle('hidden', !show);
                        if (show) visible++;
                    });
                    if (empty) empty.classList.toggle('hidden', visible !== 0);
                    setActive(btn);
                });
            });
        })();
    </script>
@endpush
