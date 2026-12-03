@props(['status' => 'upcoming', 'label' => null])

@php
    $meta = [
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'chip' => 'bg-arena-amber/10 text-[#8A6614] border-arena-amber/30', 'dot' => 'bg-arena-amber'],
        'mencari_peserta' => ['label' => 'Buka Pendaftaran', 'chip' => 'bg-arena-sage/10 text-[#42664A] border-arena-sage/30', 'dot' => 'bg-arena-sage'],
        'upcoming' => ['label' => 'Buka Pendaftaran', 'chip' => 'bg-arena-sage/10 text-[#42664A] border-arena-sage/30', 'dot' => 'bg-arena-sage'],
        'berjalan' => ['label' => 'Live Now', 'chip' => 'bg-arena-amber/10 text-[#8A6614] border-arena-amber/30', 'dot' => 'bg-arena-amber'],
        'selesai' => ['label' => 'Selesai', 'chip' => 'bg-arena-ink/5 text-arena-ink/70 border-arena-ink/15', 'dot' => 'bg-arena-ink/50'],
    ][$status] ?? ['label' => 'Buka Pendaftaran', 'chip' => 'bg-arena-sage/10 text-[#42664A] border-arena-sage/30', 'dot' => 'bg-arena-sage'];
@endphp

<span class="inline-flex items-center gap-1.5 rounded-full border px-2.5 py-1 font-mono text-[10px] uppercase tracking-[0.12em] {{ $meta['chip'] }}">
    <span class="h-1.5 w-1.5 rounded-full {{ $meta['dot'] }}"></span>
    {{ $label ?? $meta['label'] }}
</span>
