<?php $__env->startSection('title', 'Masuk — ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-md px-5 py-12 md:py-16">
        <div class="text-center">
            <p class="eyebrow">Masuk</p>
            <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em]">Masuk ke ArenaHub</h1>
            <p class="mt-2 text-[13px] text-arena-mute">Ikuti turnamen atau kelola event kamu.</p>
        </div>

        <form method="POST" action="<?php echo e(route('signin')); ?>" id="signin-form" class="mt-6 space-y-4 rounded-xl border border-arena-line bg-white p-6">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="rounded-lg border border-arena-terra/30 bg-arena-terra/5 px-3 py-2 text-[12.5px] text-[#9C322B]"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <div>
                <label class="mb-1.5 block text-[12px] font-medium">Email</label>
                <input type="text" name="email" id="email" value="<?php echo e(old('email')); ?>" required placeholder="email@arenahub.id"
                    class="h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none transition focus:border-arena-ink/30">
            </div>

            <div>
                <label class="mb-1.5 block text-[12px] font-medium">Password</label>
                <input type="password" name="password" id="password" required placeholder="password"
                    class="h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none transition focus:border-arena-ink/30">
            </div>

            <button type="submit" class="w-full rounded-lg bg-arena-ink px-4 py-2.5 text-[13px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90">
                Masuk
            </button>

            <p class="text-center text-[12.5px] text-arena-mute">
                Belum punya akun? <a href="<?php echo e(route('signup')); ?>" class="font-medium text-arena-terra hover:underline">Daftar</a>
            </p>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/auth/signin.blade.php ENDPATH**/ ?>