<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Dashboard Super Admin — ArenaHub</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #d8dae2; border-radius: 9999px; }
        ::-webkit-scrollbar-track { background: transparent; }
    </style>
</head>
<body class="bg-[#F7F5F0] text-gray-900 antialiased">
    <div class="flex h-screen bg-[#F7F5F0] font-sans overflow-hidden">
        {{-- Sidebar --}}
        <div class="w-[230px] bg-[#2A2522] text-white flex flex-col justify-between h-full flex-shrink-0 py-6">
            <div>
                <div class="px-6 flex items-center gap-3">
                    <div class="w-8 h-8 bg-[#2A2522] rounded-xl flex items-center justify-center relative overflow-hidden ring-1 ring-white/10">
                        <span class="text-white font-bold text-xl z-10">A</span>
                        <div class="absolute w-6 h-1 bg-[#cc3333] bottom-1.5 transform -rotate-12"></div>
                    </div>
                    <div class="text-lg font-bold tracking-tight">
                        <span class="text-white">arena</span><span class="text-[#cc3333]">hub</span>
                    </div>
                </div>

                <nav class="flex flex-col gap-1 px-4 mt-8">
                    <a href="#" class="flex items-center gap-3 bg-[#cc3333] text-white py-2.5 px-3.5 rounded-xl font-semibold text-[13px] focus:outline-none shadow-lg shadow-red-500/20">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="m3 11 9-8 9 8"/><path d="M5 9.8V21h14V9.8"/></svg>
                        Dashboard
                    </a>

                    <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                        Kelola Turnamen
                    </a>

                    <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                        Peserta
                    </a>

                    <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                        Tim
                    </a>

                    <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                        Laporan
                    </a>

                    <a href="#" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/></svg>
                        Pengaturan
                    </a>
                </nav>
            </div>

            <div class="px-8 text-xs text-gray-500">ArenaHub v1.0.0</div>
        </div>

        {{-- Content area --}}
        <div class="flex-1 flex flex-col h-full overflow-y-auto">
            {{-- Top bar --}}
            <header class="flex justify-between items-center bg-[#F7F5F0] px-6 py-2.5 sticky top-0 z-10">
                <div class="flex items-center gap-2 bg-white px-4 py-1.5 rounded-full w-80 text-xs text-gray-500 shadow-sm border border-slate-200">
                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                    Cari turnamen, peserta, atau tim...
                </div>

                <div class="flex items-center gap-4">
                    <div class="relative">
                        <svg viewBox="0 0 24 24" fill="none" class="h-6 w-6 text-gray-500" stroke="currentColor" stroke-width="1.7"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21a2 2 0 0 0 4 0"/></svg>
                        <span class="absolute -top-1 -right-1 bg-red-500 text-white text-[10px] w-4 h-4 flex items-center justify-center rounded-full">1</span>
                    </div>
                    <div class="flex items-center gap-3 border-l border-slate-200 pl-6">
                        <img src="https://ui-avatars.com/api/?name=Super+Admin&background=13111c&color=fff" alt="Super Admin" class="w-8 h-8 rounded-full">
                        <div>
                            <p class="text-sm font-bold text-gray-900">Super Admin</p>
                            <p class="text-xs text-gray-500">Admin Panel</p>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-6 pb-6">
                {{-- Header --}}
                <div class="flex justify-between items-end mb-5">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                        <p class="text-xs text-gray-500 mt-1">Selamat datang di panel Super Admin ArenaHub 👋</p>
                    </div>
                    <button class="flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-lg text-sm font-medium shadow-sm hover:bg-gray-50">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M8 3v3M16 3v3M3 9.5h18"/></svg>
                        7 Hari Terakhir
                    </button>
                </div>

                {{-- Stat cards --}}
                <div class="grid grid-cols-4 gap-4 mb-5">
                    {{-- Total Turnamen --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Turnamen</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">6</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +1 dari periode lalu</p>
                    </div>

                    {{-- Total Peserta --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Peserta</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">8.750</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +12%</p>
                    </div>

                    {{-- Total Tim --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Tim</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">1.240</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +8%</p>
                    </div>

                    {{-- Total Pendapatan --}}
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-9 h-9 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M3 7h18v12H3z"/><path d="M3 7l2-3h14l2 3M12 7v12"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Pendapatan</p>
                        <p class="text-lg font-bold text-gray-900 mt-1">Rp 45.250.000</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +18%</p>
                    </div>
                </div>

                {{-- Chart + Quick actions + Status --}}
                <div class="grid grid-cols-12 gap-4 mb-4 items-start">
                    {{-- Line chart --}}
                    <div class="col-span-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
                        <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M4 20V6M4 20h16"/><path d="M8 16v-3M12 16V9M16 16v-6"/></svg>
                            Perkembangan Turnamen
                        </h3>
                        <div class="w-full h-40 relative">
                            <svg viewBox="0 0 500 200" class="w-full h-full" preserveAspectRatio="none">
                                <defs>
                                    <linearGradient id="gradient" x1="0" x2="0" y1="0" y2="1">
                                        <stop offset="0%" stop-color="#cc3333" stop-opacity="0.3"/>
                                        <stop offset="100%" stop-color="#cc3333" stop-opacity="0"/>
                                    </linearGradient>
                                </defs>
                                <path d="M0,150 C50,150 100,100 150,100 C200,100 250,120 300,120 C350,120 400,50 500,50 L500,200 L0,200 Z" fill="url(#gradient)"/>
                                <path d="M0,150 C50,150 100,100 150,100 C200,100 250,120 300,120 C350,120 400,50 500,50" fill="none" stroke="#cc3333" stroke-width="3"/>
                            </svg>
                        </div>
                        <div class="flex justify-between text-xs text-gray-400 mt-4 px-2">
                            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                        </div>
                    </div>

                    {{-- Quick actions --}}
                    <div class="col-span-3 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 h-fit">
                        <h3 class="text-sm font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/></svg>
                            Aksi Cepat
                        </h3>
                        <div class="grid grid-cols-2 gap-3">
                            <button class="flex flex-col items-center justify-center p-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-1.5">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                Buat Turnamen
                            </button>
                            <button class="flex flex-col items-center justify-center p-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-1.5">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                                Kelola Peserta
                            </button>
                            <button class="flex flex-col items-center justify-center p-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-1.5">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                                Lihat Laporan
                            </button>
                            <button class="flex flex-col items-center justify-center p-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-1.5">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/></svg>
                                Pengaturan
                            </button>
                        </div>
                    </div>

                    {{-- Status donut --}}
                    <div class="col-span-3 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 h-fit">
                        <h3 class="font-bold text-gray-800 mb-4">Status Turnamen</h3>
                        <div class="flex flex-col items-center gap-4">
                            <div class="relative w-24 h-24 flex-shrink-0">
                                <svg viewBox="0 0 36 36" class="w-full h-full">
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f3f4f6" stroke-width="4"></circle>
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#cc3333" stroke-width="4" stroke-dasharray="50 50" stroke-dashoffset="0"></circle>
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#3b82f6" stroke-width="4" stroke-dasharray="30 70" stroke-dashoffset="-50"></circle>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center flex-col">
                                    <span class="text-lg font-bold text-gray-900">6</span>
                                    <span class="text-xs text-gray-500">Total</span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-3 text-[11px] text-gray-600 w-full">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-[#cc3333]"></div>Berlangsung</div>
                                    <span class="font-bold">2</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-blue-500"></div>Akan Datang</div>
                                    <span class="font-bold">2</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-gray-300"></div>Selesai</div>
                                    <span class="font-bold">2</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Table + Activities --}}
                <div class="grid grid-cols-12 gap-4 pb-6">
                    {{-- Table --}}
                    <div class="col-span-8 bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                Turnamen Terbaru
                            </h3>
                            <a href="#" class="text-sm text-[#cc3333] font-semibold hover:underline">Lihat Semua &rarr;</a>
                        </div>

                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-xs font-bold text-gray-400 uppercase bg-gray-50">
                                    <th class="py-2 px-4 rounded-l-lg">Nama Turnamen</th>
                                    <th class="py-2 px-4">Game</th>
                                    <th class="py-2 px-4">Tanggal</th>
                                    <th class="py-2 px-4">Status</th>
                                    <th class="py-2 px-4 rounded-r-lg text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="border-b border-gray-50 hover:bg-gray-50">
                                    <td class="py-2 px-4 font-bold text-xs text-gray-800">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name=ML&background=random" alt="ML" class="w-8 h-8 rounded-lg">
                                            MLBB Legends Cup
                                        </div>
                                    </td>
                                    <td class="py-2 px-4 text-xs text-gray-500">Mobile Legends</td>
                                    <td class="py-2 px-4 text-xs text-gray-500">15 - 16 Des 2025</td>
                                    <td class="py-2 px-4"><span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1 rounded-full">Berlangsung</span></td>
                                    <td class="py-2 px-4 text-right">
                                        <button class="text-gray-400 hover:text-gray-800">
                                            <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px] ml-auto"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg>
                                        </button>
                                    </td>
                                </tr>
                                <tr class="border-b border-gray-50 hover:bg-gray-50">
                                    <td class="py-2 px-4 font-bold text-xs text-gray-800">
                                        <div class="flex items-center gap-3">
                                            <img src="https://ui-avatars.com/api/?name=EF&background=random" alt="EF" class="w-8 h-8 rounded-lg">
                                            eFootball Pro League
                                        </div>
                                    </td>
                                    <td class="py-2 px-4 text-xs text-gray-500">eFootball</td>
                                    <td class="py-2 px-4 text-xs text-gray-500">20 - 21 Des 2025</td>
                                    <td class="py-2 px-4"><span class="bg-blue-100 text-blue-700 text-xs font-bold px-3 py-1 rounded-full">Akan Datang</span></td>
                                    <td class="py-2 px-4 text-right">
                                        <button class="text-gray-400 hover:text-gray-800">
                                            <svg viewBox="0 0 24 24" fill="currentColor" class="h-[18px] w-[18px] ml-auto"><circle cx="5" cy="12" r="1.6"/><circle cx="12" cy="12" r="1.6"/><circle cx="19" cy="12" r="1.6"/></svg>
                                        </button>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    {{-- Activities --}}
                    <div class="col-span-4 bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
                        <div class="flex justify-between items-center mb-4">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                Aktivitas Terbaru
                            </h3>
                            <a href="#" class="text-sm text-[#cc3333] font-semibold hover:underline">Lihat Semua &rarr;</a>
                        </div>

                        <div class="flex flex-col gap-3">
                            <div class="flex gap-4 items-start">
                                <div class="w-8 h-8 rounded-xl bg-[#cc3333]/10 flex items-center justify-center text-[#cc3333] flex-shrink-0">
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M19 8v6M22 11h-6"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">Tim RRQ Official mendaftar di MLBB Legends Cup</p>
                                    <p class="text-xs text-gray-400 mt-1">2 menit yang lalu</p>
                                </div>
                            </div>

                            <div class="flex gap-4 items-start">
                                <div class="w-8 h-8 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 flex-shrink-0">
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">Turnamen eFootball Pro League dibuat</p>
                                    <p class="text-xs text-gray-400 mt-1">1 jam yang lalu</p>
                                </div>
                            </div>

                            <div class="flex gap-4 items-start">
                                <div class="w-8 h-8 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 flex-shrink-0">
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">Laporan turnamen Free Fire Battle tersedia</p>
                                    <p class="text-xs text-gray-400 mt-1">3 jam yang lalu</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
</body>
</html>
