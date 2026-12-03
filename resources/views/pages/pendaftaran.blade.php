@extends('layouts.app')

@section('title', 'Pendaftaran - ArenaHub')

@section('content')
    <div class="mx-auto max-w-2xl px-4 py-10">
        <a href="{{ route('detail-turnamen', $t['id']) }}" class="inline-flex items-center gap-1.5 text-sm text-arena-mute hover:text-arena-terra">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18" />
            </svg>
            Kembali ke detail
        </a>

        <div class="mt-4">
            <h1 class="font-heading text-2xl font-extrabold">Pendaftaran Turnamen</h1>
            <p class="mt-1 text-sm text-arena-mute">{{ $t['title'] }}</p>
        </div>

        <div class="mt-5 flex flex-wrap items-center gap-4 rounded-xl border border-arena-line bg-white p-4 shadow-sm">
            <div class="flex items-center gap-2 rounded-lg bg-arena-sage/10 px-3 py-2 text-xs font-semibold text-[#42664A]">
                <span class="h-1.5 w-1.5 rounded-full bg-arena-sage"></span> Online Only
            </div>
            <div class="text-sm">
                <p class="text-arena-mute">Jadwal</p>
                <p class="font-semibold">{{ $t['date_label'] }} &middot; {{ $t['time'] }} WIB</p>
            </div>
            <div class="text-sm">
                <p class="text-arena-mute">Biaya</p>
                <p class="font-mono font-semibold">{{ $t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis' }}</p>
            </div>
            <div class="text-sm">
                <p class="text-arena-mute">Slot</p>
                <p class="font-semibold">{{ $t['participants'] }}/{{ $t['quota'] }}</p>
            </div>
        </div>

        @if(session('error'))
            <div class="mt-4 rounded-lg bg-arena-terra/5 px-3 py-2 text-sm text-arena-terra">{{ session('error') }}</div>
        @endif

        @guest
            <div class="mt-4 rounded-lg bg-amber-50 px-3 py-2 text-sm text-amber-700">
                Kamu harus <a href="{{ route('signin') }}" class="font-semibold underline">masuk</a> sebelum mendaftar turnamen.
            </div>
        @endguest

        <form method="POST" action="{{ route('pendaftaran.store', $t['id']) }}" class="mt-5 space-y-4 rounded-xl border border-arena-line bg-white p-5 shadow-sm">
            @csrf

            @if($errors->any())
                <div class="rounded-lg bg-arena-terra/5 px-3 py-2 text-sm text-arena-terra">{{ $errors->first() }}</div>
            @endif

            <div>
                <label class="mb-1 block text-sm font-semibold">Nama Tim</label>
                <input type="text" name="team_name" value="{{ old('team_name') }}" required placeholder="Isi nama tim..."
                    class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Nama Captain</label>
                <input type="text" name="captain_name" value="{{ old('captain_name') }}" required placeholder="Isi nama captain..."
                    class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Game ID</label>
                <input type="text" name="game_id" value="{{ old('game_id') }}" required placeholder="Isi game id..."
                    class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Nomor WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp') }}" required placeholder="08xxxxxxxxxx"
                    class="w-full rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm outline-none transition focus:border-arena-ink/30">
            </div>

            <div class="flex items-start gap-2 rounded-lg bg-arena-sage/10 px-3 py-2.5 text-xs leading-relaxed text-[#42664A]">
                <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                </svg>
                Biaya pendaftaran masuk ke wadah escrow dan dikembalikan penuh jika turnamen dibatalkan.
            </div>

            <button type="submit" @guest disabled @endguest
                class="w-full rounded-lg bg-arena-terra px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#AF3A32] disabled:cursor-not-allowed disabled:opacity-50">
                Lanjut ke Pembayaran
            </button>
        </form>
    </div>
@endsection
