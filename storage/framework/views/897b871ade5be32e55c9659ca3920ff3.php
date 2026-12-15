<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Super Admin — ArenaHub'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Panel Super Admin ArenaHub.'); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        ::-webkit-scrollbar { width: 8px; height: 8px; }
        ::-webkit-scrollbar-thumb { background: #d8dae2; border-radius: 9999px; }
        ::-webkit-scrollbar-track { background: transparent; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-[#F7F5F0] text-gray-900 antialiased">
    <?php
        $admin = auth()->user();
        $adminName = $admin->name ?? 'Super Admin';
        $initials = collect(explode(' ', trim($adminName)))
            ->filter()
            ->map(fn ($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->implode('') ?: 'SA';

        $navItems = [
            ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => 'dashboard'],
            ['label' => 'Kelola Turnamen', 'href' => route('admin.tournaments'), 'active' => request()->routeIs('admin.tournaments', 'admin.turnamen-detail'), 'icon' => 'trophy'],
            ['label' => 'Kelola User', 'href' => route('admin.users'), 'active' => request()->routeIs('admin.users'), 'icon' => 'users'],
            ['label' => 'Aktivitas', 'href' => route('admin.activity'), 'active' => request()->routeIs('admin.activity'), 'icon' => 'clock'],
            ['label' => 'Laporan', 'href' => '#', 'active' => false, 'icon' => 'document'],
            ['label' => 'Pengaturan', 'href' => '#', 'active' => false, 'icon' => 'gear'],
        ];
    ?>

    <div class="flex h-screen overflow-hidden bg-[#F7F5F0] font-sans">
        
        <aside id="admin-sidebar"
               class="fixed inset-y-0 left-0 z-40 flex h-full w-[230px] flex-shrink-0 -translate-x-full flex-col justify-between overflow-y-auto bg-[#2A2522] py-6 text-white transition-transform duration-300 lg:static lg:translate-x-0">
            <div>
                <div class="flex items-center gap-3 px-6">
                    <div class="relative flex h-8 w-8 items-center justify-center overflow-hidden rounded-xl bg-[#2A2522] ring-1 ring-white/10">
                        <span class="z-10 text-xl font-bold text-white">A</span>
                        <div class="absolute bottom-1.5 h-1 w-6 -rotate-12 transform bg-[#cc3333]"></div>
                    </div>
                    <div class="text-lg font-bold tracking-tight">
                        <span class="text-white">arena</span><span class="text-[#cc3333]">hub</span>
                    </div>
                </div>

                <nav class="mt-8 flex flex-col gap-1 px-4">
                    <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <a href="<?php echo e($item['href']); ?>"
                           <?php if($item['active']): ?> aria-current="page" <?php endif; ?>
                           class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-[13px] transition-colors focus:outline-none <?php echo e($item['active'] ? 'bg-[#cc3333] font-semibold text-white shadow-lg shadow-red-500/20' : 'font-medium text-gray-300 hover:bg-white/10 hover:text-white'); ?>">
                            <span class="grid h-4 w-4 place-items-center">
                                <?php switch($item['icon']):
                                    case ('dashboard'): ?>
                                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="m3 11 9-8 9 8"/><path d="M5 9.8V21h14V9.8"/></svg>
                                        <?php break; ?>
                                    <?php case ('trophy'): ?>
                                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                        <?php break; ?>
                                    <?php case ('users'): ?>
                                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M16 19a4 4 0 0 0-8 0"/><circle cx="12" cy="9" r="3"/><path d="M5.5 19a3 3 0 0 1 2.8-2.9M18.5 19a3 3 0 0 0-2.8-2.9"/></svg>
                                        <?php break; ?>
                                    <?php case ('clock'): ?>
                                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                        <?php break; ?>
                                    <?php case ('document'): ?>
                                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8z"/><path d="M14 3v5h5M9 13h6M9 17h6"/></svg>
                                        <?php break; ?>
                                    <?php default: ?>
                                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.7 1.7 0 0 0 .3 1.9l.1.1a2 2 0 1 1-2.8 2.8l-.1-.1a1.7 1.7 0 0 0-1.9-.3 1.7 1.7 0 0 0-1 1.5V21a2 2 0 1 1-4 0v-.1a1.7 1.7 0 0 0-1.1-1.5 1.7 1.7 0 0 0-1.9.3l-.1.1a2 2 0 1 1-2.8-2.8l.1-.1a1.7 1.7 0 0 0 .3-1.9 1.7 1.7 0 0 0-1.5-1H3a2 2 0 1 1 0-4h.1a1.7 1.7 0 0 0 1.5-1.1 1.7 1.7 0 0 0-.3-1.9l-.1-.1a2 2 0 1 1 2.8-2.8l.1.1a1.7 1.7 0 0 0 1.9.3H9a1.7 1.7 0 0 0 1-1.5V3a2 2 0 1 1 4 0v.1a1.7 1.7 0 0 0 1 1.5 1.7 1.7 0 0 0 1.9-.3l.1-.1a2 2 0 1 1 2.8 2.8l-.1.1a1.7 1.7 0 0 0-.3 1.9V9a1.7 1.7 0 0 0 1.5 1H21a2 2 0 1 1 0 4h-.1a1.7 1.7 0 0 0-1.5 1Z"/></svg>
                                <?php endswitch; ?>
                            </span>
                            <?php echo e($item['label']); ?>

                        </a>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </nav>
            </div>

            <div class="px-4">
                <form method="POST" action="<?php echo e(route('logout')); ?>" onsubmit="localStorage.removeItem('user');localStorage.removeItem('role');localStorage.removeItem('token');">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="mb-3 flex w-full cursor-pointer items-center gap-3 rounded-xl border border-red-500/20 px-4 py-3 text-sm font-semibold text-red-400 transition-all hover:bg-red-500/15 hover:text-red-300">
                        <svg viewBox="0 0 24 24" fill="none" class="h-[18px] w-[18px]" stroke="currentColor" stroke-width="1.8"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                        Logout
                    </button>
                </form>
                <div class="px-4 text-xs text-gray-500">ArenaHub v1.0.0</div>
            </div>
        </aside>

        
        <div id="admin-sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

        
        <div class="flex h-full flex-1 flex-col overflow-y-auto">
            
            <header class="sticky top-0 z-10 flex items-center justify-between gap-3 bg-[#F7F5F0] px-4 py-2.5 md:px-6">
                <div class="flex items-center gap-2">
                    <button type="button" id="admin-sidebar-toggle" class="grid h-9 w-9 place-items-center rounded-full border border-slate-200 bg-white text-gray-600 shadow-sm lg:hidden" aria-label="Buka menu">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.9"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>

                    <label class="hidden w-72 items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-1.5 text-xs text-gray-500 shadow-sm sm:flex lg:w-80">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4 flex-shrink-0" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                        <input type="search" id="admin-search" placeholder="Cari turnamen, peserta, atau tim..."
                               class="w-full bg-transparent text-xs text-gray-700 placeholder:text-gray-400 focus:outline-none">
                    </label>
                </div>

                <div class="ml-auto flex items-center gap-3">
                    <div class="relative">
                        <button type="button" class="relative grid h-9 w-9 place-items-center rounded-full text-gray-500 transition-colors hover:bg-[#EFE9E2] hover:text-gray-800" aria-label="Notifikasi">
                            <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.7"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21a2 2 0 0 0 4 0"/></svg>
                            <span class="absolute right-1.5 top-1.5 grid h-4 w-4 place-items-center rounded-full bg-red-500 text-[10px] font-semibold leading-none text-white">1</span>
                        </button>
                    </div>

                    <div class="relative">
                        <button type="button" data-admin-profile-toggle class="flex items-center gap-3 border-l border-slate-200 pl-3 transition-colors hover:text-gray-900 sm:pl-6">
                            <span class="grid h-8 w-8 flex-shrink-0 place-items-center rounded-full bg-[#13111c] text-[11px] font-bold text-white"><?php echo e($initials); ?></span>
                            <div class="hidden text-left sm:block">
                                <p class="text-sm font-bold text-gray-900"><?php echo e($adminName); ?></p>
                                <p class="text-xs text-gray-500">Admin Panel</p>
                            </div>
                            <svg viewBox="0 0 24 24" fill="none" class="hidden h-4 w-4 text-gray-500 sm:block" stroke="currentColor" stroke-width="2"><path d="m6 9 6 6 6-6"/></svg>
                        </button>

                        <div data-admin-profile-menu class="absolute right-0 z-20 mt-2 hidden w-56 overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-lg">
                            <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 transition-colors hover:bg-gray-50">
                                <span class="h-1.5 w-1.5 rounded-full bg-[#cc3333]"></span> Dashboard
                            </a>
                            <a href="<?php echo e(route('admin.tournaments')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 transition-colors hover:bg-gray-50">Kelola Turnamen</a>
                            <a href="<?php echo e(route('admin.users')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-gray-700 transition-colors hover:bg-gray-50">Kelola User</a>
                            <div class="my-1 border-t border-slate-100"></div>
                            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-sm text-red-600 transition-colors hover:bg-red-50">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                                Keluar Halaman
                            </a>
                        </div>
                    </div>

                    <?php if (! (request()->routeIs('admin.tournaments'))): ?>
                        <a href="<?php echo e(route('home')); ?>"
                           class="flex items-center gap-2 whitespace-nowrap rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors hover:bg-gray-50 sm:px-4">
                            <span aria-hidden="true" class="text-[13px] leading-none">↗</span>
                            Keluar halaman
                        </a>
                    <?php endif; ?>
                </div>
            </header>

            <main class="flex-1 px-4 pb-8 pt-4 md:px-6">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('admin-sidebar');
            var overlay = document.getElementById('admin-sidebar-overlay');
            var toggle = document.getElementById('admin-sidebar-toggle');

            function openSidebar() {
                if (!sidebar) return;
                sidebar.classList.remove('-translate-x-full');
                if (overlay) overlay.classList.remove('hidden');
            }

            function closeSidebar() {
                if (!sidebar) return;
                sidebar.classList.add('-translate-x-full');
                if (overlay) overlay.classList.add('hidden');
            }

            if (toggle) {
                toggle.addEventListener('click', function () {
                    if (!sidebar) return;
                    if (sidebar.classList.contains('-translate-x-full')) openSidebar(); else closeSidebar();
                });
            }

            if (overlay) overlay.addEventListener('click', closeSidebar);
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024 && overlay) overlay.classList.add('hidden');
            });

            var profileToggle = document.querySelector('[data-admin-profile-toggle]');
            var profileMenu = document.querySelector('[data-admin-profile-menu]');
            if (profileToggle && profileMenu) {
                profileToggle.addEventListener('click', function (event) {
                    event.stopPropagation();
                    profileMenu.classList.toggle('hidden');
                });
                document.addEventListener('click', function (event) {
                    if (!profileMenu.contains(event.target) && !profileToggle.contains(event.target)) {
                        profileMenu.classList.add('hidden');
                    }
                });
            }
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/layouts/admin-panel.blade.php ENDPATH**/ ?>