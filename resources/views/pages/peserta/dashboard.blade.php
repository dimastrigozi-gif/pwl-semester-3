@extends('layouts.app')

@section('title', 'Dashboard Peserta - ArenaHub')

@section('content')
    <div class="mx-auto max-w-6xl px-4 py-10">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-sm font-medium text-terracotta">Dashboard Peserta</p>
                <h1 class="mt-1 font-sora text-2xl font-extrabold md:text-3xl">Halo, {{ $data['profil']['nama'] }}</h1>
                <p class="mt-1 text-sm text-charcoal-500">Pantau turnamen, saldo e-wallet, dan riwayat kemenanganmu.</p>
            </div>
            <a href="{{ route('cari-turnamen') }}" class="inline-flex items-center justify-center gap-2 rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white hover:bg-terracotta-700">
                Cari Turnamen
            </a>
        </div>

        {{-- Ringkasan --}}
        <div class="mt-6 grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-3">
                    <span class="grid h-11 w-11 place-items-center rounded-xl bg-sage font-sora text-sm font-bold text-white">
                        {{ strtoupper(mb_substr($data['profil']['nama'], 0, 2)) }}
                    </span>
                    <div>
                        <p class="font-sora text-sm font-bold">{{ $data['profil']['nama'] }}</p>
                        <p class="text-xs text-charcoal-400">{{ $data['profil']['email'] }}</p>
                    </div>
                </div>
                <div class="mt-4 flex items-center justify-between rounded-lg bg-cream px-3 py-2 text-xs">
                    <span class="text-charcoal-500">Level</span>
                    <span class="font-semibold">{{ $data['profil']['level'] }}</span>
                </div>
                <div class="mt-2 flex items-center justify-between rounded-lg bg-cream px-3 py-2 text-xs">
                    <span class="text-charcoal-500">Poin</span>
                    <span class="font-semibold">{{ number_format($data['profil']['poin'], 0, ',', '.') }}</span>
                </div>
            </div>

            <div class="rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <p class="text-xs uppercase tracking-wide text-charcoal-400">Status E-Wallet</p>
                <p class="mt-2 inline-flex items-center gap-1.5 rounded-md bg-sage-50 px-2 py-1 text-xs font-semibold text-sage-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-sage"></span> {{ $data['ewallet']['status'] }}
                </p>
                <p class="mt-3 text-xs text-charcoal-400">{{ $data['ewallet']['provider'] }} &middot; {{ $data['ewallet']['nomor'] }}</p>
                <div class="mt-3 rounded-lg bg-cream px-3 py-2.5">
                    <p class="text-[11px] text-charcoal-400">Saldo hadiah</p>
                    <p class="font-sora text-xl font-extrabold text-terracotta">Rp {{ number_format($data['ewallet']['saldo'], 0, ',', '.') }}</p>
                </div>
            </div>

            <div class="rounded-xl bg-charcoal p-5 text-cream shadow-sm">
                <p class="text-xs uppercase tracking-wide text-cream/60">Total Turnamen Diikuti</p>
                <p class="mt-2 font-sora text-3xl font-extrabold text-white">{{ count($data['turnamen']) }}</p>
                <p class="mt-2 text-xs text-cream/70">Terus ikut biar naik level.</p>
                <a href="{{ route('turnamen-saya') }}" class="mt-4 inline-block rounded-lg border border-white/25 px-3 py-2 text-xs font-semibold text-white transition hover:bg-white/10">
                    Lihat Turnamen Saya
                </a>
            </div>
        </div>

        <div class="mt-8 grid grid-cols-1 gap-6 lg:grid-cols-2">
            {{-- Turnamen diikuti --}}
            <div>
                <h2 class="mb-4 font-sora text-xl font-bold">Turnamen Diikuti</h2>
                <div class="space-y-3">
                    @foreach($data['turnamen'] as $t)
                        <div class="flex items-center justify-between gap-3 rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                            <div>
                                <span class="rounded-md bg-cream px-2 py-0.5 text-[11px] font-semibold text-charcoal-500">{{ $t['game'] }}</span>
                                <p class="mt-2 font-sora text-sm font-bold">{{ $t['title'] }}</p>
                                <p class="mt-0.5 text-xs text-charcoal-400">{{ $t['date'] }}</p>
                            </div>
                            <span class="shrink-0 rounded-md px-2 py-1 text-[11px] font-semibold
                                {{ $t['status'] === 'Selesai' ? 'bg-sage-50 text-sage-700' : ($t['status'] === 'Terdaftar' ? 'bg-terracotta-50 text-terracotta' : 'bg-charcoal/5 text-charcoal-500') }}">
                                {{ $t['status'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Riwayat menang --}}
            <div>
                <h2 class="mb-4 font-sora text-xl font-bold">Riwayat Menang</h2>
                <div class="overflow-hidden rounded-xl border border-black/5 bg-white shadow-sm">
                    <div class="divide-y divide-black/5">
                        @foreach($data['riwayat'] as $r)
                            <div class="flex items-center justify-between gap-3 p-4">
                                <div>
                                    <p class="font-sora text-sm font-bold">{{ $r['turnamen'] }}</p>
                                    <p class="mt-0.5 text-xs text-charcoal-400">{{ $r['juara'] }} &middot; {{ $r['tanggal'] }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm font-semibold text-sage-700">Rp {{ number_format($r['hadiah'], 0, ',', '.') }}</p>
                                    <p class="text-[11px] text-charcoal-400">{{ $r['status'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
