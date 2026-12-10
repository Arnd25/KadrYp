<div class="flex justify-between items-center bg-white p-3 rounded-2xl">
    <a class="font-bold text-2xl text-accent" href="<?php echo e(route('home')); ?>">КАДР</a>
    <nav class="flex items-center font-semibold gap-6 text-[#878787] text-lg">
        <a class="<?php echo e(request()->routeIs('home') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200'); ?>" href="<?php echo e(route('home')); ?>">Главная</a>
        <a class="<?php echo e(request()->routeIs('halls*') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200'); ?>" href="<?php echo e(route('halls.index')); ?>">Залы</a>
        <a class="<?php echo e(request()->routeIs('photographer*') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200'); ?>" href="<?php echo e(route('photographers')); ?>">Фотографы</a>
        <a class="<?php echo e(request()->routeIs('booking*') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200'); ?>" href="<?php echo e(route('booking')); ?>">Бронирование</a>
        <a class="<?php echo e(request()->routeIs('rules') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200'); ?>" href="<?php echo e(route('rules')); ?>">Правила</a>
    </nav>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()): ?>
        <div class="flex gap-4">
            <a class="px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-xl" href="<?php echo e(route('profile.home')); ?>"><?php echo e(auth()->user()->name); ?></a>

        </div>
    <?php else: ?>
        <a class="px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-xl" href="<?php echo e(route('auth.view')); ?>">Авторизация</a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH C:\OSPanel\home\KadrYp\resources\views/components/layout/header/navigation.blade.php ENDPATH**/ ?>