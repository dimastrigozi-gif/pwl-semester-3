@props(['exclude' => []])

@php
    $menu = collect([
        ['label' => 'Dashboard Peserta', 'note' => 'Turnamen yang kamu ikuti', 'route' => 'peserta.dashboard'],
        ['label' => 'Dashboard Penyelenggara', 'note' => 'Kelola turnamen & bracket', 'route' => 'organizer.dashboard'],
        ['label' => 'Gelar Turnamen', 'note' => 'Buat turnamen baru', 'route' => 'organizer.buat-turnamen'],
        ['label' => 'Daftar Turnamen', 'note' => 'Cari turnamen terbuka', 'route' => 'daftar-turnamen'],
    ])->reject(fn ($item) => in_array($item['route'], $exclude, true))->values()->all();

    $gridCols = count($menu) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-4';
@endphp

<div class="grid gap-2.5 sm:grid-cols-2 {{ $gridCols }}">
    @foreach($menu as $item)
        <a href="{{ route($item['route']) }}" class="group flex items-center gap-3 rounded-xl border border-arena-line bg-white px-4 py-3.5 transition-colors hover:border-arena-ink/25">
            <span class="grid h-9 w-9 shrink-0 place-items-center rounded-lg bg-arena-cream text-arena-ink/70 transition-colors group-hover:bg-arena-ink group-hover:text-arena-cream">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
            </span>
            <span class="min-w-0">
                <span class="block truncate text-[12.5px] font-medium">{{ $item['label'] }}</span>
                <span class="block truncate text-[10.5px] text-arena-mute">{{ $item['note'] }}</span>
            </span>
        </a>
    @endforeach
</div>
