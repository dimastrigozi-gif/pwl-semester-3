@extends('layouts.app')

@section('title', '404 - ArenaHub')

@section('content')
    <div class="mx-auto max-w-3xl px-4 py-24 text-center">
        <p class="font-heading text-6xl font-extrabold text-arena-terra">404</p>
        <p class="mt-3 font-heading text-xl font-bold">Halaman tidak ditemukan</p>
        <p class="mt-1 text-sm text-arena-mute">Sepertinya halaman yang kamu cari sudah tidak ada.</p>
        <a href="{{ route('home') }}" class="mt-6 inline-block rounded-lg bg-arena-terra px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#AF3A32]">
            Kembali ke Home
        </a>
    </div>
@endsection
