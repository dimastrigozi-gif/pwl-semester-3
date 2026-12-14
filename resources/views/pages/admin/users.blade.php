@extends('layouts.admin-panel')

@section('title', 'Kelola User — ArenaHub')
@section('description', 'Kelola akun peserta, penyelenggara, dan admin ArenaHub.')

@section('content')
    @php
        $tabs = [
            ['key' => 'semua', 'label' => 'Semua'],
            ['key' => 'peserta', 'label' => 'Peserta'],
            ['key' => 'penyelenggara', 'label' => 'Penyelenggara'],
            ['key' => 'super_admin', 'label' => 'Super Admin'],
        ];
    @endphp

    <div class="mb-4 flex flex-wrap items-end justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Kelola User</h1>
            <p class="mt-1 text-xs text-gray-500">Pantau akun peserta, penyelenggara, dan admin ArenaHub.</p>
        </div>
    </div>

    <div class="mb-5 flex flex-wrap items-center gap-2" role="tablist" aria-label="Filter role pengguna">
        @foreach ($tabs as $tab)
            <button type="button"
                    data-user-filter="{{ $tab['key'] }}"
                    role="tab"
                    aria-selected="{{ $loop->first ? 'true' : 'false' }}"
                    class="rounded-full border px-4 py-2 text-[12px] transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-slate-300 {{ $loop->first ? 'border-[#13111c] bg-[#13111c] font-semibold text-white shadow-sm' : 'border-slate-200 bg-white font-medium text-slate-600 hover:bg-slate-50' }}">
                {{ $tab['label'] }}
            </button>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">
        @forelse ($users as $user)
            @php
                $roleClass = match ($user['role_key']) {
                    'peserta' => 'bg-blue-50 text-blue-600',
                    'penyelenggara' => 'bg-purple-50 text-purple-600',
                    'super_admin' => 'bg-[#cc3333]/10 text-[#cc3333]',
                    default => 'bg-slate-100 text-slate-500',
                };
            @endphp
            <article data-user-card
                     data-role="{{ $user['role_key'] }}"
                     data-search="{{ $user['name'].' '.$user['email'].' '.$user['role_label'] }}"
                     class="flex flex-col justify-between rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition-all hover:-translate-y-0.5 hover:shadow-md">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex min-w-0 items-start gap-3">
                        <span class="grid h-11 w-11 flex-shrink-0 place-items-center rounded-full bg-[#13111c] text-[12px] font-bold text-white">
                            {{ $user['initials'] }}
                        </span>
                        <div class="min-w-0">
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-[9px] font-bold uppercase tracking-[0.08em] {{ $roleClass }}">
                                {{ $user['role_label'] }}
                            </span>
                            <h2 class="mt-1.5 truncate text-[15px] font-bold text-slate-900">{{ $user['name'] }}</h2>
                            <p class="mt-0.5 truncate text-[11px] text-slate-500">{{ $user['email'] }}</p>
                        </div>
                    </div>
                    <span class="flex-shrink-0 text-lg leading-none text-slate-400" aria-hidden="true">↗</span>
                </div>

                <div class="mt-4 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.06em] text-emerald-600">
                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                        AKTIF
                    </span>
                    <p class="text-[10px] text-slate-400">Bergabung {{ $user['joined'] }}</p>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-dashed border-slate-300 bg-white/70 p-10 text-center">
                <p class="text-sm font-semibold text-slate-600">Belum ada pengguna terdaftar.</p>
            </div>
        @endforelse

        <div id="user-empty" class="col-span-full hidden rounded-2xl border border-dashed border-slate-300 bg-white/70 p-10 text-center">
            <p class="text-sm font-semibold text-slate-600">Tidak ada pengguna di kategori ini.</p>
            <p class="mt-1 text-xs text-slate-400">Coba pilih tab lain atau ubah kata kunci pencarian.</p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            var tabs = Array.prototype.slice.call(document.querySelectorAll('[data-user-filter]'));
            var cards = Array.prototype.slice.call(document.querySelectorAll('[data-user-card]'));
            var search = document.getElementById('admin-search');
            var empty = document.getElementById('user-empty');
            if (!tabs.length) return;

            var activeRole = 'semua';

            function syncTabs() {
                tabs.forEach(function (tab) {
                    var isActive = tab.getAttribute('data-user-filter') === activeRole;
                    tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
                    tab.classList.toggle('border-[#13111c]', isActive);
                    tab.classList.toggle('bg-[#13111c]', isActive);
                    tab.classList.toggle('text-white', isActive);
                    tab.classList.toggle('font-semibold', isActive);
                    tab.classList.toggle('shadow-sm', isActive);
                    tab.classList.toggle('border-slate-200', !isActive);
                    tab.classList.toggle('bg-white', !isActive);
                    tab.classList.toggle('text-slate-600', !isActive);
                    tab.classList.toggle('font-medium', !isActive);
                });
            }

            function applyFilter() {
                var query = (search && search.value ? search.value : '').trim().toLowerCase();
                var visible = 0;

                cards.forEach(function (card) {
                    var matchRole = activeRole === 'semua' || card.getAttribute('data-role') === activeRole;
                    var haystack = (card.getAttribute('data-search') || '').toLowerCase();
                    var matchQuery = query === '' || haystack.indexOf(query) !== -1;
                    var show = matchRole && matchQuery;

                    card.classList.toggle('hidden', !show);
                    if (show) visible++;
                });

                if (empty) empty.classList.toggle('hidden', visible !== 0);
            }

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    activeRole = tab.getAttribute('data-user-filter');
                    syncTabs();
                    applyFilter();
                });
            });

            if (search) search.addEventListener('input', applyFilter);

            syncTabs();
            applyFilter();
        })();
    </script>
@endpush
