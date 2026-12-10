@extends('layouts.app')

@section('title', 'ArenaHub - Turnamen esports yang dikelola rapi')
@section('description', 'Jelajahi turnamen Mobile Legends, Valorant, dan eFootball dari seluruh Indonesia. Gelar turnamen sendiri dengan escrow aman dan bracket otomatis.')

@section('content')
    @php
        $heroPosters = collect($spotlight)
            ->map(fn ($t) => $t['banner_image'] ?? null)
            ->filter()
            ->take(2)
            ->values()
            ->all();
    @endphp

    <x-hero :stats="$stats" :posters="$heroPosters" />

    {{-- Turnamen Paling Dicari --}}
    <section id="turnamen" class="scroll-mt-20 pt-8 pb-6 md:pt-10 md:pb-8">
        <div class="mx-auto max-w-6xl px-6 md:px-8 lg:px-10">
            <div class="flex items-end justify-between gap-4">
                <div>
                    <p class="eyebrow">Turnamen Paling Dicari</p>
                    <h2 class="mt-2 text-[1.75rem] font-semibold tracking-[-0.03em] md:text-[2rem]">Paling dicari pekan ini</h2>
                </div>
                <span class="hidden font-mono text-[10px] uppercase tracking-[0.16em] text-arena-mute md:block">Geser &rarr;</span>
            </div>

            <div class="mt-7 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @forelse($spotlight as $index => $t)
                    <x-poster-card :t="$t" :index="$index" />
                @empty
                    <p class="rounded-xl border border-dashed border-arena-line p-6 text-[12.5px] text-arena-mute">
                        Belum ada turnamen spotlight. Pilih paket Promosi atau Premium untuk tampil di sini.
                    </p>
                @endforelse
            </div>
        </div>
    </section>

    {{-- Semua Turnamen --}}
    <section class="mx-auto mt-5 max-w-6xl px-6 md:mt-6 md:px-8 lg:px-10">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <p class="eyebrow">Semua Turnamen</p>
                <h2 class="mt-2 text-[1.75rem] font-semibold tracking-[-0.03em] md:text-[2.1rem]">Jadwal yang sedang dibuka</h2>
            </div>
            <p class="max-w-xs text-[12.5px] leading-relaxed text-arena-mute">
                Setiap turnamen melewati verifikasi admin sebelum tayang. Pendaftaran dibuka sampai kuota tim penuh.
            </p>
        </div>

        <div class="mt-7 grid gap-4 md:grid-cols-2">
            @foreach(array_slice($turnamen, 0, 6) as $t)
                <x-grid-card :t="$t" />
            @endforeach
        </div>
    </section>

    <x-feature-grid />
    <x-cta />
@endsection
