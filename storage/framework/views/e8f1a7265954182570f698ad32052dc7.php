<?php $__env->startSection('title', 'Masuk - ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-md px-4 py-12">
        <div class="text-center">
            <h1 class="font-sora text-2xl font-extrabold">Masuk ke ArenaHub</h1>
            <p class="mt-1 text-sm text-charcoal-500">Ikuti turnamen atau kelola event kamu.</p>
        </div>

        <form method="POST" action="<?php echo e(route('signin')); ?>" id="signin-form" class="mt-6 space-y-4 rounded-xl border border-black/5 bg-white p-5 shadow-sm">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="rounded-lg bg-terracotta-50 px-3 py-2 text-sm text-terracotta"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <div>
                <label class="mb-1 block text-sm font-semibold">Email</label>
                <input type="text" name="email" id="email" value="<?php echo e(old('email')); ?>" required placeholder="email@arenahub.id"
                    class="w-full rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-sm outline-none transition focus:border-terracotta">
            </div>

            <div>
                <label class="mb-1 block text-sm font-semibold">Password</label>
                <input type="password" name="password" id="password" required placeholder="password"
                    class="w-full rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-sm outline-none transition focus:border-terracotta">
            </div>

            <button type="submit" class="w-full rounded-lg bg-terracotta px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-terracotta-700">
                Masuk
            </button>

            <p class="text-center text-sm text-charcoal-500">
                Belum punya akun? <a href="<?php echo e(route('signup')); ?>" class="font-semibold text-terracotta hover:underline">Daftar</a>
            </p>
        </form>

        
        <div class="mt-6 rounded-xl border border-black/5 bg-white p-5 shadow-sm">
            <p class="font-sora text-sm font-bold">Login Demo</p>
            <p class="mt-1 text-xs text-charcoal-400">Klik salah satu akun untuk langsung masuk.</p>

            <div class="mt-3 space-y-2">
                <button type="button" data-demo-email="admin@arenahub.id" data-demo-password="admin123"
                    class="flex w-full items-center gap-3 rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-left transition hover:border-terracotta/40">
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-terracotta text-xs font-bold text-white">SA</span>
                    <span class="flex-1">
                        <span class="block text-sm font-semibold">Super Admin</span>
                        <span class="block text-xs text-charcoal-400">admin@arenahub.id &middot; wadah dana</span>
                    </span>
                    <svg class="h-4 w-4 text-charcoal-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>

                <button type="button" data-demo-email="user@arenahub.id" data-demo-password="user123"
                    class="flex w-full items-center gap-3 rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-left transition hover:border-terracotta/40">
                    <span class="grid h-9 w-9 place-items-center rounded-lg bg-sage text-xs font-bold text-white">BS</span>
                    <span class="flex-1">
                        <span class="block text-sm font-semibold">User Biasa</span>
                        <span class="block text-xs text-charcoal-400">user@arenahub.id &middot; peserta &amp; penyelenggara</span>
                    </span>
                    <svg class="h-4 w-4 text-charcoal-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </button>
            </div>
        </div>
    </div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
    <script>
        (function () {
            var form = document.getElementById('signin-form');
            if (!form) return;

            document.querySelectorAll('[data-demo-email]').forEach(function (btn) {
                btn.addEventListener('click', function () {
                    document.getElementById('email').value = btn.dataset.demoEmail;
                    document.getElementById('password').value = btn.dataset.demoPassword;
                    form.submit();
                });
            });
        })();
    </script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\signin.blade.php ENDPATH**/ ?>