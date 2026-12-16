@extends('layouts.app')

@section('title', 'Pembayaran - ArenaHub')

@section('content')
    <div class="mx-auto max-w-lg px-4 py-10">
        <h1 class="font-heading text-2xl font-extrabold">Pembayaran</h1>
        <p class="mt-1 text-sm text-arena-mute">Selesaikan pembayaran untuk mengunci slot timmu.</p>

        @if(session('success'))
            <div class="mt-4 rounded-lg bg-arena-sage/10 px-3 py-2 text-sm text-[#42664A]">{{ session('success') }}</div>
        @endif

        @if(! $registration)
            <div class="mt-5 rounded-xl border border-dashed border-black/15 bg-white p-8 text-center shadow-sm">
                <p class="font-heading text-lg font-bold">Belum ada pendaftaran</p>
                <p class="mt-1 text-sm text-arena-mute">Daftarkan tim terlebih dahulu sebelum melakukan pembayaran.</p>
                <a href="{{ route('pendaftaran', $t['id']) }}" class="mt-4 inline-block rounded-lg bg-arena-terra px-4 py-2 text-sm font-semibold text-white hover:bg-[#AF3A32]">
                    Daftar Tim
                </a>
            </div>
        @else
            <div class="mt-5 rounded-xl border border-arena-line bg-white p-5 shadow-sm">
                <div class="flex items-center justify-between border-b border-arena-line pb-3">
                    <div>
                        <p class="text-xs text-arena-mute">Turnamen</p>
                        <p class="font-heading text-sm font-bold">{{ $t['title'] }}</p>
                        <p class="mt-0.5 text-xs text-arena-mute">Tim: {{ $registration->team_name }}</p>
                    </div>
                    <span class="rounded-md bg-arena-terra/5 px-2 py-1 text-[11px] font-semibold text-arena-terra">Online Only</span>
                </div>

                <div class="mt-3 space-y-2 text-sm">
                    <div class="flex items-center justify-between">
                        <span class="text-arena-mute">Biaya pendaftaran</span>
                        <span class="font-mono font-semibold">Rp {{ number_format($registration->amount, 0, ',', '.') }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="text-arena-mute">Biaya layanan</span>
                        <span class="font-mono font-semibold">Rp 2.500</span>
                    </div>
                    <div class="flex items-center justify-between border-t border-arena-line pt-2">
                        <span class="font-semibold">Total</span>
                        <span class="font-mono text-lg font-extrabold text-arena-terra">Rp {{ number_format($registration->amount + 2500, 0, ',', '.') }}</span>
                    </div>
                </div>

                <form method="POST" action="{{ route('pembayaran.proses', $t['id']) }}">
                    @csrf
                    <input type="hidden" name="registration_id" value="{{ $registration->id }}">

                    <p class="mt-4 text-xs font-semibold uppercase tracking-wide text-arena-mute">Metode Pembayaran</p>
                    <div class="mt-2 space-y-2">
                        @foreach(['QRIS', 'OVO / Dana', 'Transfer Bank'] as $i => $metode)
                            <label class="flex cursor-pointer items-center justify-between rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-sm hover:border-arena-ink/30">
                                <span class="font-medium">{{ $metode }}</span>
                                <input type="radio" name="metode" value="{{ $metode }}" class="accent-[#C4453C]" {{ $i === 0 ? 'checked' : '' }}>
                            </label>
                        @endforeach
                    </div>

                    <div class="mt-4 flex items-start gap-2 rounded-lg bg-arena-sage/10 px-3 py-2.5 text-xs leading-relaxed text-[#42664A]">
                        <svg class="mt-0.5 h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75m-3-7.036A11.959 11.959 0 0 1 3.598 6 11.99 11.99 0 0 0 3 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285Z" />
                        </svg>
                        Dana ditahan di escrow ArenaHub dan baru diteruskan ke pemenang setelah turnamen selesai.
                    </div>

                    <button type="submit" class="mt-4 w-full rounded-lg bg-arena-terra px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#AF3A32]">
                        Bayar Sekarang
                    </button>
                </form>

                <p class="mt-2 text-center text-xs text-arena-mute">Simulasi pembayaran internal. Belum terhubung payment gateway.</p>
            </div>
        @endif
    </div>
@endsection
