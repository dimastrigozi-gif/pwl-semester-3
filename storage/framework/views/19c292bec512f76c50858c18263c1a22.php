<?php $__env->startSection('title', 'Daftar — ArenaHub'); ?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-md px-5 py-12 md:py-16">
        <div class="text-center">
            <p class="eyebrow">Daftar</p>
            <h1 class="mt-2 text-[1.9rem] font-semibold tracking-[-0.03em]">Buat Akun</h1>
            <p class="mt-2 text-[13px] text-arena-mute">Satu akun untuk ikut turnamen sekaligus bikin event.</p>
        </div>

        <form method="POST" action="<?php echo e(route('signup')); ?>" class="mt-6 space-y-4 rounded-xl border border-arena-line bg-white p-6">
            <?php echo csrf_field(); ?>

            <?php if($errors->any()): ?>
                <div class="rounded-lg border border-arena-terra/30 bg-arena-terra/5 px-3 py-2 text-[12.5px] text-[#9C322B]"><?php echo e($errors->first()); ?></div>
            <?php endif; ?>

            <?php
                $inputClass = 'h-10 w-full rounded-lg border border-arena-line bg-arena-cream/40 px-3 text-[13px] outline-none transition focus:border-arena-ink/30';
                $labelClass = 'mb-1.5 block text-[12px] font-medium';
            ?>

            <div>
                <label class="<?php echo e($labelClass); ?>">Nama</label>
                <input type="text" name="name" value="<?php echo e(old('name')); ?>" required placeholder="Nama lengkap" class="<?php echo e($inputClass); ?>">
            </div>

            <div>
                <label class="<?php echo e($labelClass); ?>">Username</label>
                <input type="text" name="username" value="<?php echo e(old('username')); ?>" required placeholder="username" class="<?php echo e($inputClass); ?>">
            </div>

            <div>
                <label class="<?php echo e($labelClass); ?>">Email</label>
                <input type="email" name="email" value="<?php echo e(old('email')); ?>" required placeholder="email@arenahub.id" class="<?php echo e($inputClass); ?>">
            </div>

            <div>
                <label class="<?php echo e($labelClass); ?>">Password</label>
                <input type="password" name="password" required placeholder="password" class="<?php echo e($inputClass); ?>">
            </div>

            <div>
                <label class="<?php echo e($labelClass); ?>">Daftar Sebagai</label>
                <select name="role" class="<?php echo e($inputClass); ?>">
                    <option value="peserta" <?php echo e(old('role') === 'peserta' ? 'selected' : ''); ?>>Peserta</option>
                    <option value="organizer" <?php echo e(old('role') === 'organizer' ? 'selected' : ''); ?>>Penyelenggara</option>
                </select>
                <p class="mt-1.5 text-[11px] text-arena-mute">Akun tetap bisa dipakai sebagai peserta maupun penyelenggara.</p>
            </div>

            <button type="submit" class="w-full rounded-lg bg-arena-ink px-4 py-2.5 text-[13px] font-medium text-arena-cream transition-colors hover:bg-arena-ink/90">
                Daftar
            </button>

            <p class="text-center text-[12.5px] text-arena-mute">
                Sudah punya akun? <a href="<?php echo e(route('signin')); ?>" class="font-medium text-arena-terra hover:underline">Masuk</a>
            </p>
        </form>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/auth/signup.blade.php ENDPATH**/ ?>