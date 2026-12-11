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

        $premiumCards = [
            [
                'id' => 7,
                'slug' => 'mlbb-16-team',
                'title' => 'MLBB Legends Cup — Premium 16 Team',
                'teams' => '16 TIM',
                'quota' => 16,
                'participants' => 12,
                'prize_pool' => 5000000,
                'price' => 500000,
                'package' => 'premium',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 20 Desember 2026',
                'time' => '19:00',
                'status' => 'upcoming',
                'description' => 'MLBB Legends Cup premium untuk 16 tim terbaik. Pertandingan online dengan bracket double elimination, upper dan lower bracket, serta hadiah dikunci di escrow ArenaHub.',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'prize_1' => 3000000,
                'prize_2' => 1500000,
                'prize_mvp' => 500000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/mlbb-16-team'),
            ],
            [
                'id' => 8,
                'slug' => 'mlbb-8-team',
                'title' => 'MLBB Legends Cup — Premium 8 Team',
                'teams' => '8 TIM',
                'quota' => 8,
                'participants' => 6,
                'prize_pool' => 3000000,
                'price' => 750000,
                'package' => 'premium',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Minggu, 21 Desember 2026',
                'time' => '20:00',
                'status' => 'upcoming',
                'description' => 'MLBB Legends Cup premium untuk 8 tim pilihan. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'banner_image' => asset('images/posters/poster2.jpg'),
                'prize_1' => 1800000,
                'prize_2' => 900000,
                'prize_mvp' => 300000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/mlbb-8-team'),
            ],
        ];

        $promosiCards = [
            [
                'id' => 3,
                'slug' => 'ukm-rpb-cup-efootball',
                'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL',
                'teams' => '16 TIM',
                'quota' => 16,
                'participants' => 8,
                'prize_pool' => 1500000,
                'price' => 150000,
                'package' => 'promosi',
                'game_id' => 'efootball',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 27 Desember 2026',
                'time' => '19:00',
                'status' => 'upcoming',
                'description' => 'Turnamen UKM RPB Cup eFootball untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
                'banner_image' => asset('images/posters/poster3.jpg'),
                'prize_1' => 900000,
                'prize_2' => 450000,
                'prize_mvp' => 150000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/ukm-rpb-cup-efootball'),
            ],
            [
                'id' => 1,
                'slug' => 'mlbb-poliwangi-cup',
                'title' => 'TURNAMEN MLBB POLIWANGI CUP',
                'teams' => '8 TIM',
                'quota' => 8,
                'participants' => 4,
                'prize_pool' => 1100000,
                'price' => 250000,
                'package' => 'promosi',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Minggu, 28 Desember 2026',
                'time' => '20:00',
                'status' => 'upcoming',
                'description' => 'Turnamen MLBB Poliwangi Cup untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'prize_1' => 660000,
                'prize_2' => 330000,
                'prize_mvp' => 110000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/mlbb-poliwangi-cup'),
            ],
        ];

        $regulerCards = [
            [
                'id' => 1,
                'slug' => 'reguler-16-team',
                'title' => 'Turnamen Reguler 16 Tim',
                'teams' => '16 TIM',
                'quota' => 16,
                'participants' => 10,
                'prize_pool' => 330000,
                'price' => 30000,
                'package' => 'reguler',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Sabtu, 3 Januari 2027',
                'time' => '19:00',
                'status' => 'upcoming',
                'description' => 'Turnamen reguler untuk 16 tim. Pertandingan online dengan bracket double elimination dan hadiah dikunci di escrow ArenaHub.',
                'banner_image' => asset('images/posters/poster1.jpg'),
                'prize_1' => 198000,
                'prize_2' => 99000,
                'prize_mvp' => 33000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/reguler-16-team'),
            ],
            [
                'id' => 3,
                'slug' => 'reguler-8-team',
                'title' => 'Turnamen Reguler 8 Tim',
                'teams' => '8 TIM',
                'quota' => 8,
                'participants' => 5,
                'prize_pool' => 250000,
                'price' => 50000,
                'package' => 'reguler',
                'game_id' => 'mlbb',
                'mode' => 'Online',
                'date_label' => 'Minggu, 4 Januari 2027',
                'time' => '20:00',
                'status' => 'upcoming',
                'description' => 'Turnamen reguler untuk 8 tim. Format online double elimination dengan hadiah yang dikunci aman di escrow ArenaHub sampai juara ditetapkan.',
                'banner_image' => asset('images/posters/poster2.jpg'),
                'prize_1' => 150000,
                'prize_2' => 75000,
                'prize_mvp' => 25000,
                'organizer_name' => 'ArenaHub',
                'url' => url('/turnamen/reguler-8-team'),
            ],
        ];

        $spotlightCards = [$premiumCards[0], $premiumCards[1], $promosiCards[0], $promosiCards[1]];
        $jadwalCards = [$premiumCards[0], $premiumCards[1], $promosiCards[0], $promosiCards[1], $regulerCards[0], $regulerCards[1]];
    @endphp

    <x-hero :stats="$stats" :posters="$heroPosters" :tournaments="$premiumCards" />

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
                @forelse($spotlightCards as $index => $t)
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
        </div>

        <div class="mt-7 grid gap-4 md:grid-cols-2">
            @foreach(array_slice($jadwalCards, 0, 6) as $t)
                <x-grid-card :t="$t" />
            @endforeach
        </div>
    </section>

    <x-feature-grid />
    <x-cta />
@endsection
