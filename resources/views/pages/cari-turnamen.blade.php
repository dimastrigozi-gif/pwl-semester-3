@extends('layouts.app')

@section('title', 'Cari Turnamen - ArenaHub')

@php
    $activeTanggal = request('tanggal', 'all');
@endphp

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-8">
        <div class="mb-6">
            <h1 class="font-sora text-2xl font-extrabold md:text-3xl">Cari Turnamen</h1>
            <p class="mt-1 text-sm text-charcoal-500">Temukan turnamen Mobile Legends, Valorant, dan eFootball yang cocok buat timmu.</p>
        </div>

        {{-- Pencarian --}}
        <form method="GET" action="{{ route('cari-turnamen') }}" class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
            <div class="flex flex-col gap-3 md:flex-row">
                <div class="relative flex-1">
                    <span class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 text-charcoal-400">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </span>
                    <input type="text" name="q" value="{{ $q }}" placeholder="Ketik nama turnamen..."
                        class="w-full rounded-lg border border-black/10 bg-cream py-2.5 pl-10 pr-3 text-sm outline-none transition focus:border-terracotta">
                </div>

                @if($game)
                    <input type="hidden" name="game" value="{{ $game }}">
                @endif

                <button type="submit" class="rounded-lg bg-terracotta px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                    Cari
                </button>
            </div>
        </form>

        {{-- Filter game --}}
        <div class="mt-5 flex gap-2 overflow-x-auto pb-1 no-scrollbar">
            <a href="{{ route('cari-turnamen', ['q' => $q]) }}"
                class="shrink-0 rounded-lg border px-4 py-2 text-sm font-medium transition {{ $game === '' ? 'border-terracotta bg-terracotta text-white' : 'border-black/10 bg-white text-charcoal hover:border-terracotta/40' }}">
                Semua
            </a>
            @foreach($games as $g)
                <a href="{{ route('cari-turnamen', ['q' => $q, 'game' => $g['id']]) }}"
                    class="shrink-0 rounded-lg border px-4 py-2 text-sm font-medium transition {{ $game === $g['id'] ? 'border-terracotta bg-terracotta text-white' : 'border-black/10 bg-white text-charcoal hover:border-terracotta/40' }}">
                    {{ $g['name'] }}
                </a>
            @endforeach
        </div>

        {{-- Filter tanggal --}}
        <div class="mt-2 flex gap-2 overflow-x-auto pb-1 no-scrollbar">
            @foreach($dateStrip as $chip)
                <a href="{{ route('cari-turnamen', ['q' => $q, 'game' => $game, 'tanggal' => $chip['value']]) }}"
                    class="shrink-0 rounded-lg border px-3 py-1.5 text-xs font-medium transition {{ $activeTanggal === $chip['value'] ? 'border-charcoal bg-charcoal text-white' : 'border-black/10 bg-white text-charcoal-500 hover:border-charcoal/30' }}">
                    {{ $chip['label'] }}
                </a>
            @endforeach
        </div>

        <p class="mt-5 text-sm text-charcoal-500">
            Menampilkan <span class="font-semibold text-charcoal">{{ count($turnamen) }}</span> turnamen
            @if($q) untuk "<span class="font-semibold text-charcoal">{{ $q }}</span>" @endif
        </p>

        @if(count($turnamen) === 0)
            <div class="mt-4 rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-sora text-lg font-bold">Turnamen tidak ditemukan</p>
                <p class="mt-1 text-sm text-charcoal-500">Coba kata kunci atau filter game lain.</p>
                <a href="{{ route('cari-turnamen') }}" class="mt-4 inline-block rounded-lg bg-terracotta px-4 py-2 text-sm font-semibold text-white hover:bg-terracotta-700">
                    Reset Pencarian
                </a>
            </div>
        @else
            <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($turnamen as $t)
                    <x-tournament-card :t="$t" />
                @endforeach
            </div>
        @endif
    </div>
@endsection
