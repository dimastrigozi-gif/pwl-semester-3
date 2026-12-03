@props(['stats' => []])

<div class="mt-12 grid grid-cols-1 gap-3.5 sm:grid-cols-3 md:mt-16">
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <p class="money text-2xl font-semibold text-charcoal">
            <span data-counter="{{ $stats['turnamen_terdaftar'] ?? 0 }}">0</span>
        </p>
        <p class="mt-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-charcoal-400">Turnamen terdaftar</p>
    </div>
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <p class="money text-2xl font-semibold text-charcoal">
            <span data-counter="{{ $stats['total_pool_prize'] ?? 0 }}" data-prefix="Rp ">Rp 0</span>
        </p>
        <p class="mt-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-charcoal-400">Total pool prize</p>
    </div>
    <div class="rounded-xl border border-line bg-white p-5 shadow-sm">
        <p class="money text-2xl font-semibold text-charcoal">
            <span data-counter="{{ $stats['tim_bertanding'] ?? 0 }}">0</span>
        </p>
        <p class="mt-1 font-mono text-[9.5px] uppercase tracking-[0.16em] text-charcoal-400">Tim bertanding</p>
    </div>
</div>
