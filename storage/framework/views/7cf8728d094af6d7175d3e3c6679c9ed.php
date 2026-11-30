<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'ArenaHub - Platform Turnamen Esport'); ?></title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@500;600;700&family=Inter:wght@400;500;600;700&family=Manrope:wght@600;700;800&family=Sora:wght@500;600;700;800&display=swap" rel="stylesheet">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        cream: '#F7F3EE',
                        'cream-100': '#FCFAF7',
                        terracotta: { DEFAULT: '#C4453C', 50: '#FBEDEB', 100: '#F6DAD7', 600: '#C4453C', 700: '#A93830' },
                        sage: { DEFAULT: '#6B8F71', 50: '#EEF3EE', 100: '#DCE7DD', 600: '#6B8F71', 700: '#587860' },
                        charcoal: { DEFAULT: '#2C2622', 700: '#3A332E', 500: '#5B534C', 400: '#7A726A' },
                    },
                    fontFamily: {
                        sora: ['Sora', 'sans-serif'],
                        manrope: ['Manrope', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                        mono: ['IBM Plex Mono', 'monospace'],
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Sora', sans-serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .animate-ticker { animation: ticker 32s linear infinite; }
        .animate-ticker:hover { animation-play-state: paused; }
    </style>
</head>
<body class="min-h-screen bg-cream font-inter text-charcoal antialiased overflow-x-hidden">
    <?php
        $authUser = auth()->user();
        $user = $authUser ? [
            'name' => $authUser->name,
            'email' => $authUser->email,
            'role' => $authUser->role,
            'roles' => $authUser->roles ?: [$authUser->role],
        ] : session('user');
        $isAdmin = ($user['role'] ?? null) === 'super_admin';
        $roles = $user['roles'] ?? (isset($user['role']) ? [$user['role']] : []);
        $canOrganize = in_array('organizer', $roles, true);
        $canParticipate = in_array('peserta', $roles, true);
        $initials = strtoupper(mb_substr($user['name'] ?? 'A', 0, 2));
        $notifications = $authUser ? \App\Models\AppNotification::where('user_id', $authUser->id)->latest()->limit(5)->get() : collect();
        $unreadNotifications = $notifications->filter(fn ($n) => ! $n->read_at)->count();
    ?>

    <header class="sticky top-0 z-50 border-b border-black/5 bg-cream-100/95 backdrop-blur">
        <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-4 px-4">

            
            <a href="<?php echo e(route('home')); ?>" class="flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-lg bg-terracotta font-sora text-lg font-bold text-white shadow-sm">A</span>
                <span class="font-sora text-lg font-extrabold tracking-tight">Arena<span class="text-terracotta">Hub</span></span>
            </a>

            
            <nav class="hidden items-center gap-7 text-sm font-medium md:flex">
                <a href="<?php echo e(route('home')); ?>#semua-turnamen" class="text-charcoal-500 hover:text-charcoal">Turnamen</a>
                <a href="<?php echo e(route('cari-turnamen')); ?>" class="<?php echo e(request()->routeIs('cari-turnamen', 'detail-turnamen') ? 'text-terracotta' : 'text-charcoal-500 hover:text-charcoal'); ?>">Daftar Turnamen</a>
                <a href="<?php echo e(route('tentang')); ?>" class="<?php echo e(request()->routeIs('tentang') ? 'text-terracotta' : 'text-charcoal-500 hover:text-charcoal'); ?>">Tentang</a>
                <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="<?php echo e(request()->routeIs('paket-penyelenggara') ? 'text-terracotta' : 'text-charcoal-500 hover:text-charcoal'); ?>">Paket Penyelenggara</a>
            </nav>

            
            <div class="flex items-center gap-2">
                
                <div class="relative">
                    <button type="button" data-bell-toggle aria-label="Notifikasi"
                        class="relative grid h-10 w-10 place-items-center rounded-lg text-charcoal-500 hover:bg-black/5 hover:text-charcoal">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.7" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                        </svg>
                        <?php if($unreadNotifications > 0): ?>
                            <span class="absolute right-2 top-2 h-2 w-2 rounded-full bg-terracotta ring-2 ring-cream-100"></span>
                        <?php endif; ?>
                    </button>

                    <div data-bell-menu class="hidden absolute right-0 mt-2 w-80 rounded-xl border border-black/5 bg-white p-2 shadow-lg">
                        <p class="px-3 py-2 font-sora text-sm font-semibold">Notifikasi</p>
                        <div class="space-y-1">
                            <?php $__empty_1 = true; $__currentLoopData = $notifications; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $notification): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="rounded-lg px-3 py-2 <?php echo e($notification->read_at ? 'bg-cream/40' : 'bg-cream'); ?>">
                                    <p class="text-sm font-medium"><?php echo e($notification->title); ?></p>
                                    <p class="text-xs text-charcoal-400"><?php echo e($notification->message); ?></p>
                                    <p class="mt-0.5 text-[10px] text-charcoal-400"><?php echo e($notification->created_at->diffForHumans()); ?></p>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <p class="rounded-lg px-3 py-4 text-center text-xs text-charcoal-400">Belum ada notifikasi.</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <?php if($user): ?>
                    
                    <div class="relative">
                        <button type="button" data-profile-toggle
                            class="flex items-center gap-2 rounded-lg border border-black/10 bg-white py-1.5 pl-1.5 pr-2.5 text-sm font-medium hover:border-black/20">
                            <span class="grid h-7 w-7 place-items-center rounded-md bg-sage text-xs font-bold text-white"><?php echo e($initials); ?></span>
                            <span class="hidden max-w-[110px] truncate sm:block"><?php echo e($user['name']); ?></span>
                            <svg class="h-4 w-4 text-charcoal-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                            </svg>
                        </button>

                        <div data-profile-menu class="hidden absolute right-0 mt-2 w-60 rounded-xl border border-black/5 bg-white p-2 shadow-lg">
                            <div class="px-3 py-2">
                                <p class="truncate text-sm font-semibold"><?php echo e($user['name']); ?></p>
                                <p class="truncate text-xs text-charcoal-400"><?php echo e($user['email'] ?? ''); ?></p>
                            </div>
                            <div class="my-1 border-t border-black/5"></div>

                            <?php if($isAdmin): ?>
                                <a href="<?php echo e(route('admin.dashboard')); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-cream">
                                    <span class="h-1.5 w-1.5 rounded-full bg-terracotta"></span> Dashboard Admin
                                </a>
                            <?php endif; ?>
                            <?php if($canOrganize): ?>
                                <a href="<?php echo e(route('organizer.dashboard')); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-cream">
                                    <span class="h-1.5 w-1.5 rounded-full bg-sage"></span> Dashboard Penyelenggara
                                </a>
                            <?php endif; ?>
                            <?php if($canParticipate): ?>
                                <a href="<?php echo e(route('peserta.dashboard')); ?>" class="flex items-center gap-2 rounded-lg px-3 py-2 text-sm hover:bg-cream">
                                    <span class="h-1.5 w-1.5 rounded-full bg-charcoal-400"></span> Dashboard Peserta
                                </a>
                            <?php endif; ?>

                            <div class="my-1 border-t border-black/5"></div>
                            <a href="<?php echo e(route('profil')); ?>" class="block rounded-lg px-3 py-2 text-sm hover:bg-cream">Pengaturan Akun</a>

                            <form method="POST" action="<?php echo e(route('logout')); ?>">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="mt-0.5 block w-full rounded-lg px-3 py-2 text-left text-sm text-terracotta hover:bg-terracotta-50">Keluar</button>
                            </form>
                        </div>
                    </div>
                <?php else: ?>
                    <a href="<?php echo e(route('signin')); ?>" class="rounded-lg bg-terracotta px-4 py-2 text-sm font-semibold text-white hover:bg-terracotta-700">Masuk</a>
                <?php endif; ?>

                
                <button type="button" data-mobile-toggle aria-label="Menu"
                    class="grid h-10 w-10 place-items-center rounded-lg text-charcoal-500 hover:bg-black/5 md:hidden">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>
            </div>
        </div>

        
        <div data-mobile-menu class="hidden border-t border-black/5 bg-cream-100 px-4 py-3 md:hidden">
            <nav class="flex flex-col gap-1 text-sm font-medium">
                <a href="<?php echo e(route('home')); ?>#semua-turnamen" class="rounded-lg px-3 py-2 hover:bg-black/5">Turnamen</a>
                <a href="<?php echo e(route('cari-turnamen')); ?>" class="rounded-lg px-3 py-2 hover:bg-black/5">Daftar Turnamen</a>
                <a href="<?php echo e(route('tentang')); ?>" class="rounded-lg px-3 py-2 hover:bg-black/5">Tentang</a>
                <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="rounded-lg px-3 py-2 hover:bg-black/5">Paket Penyelenggara</a>
                <?php if($user): ?>
                    <?php if($isAdmin): ?><a href="<?php echo e(route('admin.dashboard')); ?>" class="rounded-lg px-3 py-2 hover:bg-black/5">Dashboard Admin</a><?php endif; ?>
                    <?php if($canOrganize): ?><a href="<?php echo e(route('organizer.dashboard')); ?>" class="rounded-lg px-3 py-2 hover:bg-black/5">Dashboard Penyelenggara</a><?php endif; ?>
                    <?php if($canParticipate): ?><a href="<?php echo e(route('peserta.dashboard')); ?>" class="rounded-lg px-3 py-2 hover:bg-black/5">Dashboard Peserta</a><?php endif; ?>
                    <a href="<?php echo e(route('profil')); ?>" class="rounded-lg px-3 py-2 hover:bg-black/5">Pengaturan Akun</a>
                <?php else: ?>
                    <a href="<?php echo e(route('signin')); ?>" class="rounded-lg px-3 py-2 text-terracotta">Masuk</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="min-h-[60vh]">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    <footer class="mt-16 border-t border-[#E8E0D6] bg-cream-100">
        <div class="mx-auto grid max-w-6xl gap-10 px-4 py-12 md:grid-cols-3">
            <div>
                <div class="flex items-center gap-2.5">
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-terracotta font-sora text-lg font-bold text-white">A</span>
                    <span class="font-sora text-lg font-extrabold tracking-tight">Arena<span class="text-terracotta">Hub</span></span>
                </div>
                <p class="mt-3 max-w-xs text-sm leading-relaxed text-charcoal-500">
                    Panggung turnamen esports Indonesia. Dana hadiah disimpan utuh di kantong escrow,
                    bracket diacak otomatis, verifikasi oleh admin.
                </p>
            </div>
            <div>
                <p class="font-sora text-sm font-semibold">Navigasi</p>
                <div class="mt-3 flex flex-col gap-2 text-sm text-charcoal-500">
                    <a href="<?php echo e(route('home')); ?>#semua-turnamen" class="hover:text-terracotta">Turnamen</a>
                    <a href="<?php echo e(route('tentang')); ?>" class="hover:text-terracotta">Tentang</a>
                    <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="hover:text-terracotta">Paket Penyelenggara</a>
                    <a href="<?php echo e(route('organizer.buat-turnamen')); ?>" class="hover:text-terracotta">Gelar Turnamen</a>
                </div>
            </div>
            <div>
                <p class="font-sora text-sm font-semibold">Kontak</p>
                <div class="mt-3 flex flex-col gap-2 text-sm text-charcoal-500">
                    <span>halo@arenahub.id</span>
                    <span>Jakarta, Indonesia</span>
                    <span>Senin–Sabtu, 09.00–21.00 WIB</span>
                </div>
            </div>
        </div>
        <div class="border-t border-black/5 py-5">
            <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-2 px-4 text-xs text-charcoal-400 sm:flex-row">
                <p>&copy; 2026 ArenaHub. Pay-per-tournament, tanpa langganan.</p>
                <p>Escrow · Verifikasi admin · Bracket otomatis</p>
            </div>
        </div>
    </footer>

    <script>
        (function () {
            function bindToggle(btnAttr, menuAttr) {
                var btn = document.querySelector('[' + btnAttr + ']');
                var menu = document.querySelector('[' + menuAttr + ']');
                if (!btn || !menu) return;
                btn.addEventListener('click', function (e) {
                    e.stopPropagation();
                    menu.classList.toggle('hidden');
                });
                document.addEventListener('click', function (e) {
                    if (!menu.contains(e.target) && !btn.contains(e.target)) {
                        menu.classList.add('hidden');
                    }
                });
            }
            bindToggle('data-profile-toggle', 'data-profile-menu');
            bindToggle('data-bell-toggle', 'data-bell-menu');
            bindToggle('data-mobile-toggle', 'data-mobile-menu');

            // animasi counter
            document.querySelectorAll('[data-counter]').forEach(function (el) {
                var target = parseInt(el.getAttribute('data-counter'), 10) || 0;
                var prefix = el.getAttribute('data-prefix') || '';
                var suffix = el.getAttribute('data-suffix') || '';
                var duration = 1400;
                var start = null;
                function step(ts) {
                    if (!start) start = ts;
                    var progress = Math.min((ts - start) / duration, 1);
                    var eased = 1 - Math.pow(1 - progress, 3);
                    var value = Math.floor(eased * target);
                    el.textContent = prefix + value.toLocaleString('id-ID') + suffix;
                    if (progress < 1) requestAnimationFrame(step);
                }
                requestAnimationFrame(step);
            });
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\layouts\app.blade.php ENDPATH**/ ?>