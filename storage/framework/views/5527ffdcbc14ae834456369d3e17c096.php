<?php $__env->startSection('title', 'Pengaturan Akun - ArenaHub'); ?>

<?php
    $roleLabels = ['super_admin' => 'Super Admin', 'peserta' => 'Peserta', 'organizer' => 'Penyelenggara'];
    $roles = $user['roles'] ?? (isset($user['role']) ? [$user['role']] : []);
?>

<?php $__env->startSection('content'); ?>
    <div class="mx-auto max-w-3xl px-4 py-10">
        <h1 class="font-sora text-2xl font-extrabold md:text-3xl">Pengaturan Akun</h1>
        <p class="mt-1 text-sm text-charcoal-500">Kelola profil dan akses dashboard kamu.</p>

        <?php if($user): ?>
            <div class="mt-6 rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <div class="flex items-center gap-4">
                    <span class="grid h-14 w-14 place-items-center rounded-xl bg-sage font-sora text-lg font-bold text-white">
                        <?php echo e(strtoupper(mb_substr($user['name'], 0, 2))); ?>

                    </span>
                    <div>
                        <p class="font-sora text-lg font-bold"><?php echo e($user['name']); ?></p>
                        <p class="text-sm text-charcoal-500"><?php echo e($user['email']); ?></p>
                    </div>
                </div>

                <div class="mt-4 flex flex-wrap gap-2">
                    <?php $__currentLoopData = $roles; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $role): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <span class="rounded-md bg-cream px-2.5 py-1 text-xs font-semibold text-charcoal-500">
                            <?php echo e($roleLabels[$role] ?? $role); ?>

                        </span>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                    <p class="text-xs text-charcoal-400">Status E-Wallet</p>
                    <p class="mt-1 inline-flex items-center gap-1.5 text-sm font-semibold text-sage-700">
                        <span class="h-1.5 w-1.5 rounded-full bg-sage"></span> Terverifikasi
                    </p>
                    <p class="mt-2 text-xs text-charcoal-400">Saldo hadiah: <span class="font-semibold text-charcoal">Rp 350.000</span></p>
                </div>
                <div class="rounded-xl border border-black/5 bg-white p-4 shadow-sm">
                    <p class="text-xs text-charcoal-400">Poin ArenaHub</p>
                    <p class="mt-1 font-sora text-xl font-extrabold">1.240</p>
                    <p class="mt-2 text-xs text-charcoal-400">Level: <span class="font-semibold text-charcoal">Silver</span></p>
                </div>
            </div>

            <div class="mt-4 rounded-xl border border-black/5 bg-white p-5 shadow-sm">
                <p class="font-sora text-sm font-bold">Akses Dashboard</p>
                <div class="mt-3 grid grid-cols-1 gap-2 sm:grid-cols-3">
                    <?php if(in_array('super_admin', $roles, true)): ?>
                        <a href="<?php echo e(route('admin.dashboard')); ?>" class="rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-terracotta/40">Dashboard Admin</a>
                    <?php endif; ?>
                    <?php if(in_array('organizer', $roles, true)): ?>
                        <a href="<?php echo e(route('organizer.dashboard')); ?>" class="rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-terracotta/40">Dashboard Penyelenggara</a>
                    <?php endif; ?>
                    <?php if(in_array('peserta', $roles, true)): ?>
                        <a href="<?php echo e(route('peserta.dashboard')); ?>" class="rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-terracotta/40">Dashboard Peserta</a>
                    <?php endif; ?>
                </div>
                <a href="<?php echo e(route('turnamen-saya')); ?>" class="mt-2 block rounded-lg border border-black/10 bg-cream px-3 py-2.5 text-center text-sm font-semibold hover:border-terracotta/40">Turnamen Saya</a>
            </div>
        <?php else: ?>
            <div class="mt-6 rounded-xl border border-dashed border-black/15 bg-white p-12 text-center">
                <p class="font-sora text-lg font-bold">Kamu belum masuk</p>
                <p class="mt-1 text-sm text-charcoal-500">Masuk untuk mengatur profil dan melihat dashboard.</p>
                <a href="<?php echo e(route('signin')); ?>" class="mt-4 inline-block rounded-lg bg-terracotta px-4 py-2 text-sm font-semibold text-white hover:bg-terracotta-700">Masuk</a>
            </div>
        <?php endif; ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views\pages\profil.blade.php ENDPATH**/ ?>