<?php $__env->startSection('title', 'Tentang ArenaHub — panggung turnamen esports Indonesia'); ?>
<?php $__env->startSection('description', 'ArenaHub dibangun untuk komunitas esports di seluruh Indonesia: turnamen rapi, escrow aman, dan hadiah yang benar-benar sampai ke juara.'); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $values = [
            ['icon' => 'shield', 'title' => 'Uang hadiah tidak dipegang tangan pribadi', 'body' => 'Biaya pendaftaran masuk kantong escrow ArenaHub. Admin baru mencairkan setelah juara ditetapkan, langsung ke e-wallet penerima.'],
            ['icon' => 'users', 'title' => 'Dibuat bersama komunitas', 'body' => 'Kami bekerja dengan penyelenggara komunitas esports di seluruh Indonesia, dari liga kampus sampai turnamen RT.'],
            ['icon' => 'handshake', 'title' => 'Transparan sejak awal', 'body' => 'Biaya platform terlihat sebelum kamu bayar. Tidak ada potongan diam-diam dari pool prize peserta.'],
        ];
        $steps = [
            ['step' => '01', 'title' => 'Peserta mendaftar', 'body' => 'Biaya pendaftaran dibayar ke kantong virtual turnamen, bukan ke rekening pribadi penyelenggara.'],
            ['step' => '02', 'title' => 'Admin mengunci dana', 'body' => 'Dana ditahan selama turnamen berjalan. Penyelenggara bisa melihat saldo, tapi tidak bisa menariknya.'],
            ['step' => '03', 'title' => 'Hadiah dicairkan', 'body' => 'Setelah juara ditetapkan, admin mencairkan 100% pool prize ke e-wallet juara.'],
        ];
    ?>

    <div class="mx-auto max-w-5xl px-5 md:px-8">
        <section class="pt-14 md:pt-20">
            <p class="eyebrow">Tentang ArenaHub</p>
            <h1 class="mt-4 max-w-2xl text-[2.4rem] font-semibold leading-[1.05] tracking-[-0.035em] md:text-[3.2rem]">
                Turnamen esports seharusnya tidak bikin panik.
            </h1>
            <p class="mt-6 max-w-xl text-[14.5px] leading-relaxed text-arena-mute">
                Selama ini menggelar turnamen berarti menagih uang ke puluhan orang, mencatat manual di
                spreadsheet, lalu berdebat soal siapa lawan siapa. ArenaHub merapikan semuanya: satu
                halaman turnamen, satu kantong dana, satu bracket yang diacak sekali klik.
            </p>
        </section>

        <section class="mt-14 grid gap-3.5 md:grid-cols-3">
            <?php $__currentLoopData = $values; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="rounded-xl border border-arena-line bg-white p-6">
                    <svg class="h-5 w-5 text-arena-terra" fill="none" viewBox="0 0 24 24" stroke-width="1.6" stroke="currentColor">
                        <?php if($value['icon'] === 'shield'): ?>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z" /><path stroke-linecap="round" stroke-linejoin="round" d="m9 12 2 2 4-4" />
                        <?php elseif($value['icon'] === 'users'): ?>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75" />
                        <?php else: ?>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z" />
                        <?php endif; ?>
                    </svg>
                    <h2 class="mt-4 text-[14.5px] font-medium leading-snug"><?php echo e($value['title']); ?></h2>
                    <p class="mt-2 text-[12.5px] leading-relaxed text-arena-mute"><?php echo e($value['body']); ?></p>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </section>

        <section class="mt-16 rounded-xl border border-arena-line bg-white p-7 md:p-10">
            <p class="eyebrow">Cara kerja escrow</p>
            <div class="mt-6 grid gap-8 md:grid-cols-3">
                <?php $__currentLoopData = $steps; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div>
                        <p class="money text-[11px] tracking-[0.2em] text-arena-terra"><?php echo e($item['step']); ?></p>
                        <p class="mt-2 text-[14px] font-medium"><?php echo e($item['title']); ?></p>
                        <p class="mt-1.5 text-[12.5px] leading-relaxed text-arena-mute"><?php echo e($item['body']); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>

        <section class="mt-16 grid gap-8 border-t border-arena-line pt-10 md:grid-cols-2">
            <div>
                <h2 class="text-[1.6rem] font-semibold tracking-[-0.03em]">Untuk siapa?</h2>
                <p class="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
                    Komunitas esports di seluruh Indonesia: liga kampus, komunitas Discord, kafe game,
                    sampai penyelenggara yang ingin naik kelas dari turnamen grup chat ke turnamen resmi.
                </p>
            </div>
            <div>
                <h2 class="text-[1.6rem] font-semibold tracking-[-0.03em]">Game yang didukung</h2>
                <p class="mt-3 text-[13.5px] leading-relaxed text-arena-mute">
                    Mobile Legends (1v1, 5v5), Valorant (5v5), dan eFootball (1v1, 2v2). Format bracket
                    selalu sistem gugur dengan upper dan lower bracket.
                </p>
            </div>
        </section>

        <section class="mt-14 flex flex-col items-start justify-between gap-5 rounded-xl bg-arena-ink px-7 py-10 md:flex-row md:items-center md:px-10">
            <div>
                <p class="font-mono text-[10px] uppercase tracking-[0.2em] text-arena-cream/50">Siap jadi mitra</p>
                <h2 class="mt-2 max-w-md text-[1.6rem] font-semibold leading-tight text-arena-cream">Bawa komunitasmu ke ArenaHub.</h2>
            </div>
            <a href="<?php echo e(route('paket-penyelenggara')); ?>" class="inline-flex items-center gap-2 rounded-lg bg-arena-cream px-5 py-3 text-[13.5px] font-medium text-arena-ink transition-colors hover:bg-white">
                Lihat Paket Penyelenggara
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10v10M7 17 17 7" />
                </svg>
            </a>
        </section>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/pages/public/tentang.blade.php ENDPATH**/ ?>