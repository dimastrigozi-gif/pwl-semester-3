@extends('layouts.app')

@section('title', 'Daftar — ArenaHub')

@section('content')
    <div class="mx-auto max-w-md px-5 py-12 md:py-16">
        <div class="text-center">
            <p class="eyebrow">Daftar</p>
            <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em]">Buat Akun</h1>
            <p class="mt-2 text-[13px] text-arena-mute">Satu akun untuk ikut turnamen sekaligus bikin event.</p>
        </div>

        <form method="POST" action="{{ route('signup') }}" class="mt-6 space-y-4 rounded-xl border border-arena-line bg-white p-6">
            @csrf

            @if($errors->any())
                <div class="rounded-lg border border-arena-terra/30 bg-arena-terra/5 px-3 py-2 text-[12.5px] text-[#9C322B]">{{ $errors->first() }}</div>
            @endif

            @php
                $inputClass = 'h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none transition focus:border-arena-ink/30';
                $labelClass = 'mb-1.5 block text-[12px] font-medium';
            @endphp

            <div>
                <label class="{{ $labelClass }}">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap" class="{{ $inputClass }}">
            </div>

            <div>
                <label class="{{ $labelClass }}">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required placeholder="username" class="{{ $inputClass }}">
            </div>

            <div>
                <label class="{{ $labelClass }}">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@arenahub.id" class="{{ $inputClass }}">
            </div>

            <div>
                <label class="{{ $labelClass }}">Password</label>
                <input type="password" name="password" required placeholder="password" class="{{ $inputClass }}">
            </div>

            <div>
                <label class="{{ $labelClass }}">Daftar Sebagai</label>
                <select name="role" class="{{ $inputClass }}">
                    <option value="peserta" {{ old('role') === 'peserta' ? 'selected' : '' }}>Peserta</option>
                    <option value="organizer" {{ old('role') === 'organizer' ? 'selected' : '' }}>Penyelenggara</option>
                </select>
                <p class="mt-1.5 text-[11px] text-arena-mute">Akun tetap bisa dipakai sebagai peserta maupun penyelenggara.</p>
            </div>

            <button type="submit" class="w-full rounded-lg bg-arena-ink px-4 py-2.5 text-[13px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90">
                Daftar
            </button>

            <p class="text-center text-[12.5px] text-arena-mute">
                Sudah punya akun? <a href="{{ route('signin') }}" class="font-medium text-arena-terra hover:underline">Masuk</a>
            </p>
        </form>
    </div>
@endsection
