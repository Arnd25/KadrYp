<?php
    $isPhotographer = auth()->user()?->role === \App\UserRoles::Photographer;
?>

<div class="bg-white border-[#CECECE] rounded-xl p-5 flex flex-col gap-2.5 col-span-2 h-fit">
    <a href="<?php echo e(route('profile.home')); ?>"
       class="w-full text-lg <?php echo e(request()->routeIs('profile.home') ? 'text-accent font-semibold bg-indigo-200 rounded-md p-2' : 'text-gray-500 hover:text-accent px-2'); ?>">
        Профиль
    </a>

    <a href="<?php echo e(route('profile.bookings')); ?>"
       class="w-full text-lg <?php echo e(request()->routeIs('profile.bookings*') ? 'text-accent font-semibold bg-indigo-200 rounded-md p-2' : 'text-gray-500 hover:text-accent px-2'); ?>">
        Бронирования
    </a>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isPhotographer): ?>
        <a href="<?php echo e(route('profile.albums')); ?>"
           class="w-full text-lg <?php echo e(request()->routeIs('profile.albums') ? 'text-accent font-semibold bg-indigo-200 rounded-md p-2' : 'text-gray-500 hover:text-accent px-2'); ?>">
            Альбомы
        </a>

        <a href="<?php echo e(route('profile.portfolio')); ?>"
           class="w-full text-lg <?php echo e(request()->routeIs('profile.portfolio') ? 'text-accent font-semibold bg-indigo-200 rounded-md p-2' : 'text-gray-500 hover:text-accent px-2'); ?>">
            Портфолио
        </a>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    <form action="<?php echo e(route('logout')); ?>" class="border-t-gray-400 border-t-2 pt-3" method="POST">
        <?php echo csrf_field(); ?>
        <button type="submit"
                class="px-4 py-3 bg-red-200 text-red-900 cursor-pointer w-full font-semibold text-sm rounded-sm flex">
            Выйти
        </button>
    </form>
</div>
<?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\resources\views/components/profile-navigation.blade.php ENDPATH**/ ?>