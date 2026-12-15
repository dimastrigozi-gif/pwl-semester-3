<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'Dashboard Super Admin — ArenaHub'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'Panel pengelolaan ArenaHub.'); ?>">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500;600&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        arena: {
                            cream: '#F7F3EE',
                            sand: '#EFE8E0',
                            line: '#E7E0D8',
                            ink: '#2C2622',
                            mute: '#7A7068',
                            terra: '#C4453C',
                            sage: '#6B8F71',
                            amber: '#C99A3C',
                        },
                        navy: { DEFAULT: '#1E2A38', 800: '#253244', 700: '#2E3D51' },
                        terracotta: { DEFAULT: '#C4453C', 700: '#AF3A32' },
                        sage: { DEFAULT: '#6B8F71', 700: '#587860' },
                    },
                    fontFamily: {
                        heading: ['Sora', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        mono: ['IBM Plex Mono', 'monospace'],
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Sora', sans-serif; }
        .money { font-family: 'IBM Plex Mono', monospace; letter-spacing: -0.01em; }
        .eyebrow { font-family: 'IBM Plex Mono', monospace; font-size: 10px; text-transform: uppercase; letter-spacing: 0.18em; color: #7A7068; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#F7F5F0] font-body text-arena-ink antialiased">
    <?php
        $admin = auth()->user();
        $adminName = $admin->name ?? 'Super Admin';
        $initials = collect(explode(' ', trim($adminName)))->map(fn ($p) => strtoupper(substr($p, 0, 1)))->take(2)->implode('');
        $navItems = [
            ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => true, 'icon' => 'grid'],
            ['label' => 'Kelola Turnamen', 'href' => '#tournaments', 'active' => false, 'icon' => 'trophy'],
            ['label' => 'Verifikasi & Escrow', 'href' => '#status', 'active' => false, 'icon' => 'shield'],
            ['label' => 'Peserta', 'href' => '#', 'active' => false, 'icon' => 'users'],
            ['label' => 'Tim', 'href' => '#', 'active' => false, 'icon' => 'team'],
            ['label' => 'Transaksi', 'href' => '#activities', 'active' => false, 'icon' => 'receipt'],
            ['label' => 'Laporan', 'href' => '#', 'active' => false, 'icon' => 'chart'],
            ['label' => 'Pengaturan', 'href' => '#', 'active' => false, 'icon' => 'gear'],
        ];
    ?>

    <div class="flex min-h-screen">
        
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col bg-navy text-slate-300 transition-transform duration-300 lg:static lg:translate-x-0">
            <div class="flex h-14 items-center gap-2.5 border-b border-white/[0.07] px-5">
                <span class="grid h-8 w-8 place-items-center rounded-lg bg-white text-navy font-bold" style="font-family:'Sora',sans-serif;">A</span>
                <div class="leading-tight">
                    <p class="text-sm font-semibold tracking-tight text-white" style="font-family:'Sora',sans-serif;">ArenaHub</p>
                    <p class="text-[10px] uppercase tracking-[0.16em] text-slate-500">Admin Panel</p>
                </div>
            </div>

            <nav class="flex-1 space-y-0.5 overflow-y-auto px-3 py-4">
                <?php $__currentLoopData = $navItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <a href="<?php echo e($item['href']); ?>"
                       class="group relative flex items-center gap-3 rounded-md px-3 py-2 text-[12.5px] font-medium transition-colors <?php echo e($item['active'] ? 'bg-white/[0.07] text-white' : 'text-slate-400 hover:bg-white/[0.04] hover:text-slate-100'); ?>">
                        <?php if($item['active']): ?>
                            <span class="absolute left-0 top-1/2 h-4 w-0.5 -translate-y-1/2 rounded-full bg-arena-terra"></span>
                        <?php endif; ?>
                        <span class="grid h-5 w-5 place-items-center <?php echo e($item['active'] ? 'text-white' : 'text-slate-500 group-hover:text-slate-300'); ?>">
                            <?php switch($item['icon']):
                                case ('grid'): ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
                                    <?php break; ?>
                                <?php case ('trophy'): ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><path d="M8 4h8v5a4 4 0 0 1-8 0V4Z"/><path d="M8 6H5v1a3 3 0 0 0 3 3M16 6h3v1a3 3 0 0 1-3 3"/><path d="M12 13v4M9 20h6M10 20v-3h4v3"/></svg>
                                    <?php break; ?>
                                <?php case ('shield'): ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><path d="M12 3l7 3v5c0 4.5-3 7.5-7 9-4-1.5-7-4.5-7-9V6l7-3Z"/><path d="m9 12 2 2 4-4"/></svg>
                                    <?php break; ?>
                                <?php case ('users'): ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><circle cx="9" cy="8" r="3"/><path d="M3.5 19a5.5 5.5 0 0 1 11 0"/><path d="M16 6a3 3 0 0 1 0 6M21 19a5 5 0 0 0-4-4.9"/></svg>
                                    <?php break; ?>
                                <?php case ('team'): ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="9" r="3.2"/><path d="M6 20a6 6 0 0 1 12 0"/><path d="M4 10a2.4 2.4 0 1 0 0 .01M20 10a2.4 2.4 0 1 0 0 .01"/></svg>
                                    <?php break; ?>
                                <?php case ('receipt'): ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2V3Z"/><path d="M9 8h6M9 12h6"/></svg>
                                    <?php break; ?>
                                <?php case ('chart'): ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><path d="M4 20V6M4 20h16"/><path d="M8 16v-3M12 16V9M16 16v-6"/></svg>
                                    <?php break; ?>
                                <?php default: ?>
                                    <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M19.1 4.9 17 7M7 17l-2.1 2.1"/></svg>
                            <?php endswitch; ?>
                        </span>
                        <?php echo e($item['label']); ?>

                    </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </nav>

            <div class="border-t border-white/10 p-3">
                <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                    <span class="grid h-9 w-9 shrink-0 place-items-center rounded-full bg-white/15 text-xs font-bold text-white"><?php echo e($initials); ?></span>
                    <div class="min-w-0 flex-1 leading-tight">
                        <p class="truncate text-[13px] font-semibold text-white"><?php echo e($adminName); ?></p>
                        <p class="text-[10px] uppercase tracking-[0.12em] text-slate-400">Super Admin</p>
                    </div>
                </div>
                <form method="POST" action="<?php echo e(route('logout')); ?>">
                    <?php echo csrf_field(); ?>
                    <button type="submit" class="mt-1 flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-[13px] font-medium text-slate-300 transition-colors hover:bg-white/5 hover:text-white">
                        <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.6"><path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3"/><path d="M10 12H3M6 8l-4 4 4 4"/></svg>
                        Logout
                    </button>
                </form>
            </div>
        </aside>

        
        <div id="sidebar-overlay" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

        
        <div class="flex min-w-0 flex-1 flex-col">
            
            <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-[#EDE7DF] bg-[#FDFCFA]/90 px-4 backdrop-blur md:px-7">
                <button type="button" id="sidebar-toggle" class="grid h-9 w-9 place-items-center rounded-full border border-[#E7E0D8] text-arena-ink lg:hidden" aria-label="Buka menu">
                    <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.8"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
                </button>

                <div class="relative hidden max-w-sm flex-1 sm:block">
                    <svg viewBox="0 0 24 24" fill="none" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-arena-mute" stroke="currentColor" stroke-width="1.7"><circle cx="11" cy="11" r="7"/><path d="m20 20-3-3"/></svg>
                    <input type="search" id="admin-search" placeholder="Cari turnamen, peserta, atau tim…"
                        class="w-full rounded-full border border-[#E7E0D8] bg-white py-1.5 pl-9 pr-3 text-[12.5px] text-arena-ink placeholder:text-arena-mute focus:border-navy/30 focus:outline-none focus:ring-2 focus:ring-navy/[0.06]">
                </div>

                <div class="ml-auto flex items-center gap-1.5">
                    <button type="button" class="relative grid h-9 w-9 place-items-center rounded-full text-arena-mute transition-colors hover:bg-[#F2ECE4] hover:text-arena-ink" aria-label="Notifikasi">
                        <svg viewBox="0 0 24 24" fill="none" class="h-5 w-5" stroke="currentColor" stroke-width="1.6"><path d="M18 8a6 6 0 1 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21a2 2 0 0 0 4 0"/></svg>
                        <span class="absolute right-2.5 top-2 h-1.5 w-1.5 rounded-full bg-arena-terra"></span>
                    </button>

                    <div class="flex items-center gap-2 rounded-full py-1 pl-1 pr-1 sm:pr-2.5">
                        <span class="grid h-7 w-7 place-items-center rounded-full bg-[#1E2A38] text-[10px] font-bold text-white"><?php echo e($initials); ?></span>
                        <div class="hidden leading-tight sm:block">
                            <p class="text-[12px] font-semibold text-arena-ink"><?php echo e($adminName); ?></p>
                            <p class="text-[10px] text-arena-mute">Super Admin</p>
                        </div>
                        <svg viewBox="0 0 24 24" fill="none" class="hidden h-4 w-4 text-arena-mute sm:block" stroke="currentColor" stroke-width="1.8"><path d="m6 9 6 6 6-6"/></svg>
                    </div>
                </div>
            </header>

            <main class="flex-1">
                <?php echo $__env->yieldContent('content'); ?>
            </main>
        </div>
    </div>

    <script>
        (function () {
            var sidebar = document.getElementById('admin-sidebar');
            var overlay = document.getElementById('sidebar-overlay');
            var toggle = document.getElementById('sidebar-toggle');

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
            if (toggle) toggle.addEventListener('click', function () {
                if (sidebar.classList.contains('-translate-x-full')) openSidebar(); else closeSidebar();
            });
            if (overlay) overlay.addEventListener('click', closeSidebar);
            window.addEventListener('resize', function () {
                if (window.innerWidth >= 1024) { if (overlay) overlay.classList.add('hidden'); }
            });
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\layouts\admin.blade.php ENDPATH**/ ?>