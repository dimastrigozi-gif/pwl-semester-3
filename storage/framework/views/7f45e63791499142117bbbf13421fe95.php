<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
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
                    <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-3 bg-[#cc3333] text-white py-2.5 px-3.5 rounded-xl font-semibold text-[13px] focus:outline-none shadow-lg shadow-red-500/20">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="m3 11 9-8 9 8"/><path d="M5 9.8V21h14V9.8"/></svg>
                        Dashboard
                    </a>

                    <a href="<?php echo e(route('admin.tournaments')); ?>" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                        Kelola Turnamen
                    </a>

                    <a href="<?php echo e(route('admin.users')); ?>" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                        Kelola User
                    </a>

                    <a href="<?php echo e(route('admin.activity')); ?>" class="flex items-center gap-3 text-gray-300 hover:text-white hover:bg-white/10 py-2.5 px-3.5 rounded-xl font-medium text-[13px] transition-colors focus:outline-none">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                        Aktivitas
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

            <div class="px-4">
                <form method="POST" action="<?php echo e(route('logout')); ?>" onsubmit="localStorage.removeItem('user');localStorage.removeItem('role');localStorage.removeItem('token');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="flex items-center gap-3 w-full px-4 py-3 rounded-xl text-sm font-semibold text-red-400 hover:bg-red-500/15 hover:text-red-300 transition-all cursor-pointer mb-3 border border-red-500/20">
                        <svg viewBox="0 0 24 24" fill="none" class="h-[18px] w-[18px]" stroke="currentColor" stroke-width="1.8"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                        Logout
                    </button>
                </form>
                <div class="px-4 text-xs text-gray-500">ArenaHub v1.0.0</div>
            </div>
        </div>

        
        <div class="flex-1 flex flex-col h-full overflow-y-auto">
            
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
                    <div class="relative">
                        <button type="button" data-admin-profile-toggle class="flex items-center gap-3 border-l border-slate-200 pl-6 transition-colors hover:text-gray-900">
                            <img src="https://ui-avatars.com/api/?name=Super+Admin&background=13111c&color=fff" alt="Super Admin" class="w-8 h-8 rounded-full">
                            <div class="text-left">
                                <p class="text-sm font-bold text-gray-900">Super Admin</p>
                                <p class="text-xs text-gray-500">Admin Panel</p>
                            </div>
                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 text-gray-500" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>

                        <div data-admin-profile-menu class="hidden absolute right-0 mt-2 w-56 overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-lg z-20">
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 transition-colors hover:bg-gray-50">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#cc3333]"></span> Dashboard
                            </a>
                            <a href="<?php echo e(route('profil')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 transition-colors hover:bg-gray-50">Pengaturan Akun</a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 transition-colors hover:bg-red-50">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                                Keluar Halaman
                            </a>
                        </div>
                    </div>
                </div>
            </header>

            <main class="px-4 pt-4 pb-0">
                
                <div class="flex justify-between items-end mb-4">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">Dashboard</h1>
                        <p class="text-xs text-gray-500 mt-1">Selamat datang di panel Super Admin ArenaHub 👋</p>
                    </div>
                    <button class="flex items-center gap-2 bg-white border border-gray-200 px-4 py-2 rounded-lg text-sm font-medium shadow-sm hover:bg-gray-50">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4.5" width="18" height="16" rx="2"/><path d="M8 3v3M16 3v3M3 9.5h18"/></svg>
                        7 Hari Terakhir
                    </button>
                </div>

                
                <div class="grid grid-cols-4 gap-4 mb-4">
                    
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-8 h-8 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Turnamen</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">6</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +1 dari periode lalu</p>
                    </div>

                    
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-8 h-8 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><rect x="3" y="6" width="18" height="12" rx="2"/><path d="M3 10h18M16 14h2"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Escrow</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">Rp 22.280.000</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +12%</p>
                    </div>

                    
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-8 h-8 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Tim</p>
                        <p class="text-xl font-bold text-gray-900 mt-1">50</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +8%</p>
                    </div>

                    
                    <div class="bg-white rounded-2xl p-4 shadow-sm border border-slate-200">
                        <div class="flex items-center justify-between">
                            <div class="w-8 h-8 rounded-xl bg-[#cc3333]/10 text-[#cc3333] flex items-center justify-center">
                                <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M3 7h18v12H3z"/><path d="M3 7l2-3h14l2 3M12 7v12"/></svg>
                            </div>
                        </div>
                        <p class="text-xs font-medium text-gray-500 mt-3">Total Pendapatan</p>
                        <p class="text-lg font-bold text-gray-900 mt-1">Rp 5.760.000</p>
                        <p class="text-[10px] font-medium text-green-600 mt-1.5">↑ +18%</p>
                    </div>
                </div>

                
                <div class="grid grid-cols-12 gap-4 mb-4">
                    
                    <div class="col-span-6 bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
                        <h3 class="font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M4 20V6M4 20h16"/><path d="M8 16v-3M12 16V9M16 16v-6"/></svg>
                            Perkembangan Turnamen
                        </h3>
                        <div class="w-full h-32 relative">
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
                        <div class="flex justify-between text-xs text-gray-400 mt-2 px-2">
                            <span>Sen</span><span>Sel</span><span>Rab</span><span>Kam</span><span>Jum</span><span>Sab</span><span>Min</span>
                        </div>
                    </div>

                    
                    <div class="col-span-3 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 h-full flex flex-col">
                        <h3 class="text-sm font-bold text-gray-800 mb-2 flex items-center gap-2">
                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M13 2 4 14h7l-1 8 9-12h-7l1-8Z"/></svg>
                            Aksi Cepat
                        </h3>
                        <div class="grid grid-cols-2 grid-rows-2 gap-3 flex-1 h-full">
                            <a href="<?php echo e(route('admin.tournaments')); ?>" class="flex flex-col items-center justify-center h-full px-2 py-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-7 w-7 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                Kelola Turnamen
                            </a>
                            <a href="<?php echo e(route('admin.users')); ?>" class="flex flex-col items-center justify-center h-full px-2 py-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-7 w-7 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                                Kelola User
                            </a>
                            <button class="flex flex-col items-center justify-center h-full px-2 py-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-7 w-7 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                                Lihat Laporan
                            </button>
                            <button class="flex flex-col items-center justify-center h-full px-2 py-2 bg-gray-50 hover:bg-gray-100 rounded-xl transition-colors text-gray-700 font-medium text-[11px] gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-7 w-7 text-[#cc3333]" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/></svg>
                                Pengaturan
                            </button>
                        </div>
                    </div>

                    
                    <div class="col-span-3 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 h-full flex flex-col">
                        <h3 class="font-bold text-gray-800 mb-2">Status Turnamen</h3>
                        <div class="flex flex-col items-center justify-center gap-3 flex-1">
                            <div class="relative w-20 h-20 flex-shrink-0">
                                <svg viewBox="0 0 36 36" class="w-full h-full">
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#f3f4f6" stroke-width="4"></circle>
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#cc3333" stroke-width="4" stroke-dasharray="33.3 66.7" stroke-dashoffset="0"></circle>
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#3b82f6" stroke-width="4" stroke-dasharray="50 50" stroke-dashoffset="-33.3"></circle>
                                    <circle cx="18" cy="18" r="15.9" fill="none" stroke="#cbd5e1" stroke-width="4" stroke-dasharray="16.7 83.3" stroke-dashoffset="-83.3"></circle>
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center flex-col">
                                    <span class="text-lg font-bold text-gray-900">6</span>
                                    <span class="text-xs text-gray-500">Total</span>
                                </div>
                            </div>
                            <div class="flex flex-col gap-2 text-[11px] text-gray-600 w-full">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-[#cc3333]"></div>Berlangsung</div>
                                    <span class="font-bold">2</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-blue-500"></div>Akan Datang</div>
                                    <span class="font-bold">3</span>
                                </div>
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center gap-2"><div class="w-3 h-3 rounded-full bg-slate-300"></div>Selesai</div>
                                    <span class="font-bold">1</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                
                <div class="grid grid-cols-12 gap-4 items-stretch">
                    
                    <div class="col-span-8 bg-white px-4 pt-4 pb-2 rounded-2xl shadow-sm border border-slate-200 flex flex-col h-[380px]">
                        <div class="flex justify-between items-center mb-3 shrink-0">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                Turnamen Terbaru
                            </h3>
                            <a href="<?php echo e(route('admin.tournaments')); ?>" class="text-sm text-[#cc3333] font-semibold hover:underline">Lihat detail turnamen &rarr;</a>
                        </div>

                        <div class="flex flex-col gap-3 flex-1 min-h-0 overflow-y-auto pr-2 pb-2 mt-3">
                            <?php
                                $dummyTurnamen = [
                                    ['id' => 7, 'title' => 'MLBB Legends Cup — Premium 16 Team', 'game' => 'Mobile Legends', 'slot' => '15/16 tim', 'tanggal' => 'Sabtu, 20 Desember 2026', 'pool' => 'Rp 5.000.000', 'status' => 'MENCARI PESERTA'],
                                    ['id' => 8, 'title' => 'MLBB Legends Cup — Premium 8 Team', 'game' => 'Mobile Legends', 'slot' => '8/8 tim', 'tanggal' => 'Minggu, 21 Desember 2026', 'pool' => 'Rp 3.000.000', 'status' => 'BERJALAN'],
                                    ['id' => 3, 'title' => 'TURNAMEN UKM RPB CUP EFOOTBALL', 'game' => 'eFootball', 'slot' => '15/16 tim', 'tanggal' => 'Sabtu, 27 Desember 2026', 'pool' => 'Rp 1.500.000', 'status' => 'MENCARI PESERTA'],
                                    ['id' => 1, 'title' => 'TURNAMEN MLBB POLIWANGI CUP', 'game' => 'Mobile Legends', 'slot' => '4/8 tim', 'tanggal' => 'Minggu, 28 Desember 2026', 'pool' => 'Rp 1.100.000', 'status' => 'MENCARI PESERTA'],
                                    ['id' => 2, 'title' => 'Turnamen Reguler 16 Tim', 'game' => 'Mobile Legends', 'slot' => '16/16 tim', 'tanggal' => 'Sabtu, 3 Januari 2027', 'pool' => 'Rp 330.000', 'status' => 'BERJALAN'],
                                    ['id' => 4, 'title' => 'Turnamen Reguler 8 Tim', 'game' => 'Mobile Legends', 'slot' => '8/8 tim', 'tanggal' => 'Minggu, 4 Januari 2027', 'pool' => 'Rp 250.000', 'status' => 'SELESAI'],
                                ];
                            ?>
                            <?php $__currentLoopData = $dummyTurnamen; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <?php
                                    $borderClass = match ($item['status']) {
                                        'BERJALAN' => 'border-l-red-500',
                                        'MENCARI PESERTA' => 'border-l-green-500',
                                        default => 'border-l-slate-300',
                                    };
                                ?>
                                <div class="bg-white border border-slate-200 <?php echo e($borderClass); ?> border-l-4 rounded-xl p-3 shadow-sm relative overflow-hidden flex-shrink-0">
                                    <div class="flex justify-between items-start">
                                        <h4 class="text-sm font-bold text-slate-900"><?php echo e($item['title']); ?></h4>
                                        <a href="<?php echo e(route('admin.turnamen-detail', ['id' => $item['id']])); ?>" class="text-slate-400 flex-shrink-0" aria-label="Lihat detail turnamen">↗</a>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-1"><?php echo e($item['game']); ?> · <?php echo e($item['slot']); ?> · <?php echo e($item['tanggal']); ?></p>
                                    <?php if($item['status'] === 'BERJALAN'): ?>
                                        <p class="text-[11px] text-red-500 mt-1">Sedang berjalan di: Round 2 (Semifinal)</p>
                                    <?php endif; ?>
                                    <div class="flex justify-between items-end mt-2 pt-2 border-t border-slate-100">
                                        <span class="text-[9px] text-slate-400 font-semibold uppercase">Pool Prize</span>
                                        <span class="text-sm font-extrabold text-slate-900"><?php echo e($item['pool']); ?></span>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>

                    
                    <div class="col-span-4 bg-white p-4 rounded-2xl shadow-sm border border-slate-200 flex flex-col h-[380px]">
                        <div class="flex justify-between items-center mb-3 shrink-0">
                            <h3 class="font-bold text-gray-800 flex items-center gap-2">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                Aktivitas Terbaru
                            </h3>
                            <a href="<?php echo e(route('admin.activity')); ?>" class="text-sm text-[#cc3333] font-semibold hover:underline">Lihat Semua &rarr;</a>
                        </div>

                        <div class="flex flex-col gap-4">
                            <?php
                                $dummyActivities = [
                                    ['title' => 'Pendaftaran dibuka: Sisa 1 Slot MLBB Legends Cup — Premium 16 Team.', 'time' => '2 menit yang lalu', 'icon' => 'user', 'wrap' => 'bg-[#cc3333]/10 text-[#cc3333]'],
                                    ['title' => 'MLBB Legends Cup — Premium 8 Team memasuki Round 2 (Semifinal).', 'time' => '1 jam yang lalu', 'icon' => 'trophy', 'wrap' => 'bg-blue-50 text-blue-600'],
                                    ['title' => 'Turnamen Reguler 8 Tim telah selesai. Dana hadiah telah dicairkan.', 'time' => '3 jam yang lalu', 'icon' => 'document', 'wrap' => 'bg-orange-50 text-orange-600'],
                                    ['title' => 'TURNAMEN UKM RPB CUP EFOOTBALL & MLBB POLIWANGI CUP resmi dibuka.', 'time' => '5 jam yang lalu', 'icon' => 'user', 'wrap' => 'bg-[#cc3333]/10 text-[#cc3333]'],
                                ];
                            ?>
                            <?php $__currentLoopData = $dummyActivities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <div class="flex gap-3 items-start">
                                    <div class="w-8 h-8 rounded-xl <?php echo e($activity['wrap']); ?> flex items-center justify-center flex-shrink-0">
                                        <?php if($activity['icon'] === 'user'): ?>
                                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M19 8v6M22 11h-6"/></svg>
                                        <?php elseif($activity['icon'] === 'trophy'): ?>
                                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                        <?php else: ?>
                                            <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                                        <?php endif; ?>
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-medium text-gray-800 leading-snug"><?php echo e($activity['title']); ?></p>
                                        <p class="text-xs text-gray-400 mt-1"><?php echo e($activity['time']); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            </main>
        </div>
    </div>
    <script>
        (function () {
            var toggle = document.querySelector('[data-admin-profile-toggle]');
            var menu = document.querySelector('[data-admin-profile-menu]');
            if (!toggle || !menu) return;
            toggle.addEventListener('click', function (e) {
                e.stopPropagation();
                menu.classList.toggle('hidden');
            });
            document.addEventListener('click', function (e) {
                if (!menu.contains(e.target)) menu.classList.add('hidden');
            });
        })();
    </script>
</body>
</html>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/superadmin/dashboard/index.blade.php ENDPATH**/ ?>