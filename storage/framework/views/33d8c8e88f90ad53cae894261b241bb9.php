<?php
    $authUser = auth()->user();
    $user = $authUser ? [
        'id' => $authUser->id,
        'name' => $authUser->name,
        'email' => $authUser->email,
        'role' => $authUser->role,
        'roles' => $authUser->roles ?: [$authUser->role],
    ] : session('user');
    $isAdmin = ($user['role'] ?? null) === 'super_admin';
    $roles = $user['roles'] ?? (isset($user['role']) ? [$user['role']] : []);
    $canOrganize = in_array('organizer', $roles, true) || $isAdmin;
    $canParticipate = in_array('peserta', $roles, true);

    $nameParts = preg_split('/\s+/', trim($user['name'] ?? 'Arena Hub'));
    $initials = strtoupper(mb_substr($nameParts[0] ?? 'A', 0, 1) . (count($nameParts) > 1 ? mb_substr(end($nameParts), 0, 1) : ''));

    $roleKey = $user['role'] ?? null;
    $roleLabel = match ($roleKey) {
        'super_admin' => 'Super Admin',
        'admin' => 'Super Admin',
        'organizer' => 'Multi-Role',
        'peserta' => 'Multi-Role',
        default => 'Multi-Role',
    };

    $notifications = [];
    $unreadNotifications = 0;
?>

<header class="sticky top-0 z-50 border-b border-white/40 bg-[#F7F5F0]/80 shadow-[0_4px_30px_rgba(0,0,0,0.03)] backdrop-blur-md">
    <div class="mx-auto flex h-16 max-w-6xl items-center justify-between gap-6 px-6 md:px-8 lg:px-10">
        <div class="flex items-center gap-8">
            
            <a href="<?php echo e(route('home')); ?>" class="group flex items-center gap-2.5">
                <span class="grid h-9 w-9 place-items-center rounded-[11px] bg-arena-ink transition-transform duration-300 group-hover:-rotate-6">
                    <svg width="18" height="18" viewBox="0 0 18 18" fill="none" aria-hidden="true">
                        <path d="M2 15.5 9 2.5l7 13" stroke="#F7F3EE" stroke-width="1.8" stroke-linecap="round" />
                        <path d="M6 12h6" stroke="#C4453C" stroke-width="1.8" stroke-linecap="round" />
                    </svg>
                </span>
                <span class="font-heading text-[17px] font-semibold tracking-[-0.03em] text-arena-ink">arena<span class="text-arena-terra">hub</span></span>
            </a>

            
            <nav class="hidden items-center gap-7 md:flex">
                <a href="<?php echo e(route('daftar-turnamen')); ?>" class="text-[13.5px] text-arena-ink/70 transition-colors hover:text-arena-ink <?php echo e(request()->routeIs('daftar-turnamen') ? 'font-medium text-arena-ink' : ''); ?>">Daftar Turnamen</a>
                <a href="<?php echo e(route('tentang')); ?>" class="text-[13.5px] text-arena-ink/70 transition-colors hover:text-arena-ink <?php echo e(request()->routeIs('tentang') ? 'font-medium text-arena-ink' : ''); ?>">Tentang</a>
                <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="text-[13.5px] text-arena-ink/70 transition-colors hover:text-arena-ink <?php echo e(request()->routeIs('paket-penyelenggara') ? 'font-medium text-arena-ink' : ''); ?>">Paket Penyelenggara</a>
            </nav>
        </div>

        
        <div class="flex items-center gap-1.5">
            
            <div class="relative">
                <button type="button" data-bell-toggle aria-label="Notifikasi"
                    class="relative grid h-9 w-9 place-items-center rounded-lg text-arena-ink/70 transition-colors hover:bg-arena-sand hover:text-arena-ink">
                    <svg class="h-[17px] w-[17px]" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 0 0 5.454-1.31A8.967 8.967 0 0 1 18 9.75V9A6 6 0 0 0 6 9v.75a8.967 8.967 0 0 1-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 0 1-5.714 0m5.714 0a3 3 0 1 1-5.714 0" />
                    </svg>
                    <span id="nav-notif-badge" style="display:none;" class="absolute right-1.5 top-1.5 h-4 min-w-4 place-items-center rounded-full bg-arena-terra px-1 font-mono text-[8.5px] font-semibold text-white">0</span>
                </button>

                <div data-bell-menu class="hidden absolute right-0 mt-2 w-80 overflow-hidden rounded-xl border border-arena-line bg-white shadow-[0_24px_60px_-30px_rgba(44,38,34,0.5)]">
                    <p class="border-b border-arena-line px-4 py-3 font-mono text-[10px] uppercase tracking-[0.18em] text-arena-mute">Notifikasi</p>
                    <div id="nav-notif-list" class="max-h-80 overflow-y-auto">
                        <p class="px-4 py-6 text-center text-[12px] text-arena-mute">Belum ada notifikasi baru.</p>
                    </div>
                </div>
            </div>

            <?php if($user): ?>
                
                <div class="relative">
                    <button type="button" data-profile-toggle
                        class="flex items-center gap-2 rounded-lg border border-transparent py-1 pl-1 pr-2 transition-colors hover:border-arena-line hover:bg-white">
                        <span class="grid h-8 w-8 place-items-center rounded-lg bg-arena-ink font-mono text-[11px] font-medium text-arena-cream"><?php echo e($initials); ?></span>
                        <span class="hidden text-left sm:block">
                            <span class="block text-[12.5px] font-medium leading-tight"><?php echo e($user['name']); ?></span>
                            <span class="block text-[10.5px] leading-tight text-arena-mute"><?php echo e($roleLabel); ?></span>
                        </span>
                        <svg class="h-3.5 w-3.5 text-arena-mute" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5" />
                        </svg>
                    </button>

                    <div data-profile-menu class="hidden absolute right-0 mt-2 w-60 overflow-hidden rounded-xl border border-arena-line bg-white shadow-[0_24px_60px_-30px_rgba(44,38,34,0.5)]">
                        <div class="border-b border-arena-line px-4 py-3">
                            <p class="text-[13px] font-medium"><?php echo e($user['name']); ?></p>
                            <p class="text-[11px] text-arena-mute"><?php echo e($user['email'] ?? ''); ?></p>
                        </div>

                        <a href="<?php echo e($user['role'] === 'super_admin' ? route('admin.dashboard') : (in_array($user['role'], ['organizer', 'penyelenggara'], true) ? route('penyelenggara.dashboard') : route('profil'))); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] transition-colors hover:bg-arena-cream">
                            <span class="h-1.5 w-1.5 rounded-full bg-arena-terra"></span> Dashboard
                        </a>

                        <a href="<?php echo e(route('profil')); ?>" class="flex items-center gap-2.5 px-4 py-2.5 text-[13px] transition-colors hover:bg-arena-cream">Pengaturan Akun</a>

                        <div class="border-t border-slate-100 my-1"></div>
                        <form method="POST" action="<?php echo e(route('logout')); ?>" onsubmit="localStorage.removeItem('user');localStorage.removeItem('role');localStorage.removeItem('token');">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="flex items-center gap-2 px-4 py-2.5 text-sm font-medium text-red-600 hover:bg-red-50 transition-colors cursor-pointer w-full text-left">
                                <svg viewBox="0 0 24 24" fill="none" class="h-4 w-4" stroke="currentColor" stroke-width="1.8"><path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/><path d="M10 17l5-5-5-5"/><path d="M15 12H3"/></svg>
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            <?php else: ?>
                <a href="<?php echo e(route('login')); ?>" class="ml-1 hidden rounded-lg bg-arena-ink px-4 py-2 text-[13px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90 sm:inline-flex">Masuk</a>
            <?php endif; ?>

            
            <button type="button" data-mobile-toggle aria-label="Menu"
                class="grid h-9 w-9 place-items-center rounded-lg text-arena-ink md:hidden">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>
        </div>
    </div>

    
    <div data-mobile-menu class="hidden overflow-hidden border-t border-arena-line bg-arena-cream md:hidden">
        <div class="space-y-1 px-5 py-4">
            <a href="<?php echo e(route('daftar-turnamen')); ?>" class="block rounded-lg px-3 py-2.5 text-sm text-arena-ink/80 hover:bg-white">Daftar Turnamen</a>
            <a href="<?php echo e(route('tentang')); ?>" class="block rounded-lg px-3 py-2.5 text-sm text-arena-ink/80 hover:bg-white">Tentang</a>
            <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="block rounded-lg px-3 py-2.5 text-sm text-arena-ink/80 hover:bg-white">Paket Penyelenggara</a>
            <?php if(! $user): ?>
                <a href="<?php echo e(route('login')); ?>" class="mt-2 block rounded-lg bg-arena-ink px-3 py-2.5 text-center text-sm font-medium text-arena-cream">Masuk</a>
            <?php else: ?>
                <a href="<?php echo e($user['role'] === 'super_admin' ? route('admin.dashboard') : (in_array($user['role'], ['organizer', 'penyelenggara'], true) ? route('penyelenggara.dashboard') : route('profil'))); ?>" class="mt-2 block rounded-lg bg-arena-ink px-3 py-2.5 text-center text-sm font-medium text-arena-cream">Dashboard</a>
            <?php endif; ?>
        </div>
    </div>
</header>

<script>
    (function () {
        function readNotifs() {
            var list;
            try {
                list = JSON.parse(localStorage.getItem('notifications') || '[]');
            } catch (e) {
                list = [];
            }
            return Array.isArray(list) ? list : [];
        }

        function organizerNotifs() {
            return readNotifs().filter(function (n) {
                return n && n.role === 'PENYELENGGARA';
            });
        }

        function esc(value) {
            return String(value == null ? '' : value).replace(/[&<>"']/g, function (c) {
                return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
            });
        }

        function renderBadge() {
            var badge = document.getElementById('nav-notif-badge');
            if (!badge) return;
            var unread = organizerNotifs().filter(function (n) { return !n.isRead; }).length;
            if (unread > 0) {
                badge.textContent = unread > 9 ? '9+' : String(unread);
                badge.style.display = 'grid';
            } else {
                badge.style.display = 'none';
            }
        }

        function renderList() {
            var listEl = document.getElementById('nav-notif-list');
            if (!listEl) return;
            var items = organizerNotifs().sort(function (a, b) {
                return (b.id || 0) - (a.id || 0);
            });
            if (!items.length) {
                listEl.innerHTML = '<p class="px-4 py-6 text-center text-[12px] text-arena-mute">Belum ada notifikasi baru.</p>';
                return;
            }
            listEl.innerHTML = items.map(function (n) {
                var unread = !n.isRead;
                return '<div class="block w-full border-b border-arena-line/70 px-4 py-3 text-left last:border-0 ' + (unread ? 'bg-arena-cream/40' : '') + '">'
                    + '<span class="flex items-start gap-2">'
                    + (unread ? '<span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-arena-terra"></span>' : '')
                    + '<span class="min-w-0">'
                    + '<span class="block text-[12.5px] font-medium text-arena-ink">' + esc(n.title) + '</span>'
                    + '<span class="mt-0.5 block text-[11.5px] leading-relaxed text-arena-mute">' + esc(n.message) + '</span>'
                    + '<span class="mt-1 block font-mono text-[9.5px] uppercase tracking-wide text-arena-mute">' + esc(n.time) + '</span>'
                    + '</span></span></div>';
            }).join('');
        }

        function markRead() {
            var all = readNotifs();
            var changed = false;
            all.forEach(function (n) {
                if (n && n.role === 'PENYELENGGARA' && !n.isRead) {
                    n.isRead = true;
                    changed = true;
                }
            });
            if (changed) localStorage.setItem('notifications', JSON.stringify(all));
        }

        var bell = document.querySelector('[data-bell-toggle]');
        if (bell) {
            bell.addEventListener('click', function () {
                markRead();
                renderBadge();
                renderList();
            });
        }

        renderBadge();
        renderList();

        window.addEventListener('storage', function (e) {
            if (e.key === 'notifications') {
                renderBadge();
                renderList();
            }
        });
        document.addEventListener('visibilitychange', function () {
            if (!document.hidden) {
                renderBadge();
                renderList();
            }
        });
    })();
</script>

<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/components/navigation/navbar.blade.php ENDPATH**/ ?>