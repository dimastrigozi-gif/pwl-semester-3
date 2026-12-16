@extends('layouts.app')

@section('title', 'Pengaturan Akun - ArenaHub')

@php
    $roleLabels = ['super_admin' => 'Super Admin', 'peserta' => 'Peserta', 'organizer' => 'Penyelenggara'];
    $roles = $user['roles'] ?? (isset($user['role']) ? [$user['role']] : []);
@endphp

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="font-heading text-2xl font-extrabold md:text-3xl">Pengaturan Akun</h1>
        <p class="mt-1 text-sm text-arena-mute">Kelola profil dan akses dashboard kamu.</p>

        @if($user)
            <div class="mt-6 rounded-xl border border-arena-line bg-white p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <span class="grid h-14 w-14 place-items-center rounded-xl bg-arena-sage font-heading text-lg font-bold text-white">
                        {{ strtoupper(mb_substr($user['name'], 0, 2)) }}
                    </span>
                    <div>
                        <p class="font-heading text-lg font-bold">{{ $user['name'] }}</p>
                        <p class="text-sm text-arena-mute">{{ $user['email'] }}</p>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    @foreach($roles as $role)
                        <span class="rounded-md bg-arena-cream px-2.5 py-1 text-xs font-semibold text-arena-mute">
                            {{ $roleLabels[$role] ?? $role }}
                        </span>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-arena-line bg-white p-4 shadow-sm">
                    <p class="text-xs text-arena-mute">Status E-Wallet</p>
                    <p class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-[#42664A]">
                        <span class="h-1.5 w-1.5 rounded-full bg-arena-sage"></span> Terverifikasi
                    </p>
                    <p class="mt-2 text-xs text-arena-mute">Saldo hadiah: <span class="font-semibold text-arena-ink">Rp 350.000</span></p>
                </div>
                <div class="rounded-xl border border-arena-line bg-white p-4 shadow-sm">
                    <p class="text-xs text-arena-mute">Poin ArenaHub</p>
                    <p class="mt-1 font-heading text-xl font-extrabold">1.240</p>
                    <p class="mt-2 text-xs text-arena-mute">Level: <span class="font-semibold text-arena-ink">Silver</span></p>
                </div>
                <!-- Total Pendapatan Hadiah -->
                <div class="mt-4 rounded-2xl border border-amber-200/80 bg-gradient-to-br from-amber-50/80 via-white to-white p-4 text-left">
                    <div class="flex items-center justify-between gap-2">
                        <span class="inline-flex items-center gap-1.5 text-[10px] font-bold uppercase tracking-[0.14em] text-amber-700">
                            Total Pendapatan Hadiah
                        </span>
                        <span class="rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800">1x Juara</span>
                    </div>
                    <p class="mt-2 text-2xl font-extrabold tracking-tight text-[#18181B]">Rp 1.800.000</p>
                    <p class="mt-1 text-[11px] leading-relaxed text-slate-500">Akumulasi hadiah juara yang sudah kamu raih dari turnamen yang diikuti.</p>
                </div>

                <!-- Biodata Card -->
                <div id="biodata-card" class="mt-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">
                    <div class="flex items-center gap-2">
                        <div class="grid h-12 w-12 place-items-center rounded-xl bg-slate-100 text-sm font-bold text-slate-700">
                            {{ strtoupper(mb_substr($user['name'], 0, 1)) }}
                        </div>
                        <div>
                            <p class="font-medium text-slate-900">{{ $user['name'] }}</p>
                            <p class="text-xs text-slate-500">WolfBud · Kapten Nusantara Wolves</p>
                        </div>
                    </div>
                    
                    <div class="mt-3 space-y-2">
                        <!-- View mode -->
                        <div id="biodata-view" class="space-y-1">
                            <p class="text-sm text-slate-700">Nama lengkap: Budi Santoso</p>
                            <p class="text-sm text-slate-700">Username / nickname game: WolfBud</p>
                            <p class="text-sm text-slate-700">Email: budi.santoso@email.com</p>
                            <p class="text-sm text-slate-700">No. WhatsApp: 0812-8899-7788</p>
                            <p class="text-sm text-slate-700">ID Game: 21948 3317 (2284)</p>
                            <p class="text-sm text-slate-700">Kota domisili: Banyuwangi</p>
                        </div>
                        
                        <!-- Edit mode (hidden by default) -->
                        <div id="biodata-edit" class="space-y-1 hidden">
                            <input type="text" id="edit-nama" class="w-full px-3 py-2 rounded border border-slate-300 focus:border-[#DC2626] focus:outline-none" value="Budi Santoso">
                            <input type="text" id="edit-nickname" class="w-full px-3 py-2 rounded border border-slate-300 focus:border-[#DC2626] focus:outline-none" value="WolfBud">
                            <input type="email" id="edit-email" class="w-full px-3 py-2 rounded border border-slate-300 focus:border-[#DC2626] focus:outline-none" value="budi.santoso@email.com">
                            <input type="text" id="edit-phone" class="w-full px-3 py-2 rounded border border-slate-300 focus:border-[#DC2626] focus:outline-none" value="0812-8899-7788">
                            <input type="text" id="edit-game_id" class="w-full px-3 py-2 rounded border border-slate-300 focus:border-[#DC2626] focus:outline-none" value="21948 3317 (2284)">
                            <input type="text" id="edit-kota" class="w-full px-3 py-2 rounded border border-slate-300 focus:border-[#DC2626] focus:outline-none" value="Banyuwangi">
                            
                            <div class="flex justify-end space-x-2">
                                <button type="button" id="btn-simpan" class="bg-[#DC2626] text-white px-4 py-2 rounded text-sm font-semibold hover:bg-red-600">Simpan</button>
                                <button type="button" id="btn-batal" class="bg-slate-100 text-slate-700 px-4 py-2 rounded text-sm font-semibold hidden">Batal</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-arena-line bg-white p-5 shadow-sm">
                <p class="font-heading text-sm font-bold">Akses Dashboard</p>
                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-3">
                    @if(in_array('super_admin', $roles, true))
                        <a href="{{ route('admin.dashboard') }}" class="rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-arena-ink/30">Dashboard Admin</a>
                    @endif
                    @if(in_array('organizer', $roles, true))
                        <a href="{{ route('organizer.dashboard') }}" class="rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-arena-ink/30">Dashboard Penyelenggara</a>
                    @endif
                    @if(in_array('peserta', $roles, true))
                        <a href="{{ route('peserta.dashboard') }}" class="rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-arena-ink/30">Dashboard Peserta</a>
                    @endif
                </div>
                <a href="{{ route('turnamen-saya') }}" class="mt-2 block rounded-lg border border-arena-line bg-arena-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-arena-ink/30">Turnamen Saya</a>
            </div>
        @else
            <div class="mt-6 rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-heading text-lg font-bold">Kamu belum masuk</p>
                <p class="mt-1 text-sm text-arena-mute">Masuk untuk mengatur profil dan melihat dashboard.</p>
                <a href="{{ route('signin') }}" class="mt-4 inline-block rounded-lg bg-arena-terra px-4 py-2 text-sm font-semibold text-white hover:bg-[#AF3A32]">Masuk</a>
            </div>
        @endif
            <script>
                function toggleEditBiodata(active) {
                    const view = document.getElementById('biodata-view');
                    const edit = document.getElementById('biodata-edit');
                    const btnSimpan = document.getElementById('btn-simpan');
                    const btnBatal = document.getElementById('btn-batal');
                    
                    if (active) {
                        view.classList.add('hidden');
                        edit.classList.remove('hidden');
                        btnSimpan.classList.remove('hidden');
                        btnBatal.classList.remove('hidden');
                    } else {
                        view.classList.remove('hidden');
                        edit.classList.add('hidden');
                        btnSimpan.classList.add('hidden');
                        btnBatal.classList.add('hidden');
                    }
                }
                
                // Initialize: show view mode by default
                document.addEventListener('DOMContentLoaded', function() {
                    toggleEditBiodata(false);
                });
            </script>
    </div>
@endsection
