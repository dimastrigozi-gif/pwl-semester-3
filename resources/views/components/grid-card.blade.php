@props(['t'])

@php
    $games = [
        'mlbb' => ['short' => 'ML', 'accent' => '#C4453C'],
        'valorant' => ['short' => 'VAL', 'accent' => '#6B8F71'],
        'efootball' => ['short' => 'EFB', 'accent' => '#C99A3C'],
    ];
    $game = $games[$t['game_id']] ?? $games['mlbb'];
    $packages = ['reguler' => 'Reguler', 'promosi' => 'Promosi', 'premium' => 'Premium'];
    $pkg = $packages[$t['package'] ?? 'reguler'] ?? 'Reguler';
    $filled = (int) ($t['participants'] ?? 0);
    $slots = (int) ($t['quota'] ?? 8);
    $link = ! empty($t['slug'])
        ? route('detail-turnamen.premium', ['slug' => $t['slug']])
        : route('detail-turnamen', $t['id']);
@endphp

<a href="{{ $link }}"
    class="group flex items-center gap-4 rounded-xl border border-arena-line bg-white p-4 transition-all duration-300 hover:-translate-y-0.5 hover:border-arena-ink/15 hover:shadow-[0_22px_44px_-32px_rgba(44,38,34,0.55)]">
    <div class="grid h-14 w-14 shrink-0 place-items-center rounded-lg font-mono text-[12px] font-semibold tracking-wide"
        style="background-color: {{ $game['accent'] }}14; color: {{ $game['accent'] }};">
        {{ $game['short'] }}
    </div>

    <div class="min-w-0 flex-1">
        <div class="flex items-center gap-2">
            <h3 class="truncate text-[14.5px] font-medium text-arena-ink">{{ $t['title'] }}</h3>
            <span class="shrink-0 rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide text-slate-700">{{ $pkg }}</span>
        </div>
        <p class="mt-1 truncate font-mono text-[10.5px] uppercase tracking-[0.1em] text-arena-mute">
            {{ $t['mode'] }} · {{ $filled }}/{{ $slots }} tim · {{ $t['date_label'] }}
        </p>
        <div class="mt-2">
            @if((int) ($t['prize_pool'] ?? 0) === 5000000)
                <span class="inline-flex items-center gap-1.5 rounded-full border border-red-200 bg-red-100 px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.12em] text-red-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-red-600"></span>
                    SISA 1 SLOT
                </span>
            @else
                <x-status-badge :status="$t['status']" />
            @endif
        </div>
    </div>

    <div class="hidden shrink-0 text-right sm:block">
        <p class="font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-mute">Pool prize</p>
        <p class="money text-[14px] font-medium">Rp {{ number_format($t['prize_pool'], 0, ',', '.') }}</p>
    </div>

    <svg class="h-4 w-4 shrink-0 text-arena-mute transition-all duration-300 group-hover:-translate-y-0.5 group-hover:translate-x-0.5 group-hover:text-arena-terra" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" />
    </svg>
</a>
