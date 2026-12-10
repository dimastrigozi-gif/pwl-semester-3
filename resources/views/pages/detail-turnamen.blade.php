@extends('layouts.app')

@section('title', $t['title'] . ' — ArenaHub')
@section('description', 'Detail turnamen, pool prize, dan pendaftaran tim.')

@section('content')
    @php
        $user = auth()->user() ?? session('user');
        $games = [
            'mlbb' => ['name' => 'Mobile Legends', 'short' => 'ML', 'accent' => '#C4453C', 'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/985d8a2be27447c574983a15571bdb32_generated_image.png'],
            'valorant' => ['name' => 'Valorant', 'short' => 'VAL', 'accent' => '#6B8F71', 'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/6d7b182014adce83e60bccefa2c868ae_generated_image.png'],
            'efootball' => ['name' => 'eFootball', 'short' => 'EFB', 'accent' => '#C99A3C', 'poster' => 'https://media.base44.com/images/public/6b0c252fc58711ea8e86ffef/87a0ae8a27e1fe34e1e8fa3b81f09bdd_generated_image.png'],
        ];
        $game = $games[$t['game_id']] ?? $games['mlbb'];
        $packages = ['reguler' => 'Reguler', 'promosi' => 'Promosi', 'premium' => 'Premium'];
        $pkg = $packages[$t['package'] ?? 'reguler'] ?? 'Reguler';
        $image = ! empty($t['banner_image']) ? $t['banner_image'] : $game['poster'];
        $filled = (int) $t['participants'];
        $slots = (int) $t['quota'];
        $full = $filled >= $slots;
        $open = $t['status'] === 'mencari_peserta' && ! $full;
        $pool = (int) $t['prize_pool'];
        $prizeRows = [
            ['label' => 'Juara 1', 'amount' => (int) ($t['prize_1'] ?? round($pool * 0.5))],
            ['label' => 'Juara 2', 'amount' => (int) ($t['prize_2'] ?? round($pool * 0.3))],
            ['label' => 'MVP', 'amount' => (int) ($t['prize_mvp'] ?? $pool - round($pool * 0.5) - round($pool * 0.3))],
        ];
        $organizerName = $t['organizer_name'] ?? 'ArenaHub';
    @endphp

    <div class="mx-auto max-w-6xl px-5 py-8 md:px-8 md:py-12">
        <a href="{{ route('home') }}#turnamen" class="inline-flex items-center gap-1.5 text-[12px] text-arena-mute transition-colors hover:text-arena-ink">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M19 12H5m7 7-7-7 7-7" /></svg>
            Semua turnamen
        </a>

        <div class="mt-6 grid gap-8 lg:grid-cols-[340px_1fr]">
            <div class="lg:sticky lg:top-24 lg:h-fit">
                <div class="overflow-hidden rounded-xl border border-arena-line bg-white">
                    <div class="aspect-[3/4] w-full bg-arena-ink">
                        <img src="{{ $image }}" alt="{{ $t['title'] }}" class="h-full w-full object-cover"
                            onerror="this.onerror=null;this.src='{{ asset('images/posters/poster1.jpg') }}';">
                    </div>
                    <div class="p-5">
                        <p class="eyebrow">Pool prize</p>
                        <p class="money mt-1.5 text-[1.6rem] font-medium">Rp {{ number_format($pool, 0, ',', '.') }}</p>
                        <div class="mt-3 flex items-center gap-2 rounded-lg bg-arena-sage/10 px-3 py-2">
                            <svg class="h-4 w-4 shrink-0 text-arena-sage" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" /></svg>
                            <p class="text-[11px] leading-relaxed text-arena-ink/70">Ditahan di escrow sampai juara ditetapkan.</p>
                        </div>
                    </div>
                </div>
            </div>

            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-arena-sand px-2.5 py-1 font-mono text-[9.5px] uppercase tracking-[0.14em] text-arena-ink/60">Paket {{ $pkg }}</span>
                    <x-status-badge :status="$t['status']" />
                </div>

                <h1 class="mt-4 text-[2rem] font-semibold leading-tight tracking-[-0.035em] md:text-[2.5rem]">{{ $t['title'] }}</h1>
                <p class="mt-3 font-mono text-[11px] uppercase tracking-[0.12em] text-arena-mute">
                    {{ $game['name'] }} · {{ $t['mode'] }} · {{ $filled }}/{{ $slots }} tim · oleh {{ $organizerName }}
                </p>

                <div class="mt-6 grid gap-3 sm:grid-cols-2">
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 9H4.5a2.5 2.5 0 0 1 0-5H6M18 9h1.5a2.5 2.5 0 0 0 0-5H18M4 22h16M10 14.66V17c0 .55-.47.98-.97 1.21C7.85 18.75 7 20.24 7 22M14 14.66V17c0 .55.47.98.97 1.21C16.15 18.75 17 20.24 17 22M18 2H6v7a6 6 0 0 0 12 0V2Z" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Biaya pendaftaran</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium">{{ $t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis' }} / tim</p>
                    </div>
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" /><circle cx="12" cy="10" r="3" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Tanggal mulai</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium">{{ $t['date_label'] }}</p>
                    </div>
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Kuota tim</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium">{{ $filled }} dari {{ $slots }} tim</p>
                    </div>
                    <div class="rounded-xl border border-arena-line bg-white px-4 py-3.5">
                        <div class="flex items-center gap-1.5 text-arena-mute">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /></svg>
                            <span class="font-mono text-[9.5px] uppercase tracking-[0.14em]">Format</span>
                        </div>
                        <p class="mt-1.5 text-[13px] font-medium">Sistem gugur · upper & lower</p>
                    </div>
                </div>

                @if(! empty($t['description']))
                    <div class="mt-7">
                        <p class="eyebrow">Tentang turnamen</p>
                        <p class="mt-2.5 text-[13.5px] leading-relaxed text-arena-ink/75">{{ $t['description'] }}</p>
                    </div>
                @endif

                <div class="mt-7 rounded-xl border border-arena-line bg-white p-5">
                    <p class="eyebrow">Pembagian hadiah</p>
                    <div class="mt-4 space-y-3">
                        @foreach($prizeRows as $prize)
                            @php $share = $pool > 0 ? (int) round(($prize['amount'] / $pool) * 100) : 0; @endphp
                            <div>
                                <div class="flex items-baseline justify-between gap-4">
                                    <span class="text-[12.5px] text-arena-ink/75">{{ $prize['label'] }}</span>
                                    <span class="font-mono text-[10px] uppercase tracking-[0.12em] text-arena-mute">{{ $share }}%</span>
                                </div>
                                <div class="mt-1.5 flex items-center gap-3">
                                    <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-arena-sand">
                                        <div class="h-full rounded-full bg-arena-terra" style="width: {{ $share }}%"></div>
                                    </div>
                                    <span class="money w-24 text-right text-[12px]">Rp {{ number_format($prize['amount'], 0, ',', '.') }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                @if($t['status'] === 'berjalan')
                    <div class="mt-5 rounded-xl border border-arena-terra/25 bg-arena-terra/5 p-5">
                        <p class="eyebrow">Turnamen berjalan</p>
                        <p class="mt-2 text-[13px] text-arena-ink/80">Room ID dan password dibagikan penyelenggara di halaman bracket.</p>
                        <a href="{{ route('organizer.bracket', $t['id']) }}" class="mt-3 inline-flex rounded-lg bg-arena-ink px-4 py-2 text-[12px] font-medium text-arena-cream">Buka Bracket</a>
                    </div>
                @endif

                <div class="mt-7">
                    <div class="flex items-end justify-between">
                        <p class="eyebrow">Peserta terdaftar</p>
                        <span class="font-mono text-[10px] uppercase tracking-[0.14em] text-arena-mute">{{ $filled }}/{{ $slots }}</span>
                    </div>
                    @if(empty($participants))
                        <p class="mt-3 rounded-xl border border-dashed border-arena-line p-5 text-[12.5px] text-arena-mute">Belum ada tim terdaftar. Jadilah yang pertama.</p>
                    @else
                        <div class="mt-3 grid gap-2 sm:grid-cols-2">
                            @foreach($participants as $participant)
                                <div class="flex items-center gap-3 rounded-lg border border-arena-line bg-white px-3.5 py-2.5">
                                    <span class="grid h-7 w-7 place-items-center rounded-md bg-arena-cream font-mono text-[10.5px] text-arena-mute">{{ str_pad($participant['seed'], 2, '0', STR_PAD_LEFT) }}</span>
                                    <div class="min-w-0">
                                        <p class="truncate text-[12.5px] font-medium">{{ $participant['team_name'] }}</p>
                                        <p class="truncate text-[10.5px] text-arena-mute">Kapten {{ $participant['captain_name'] ?: '—' }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="mt-8 rounded-xl border border-arena-line bg-white p-6">
                    @if($open)
                        <a href="{{ route('organizer.buat-turnamen', ['paket' => 'premium']) }}"
                            class="mb-4 inline-flex w-full items-center justify-center gap-2 rounded-lg bg-arena-terra px-5 py-2.5 text-[13px] font-semibold text-white transition-colors hover:bg-[#AF3A32]">
                            Daftar Turnamen
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 12h14m-7-7 7 7-7 7" />
                            </svg>
                        </a>
                        @if($user)
                            <form method="POST" action="{{ route('pendaftaran.store', $t['id']) }}">
                                @csrf
                                <input type="hidden" name="game_id" value="{{ $t['game_id'] }}">
                                <p class="text-[15px] font-medium">Daftarkan tim kamu</p>
                                <p class="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">
                                    Biaya {{ $t['price'] > 0 ? 'Rp ' . number_format($t['price'], 0, ',', '.') : 'Gratis' }} per tim masuk ke kantong escrow dan dikembalikan 100% sebagai hadiah.
                                </p>
                                @if($errors->any())
                                    <p class="mt-2 text-[11.5px] text-arena-terra">{{ $errors->first() }}</p>
                                @endif
                                <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                    <div>
                                        <label for="team_name" class="text-[12px] font-medium">Nama tim</label>
                                        <input id="team_name" name="team_name" value="{{ old('team_name') }}" placeholder="Contoh: Garuda Esport" class="mt-1.5 h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none focus:border-arena-ink/30">
                                    </div>
                                    <div>
                                        <label for="captain_name" class="text-[12px] font-medium">Nama kapten</label>
                                        <input id="captain_name" name="captain_name" value="{{ old('captain_name', $user['name'] ?? '') }}" placeholder="Nama lengkap" class="mt-1.5 h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none focus:border-arena-ink/30">
                                    </div>
                                    <div class="sm:col-span-2">
                                        <label for="whatsapp" class="text-[12px] font-medium">Kontak (WhatsApp / e-wallet)</label>
                                        <input id="whatsapp" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="08xx atau email" class="mt-1.5 h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none focus:border-arena-ink/30">
                                    </div>
                                </div>
                                <button type="submit" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-arena-terra px-5 py-2.5 text-[13px] font-medium text-white transition-colors hover:bg-[#AF3A32]">
                                    Daftar &amp; Bayar ke Escrow
                                </button>
                            </form>
                        @else
                            <p class="text-[15px] font-medium">Masuk untuk mendaftarkan tim</p>
                            <p class="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">Biaya pendaftaran masuk ke escrow dan dikembalikan 100% sebagai hadiah.</p>
                            <a href="{{ route('signin') }}" class="mt-4 inline-flex rounded-lg bg-arena-ink px-5 py-2.5 text-[13px] font-medium text-arena-cream">Masuk</a>
                        @endif
                    @else
                        <div>
                            <p class="text-[14px] font-medium">{{ $full ? 'Kuota peserta penuh' : 'Pendaftaran belum dibuka' }}</p>
                            <p class="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute">
                                {{ $full ? 'Penyelenggara akan mengacak bracket dan memulai turnamen.' : 'Turnamen ini masih menunggu verifikasi admin sebelum pendaftaran dibuka.' }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
