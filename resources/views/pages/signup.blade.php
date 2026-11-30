@extends('layouts.app')

@section('title', 'Daftar - ArenaHub')

@section('content')
    <div class="mx-auto max-w-md px-4 py-12">
        <div class="text-center">
            <h1 class="font-sora text-2xl font-extrabold">Buat Akun</h1>
            <p class="mt-1 text-sm text-charcoal-500">Satu akun untuk ikut turnamen sekaligus bikin event.</p>
        </div>

        <form method="POST" action="{{ route('signup') }}" class="mt-6 space-y-4 rounded-xl border border-black/5 bg-white p-5 shadow-sm">
            @csrf

            @if($errors->any())
                <div class="rounded-lg bg-terracotta-50 px-3 py-2 text-sm text-terracotta">{{ $errors->first() }}</div>
            @endif

            <div>
                <label class="mb-1 block text-sm font-semibold">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama lengkap"
                    class="w-full rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-sm outline-none transition focus:border-terracotta">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" required placeholder="username"
                    class="w-full rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-sm outline-none transition focus:border-terracotta">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@arenahub.id"
                    class="w-full rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-sm outline-none transition focus:border-terracotta">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Password</label>
                <input type="password" name="password" required placeholder="password"
                    class="w-full rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-sm outline-none transition focus:border-terracotta">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Daftar Sebagai</label>
                <select name="role" class="w-full rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-sm outline-none transition focus:border-terracotta">
                    <option value="peserta" {{ old('role') === 'peserta' ? 'selected' : '' }}>Peserta</option>
                    <option value="organizer" {{ old('role') === 'organizer' ? 'selected' : '' }}>Penyelenggara</option>
                </select>
                <p class="mt-1 text-xs text-charcoal-400">Akun tetap bisa dipakai sebagai peserta maupun penyelenggara.</p>
            </div>

            <button type="submit" class="w-full rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                Daftar
            </button>

            <p class="text-center text-sm text-charcoal-500">
                Sudah punya akun? <a href="{{ route('signin') }}" class="font-semibold text-terracotta hover:underline">Masuk</a>
            </p>
        </form>
    </div>
@endsection
