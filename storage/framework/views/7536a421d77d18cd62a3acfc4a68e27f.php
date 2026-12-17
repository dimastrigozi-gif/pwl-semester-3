<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'ArenaHub — Turnamen esports yang dikelola rapi'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('description', 'ArenaHub adalah platform turnamen esports Indonesia: gelar turnamen Mobile Legends, Valorant, dan eFootball dengan escrow aman dan bracket otomatis.'); ?>">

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
                        cream: { DEFAULT: '#F7F3EE', 100: '#FCFAF7' },
                        line: '#E7E0D8',
                        terracotta: { DEFAULT: '#C4453C', 50: '#FBEDEB', 100: '#F6DAD7', 600: '#C4453C', 700: '#AF3A32' },
                        sage: { DEFAULT: '#6B8F71', 50: '#EEF3EE', 100: '#DCE7DD', 600: '#6B8F71', 700: '#587860' },
                        charcoal: { DEFAULT: '#2C2622', 700: '#3A332E', 500: '#5B534C', 400: '#7A7068' },
                    },
                    fontFamily: {
                        heading: ['Sora', 'sans-serif'],
                        body: ['Inter', 'sans-serif'],
                        sora: ['Sora', 'sans-serif'],
                        inter: ['Inter', 'sans-serif'],
                        mono: ['IBM Plex Mono', 'monospace'],
                    },
                    borderRadius: {
                        lg: '0.5rem',
                        md: '0.375rem',
                        sm: '0.25rem',
                    },
                    keyframes: {
                        'fade-up': { from: { opacity: '0', transform: 'translateY(14px)' }, to: { opacity: '1', transform: 'translateY(0)' } },
                        'fade-in': { from: { opacity: '0' }, to: { opacity: '1' } },
                    },
                },
            },
        };
    </script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        h1, h2, h3, h4, .font-display { font-family: 'Sora', sans-serif; }
        .eyebrow { font-family: 'IBM Plex Mono', monospace; font-size: 10px; text-transform: uppercase; letter-spacing: 0.18em; color: #7A7068; }
        .money { font-family: 'IBM Plex Mono', monospace; letter-spacing: -0.01em; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .scrollbar-hide::-webkit-scrollbar { display: none; }
        .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
        @keyframes ticker { from { transform: translateX(0); } to { transform: translateX(-50%); } }
        .animate-ticker { animation: ticker 32s linear infinite; }
        .animate-ticker:hover { animation-play-state: paused; }
        @keyframes fadeUp { from { opacity: 0; transform: translateY(14px); } to { opacity: 1; transform: translateY(0); } }
        .fade-up { animation: fadeUp 0.7s cubic-bezier(0.22, 1, 0.36, 1) both; }
        [x-cloak] { display: none !important; }
    </style>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.1/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-[#F7F5F0] font-body text-arena-ink antialiased overflow-x-hidden">
    <div class="flex min-h-screen flex-col">
        <?php if (isset($component)) { $__componentOriginal8f2ea879bb839bb3b4f2f7b50b356091 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal8f2ea879bb839bb3b4f2f7b50b356091 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navigation.navbar','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.navbar'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal8f2ea879bb839bb3b4f2f7b50b356091)): ?>
<?php $attributes = $__attributesOriginal8f2ea879bb839bb3b4f2f7b50b356091; ?>
<?php unset($__attributesOriginal8f2ea879bb839bb3b4f2f7b50b356091); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal8f2ea879bb839bb3b4f2f7b50b356091)): ?>
<?php $component = $__componentOriginal8f2ea879bb839bb3b4f2f7b50b356091; ?>
<?php unset($__componentOriginal8f2ea879bb839bb3b4f2f7b50b356091); ?>
<?php endif; ?>

        <main class="flex-1">
            <?php if(session('status')): ?>
                <div class="mx-auto mt-4 max-w-6xl px-5 md:px-8">
                    <div class="rounded-lg border border-arena-sage/30 bg-arena-sage/10 px-4 py-3 text-[13px] text-[#42664A]"><?php echo e(session('status')); ?></div>
                </div>
            <?php endif; ?>
            <?php if(session('success')): ?>
                <div class="mx-auto mt-4 max-w-6xl px-5 md:px-8">
                    <div class="rounded-lg border border-arena-sage/30 bg-arena-sage/10 px-4 py-3 text-[13px] text-[#42664A]"><?php echo e(session('success')); ?></div>
                </div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="mx-auto mt-4 max-w-6xl px-5 md:px-8">
                    <div class="rounded-lg border border-arena-terra/30 bg-arena-terra/5 px-4 py-3 text-[13px] text-[#9C322B]"><?php echo e(session('error')); ?></div>
                </div>
            <?php endif; ?>
            <?php echo $__env->yieldContent('content'); ?>
        </main>

        <?php if (isset($component)) { $__componentOriginal901074e185567f5f1d92866b8152d9bb = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal901074e185567f5f1d92866b8152d9bb = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.navigation.footer','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('navigation.footer'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal901074e185567f5f1d92866b8152d9bb)): ?>
<?php $attributes = $__attributesOriginal901074e185567f5f1d92866b8152d9bb; ?>
<?php unset($__attributesOriginal901074e185567f5f1d92866b8152d9bb); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal901074e185567f5f1d92866b8152d9bb)): ?>
<?php $component = $__componentOriginal901074e185567f5f1d92866b8152d9bb; ?>
<?php unset($__componentOriginal901074e185567f5f1d92866b8152d9bb); ?>
<?php endif; ?>
    </div>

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
<?php /**PATH C:\Users\ASUS\Projects\turnamen-esport\project-semester-3-arena-hub\resources\views/layouts/app.blade.php ENDPATH**/ ?>