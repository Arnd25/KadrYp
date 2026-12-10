<footer class="bg-black-background py-12 mt-auto text-white">
    <?php if (isset($component)) { $__componentOriginalf79b4dba555e8b4113e3494d784cf4e9 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9 = $attributes; } ?>
<?php $component = App\View\Components\Container::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('container'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Container::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

        <div class="flex justify-between">
            <div>
                <a href="<?php echo e(route('home')); ?>" class="text-3xl font-bold tracking-wider text-white transition hover:text-accent">
                    КАДР
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-gray-dark">
                    Создаём пространство, где каждый кадр становится историей.
                    Арендуйте стильные фотозалы, воплощайте творческие идеи
                    и сохраняйте самые яркие моменты вместе с нами.
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="mb-2 text-lg font-semibold">Разделы</h3>
                <a href="<?php echo e(route('halls.index')); ?>" class="w-fit text-sm text-gray-dark transition hover:text-white">Залы</a>
                <a href="<?php echo e(route('photographers')); ?>" class="w-fit text-sm text-gray-dark transition hover:text-white">Фотографы</a>
                <a href="<?php echo e(route('booking')); ?>" class="w-fit text-sm text-gray-dark transition hover:text-white">Бронирование</a>
                <a href="<?php echo e(route('rules')); ?>" class="w-fit text-sm text-gray-dark transition hover:text-white">Правила</a>
                <a href="mailto:maild@mail.com" class="w-fit text-sm text-gray-dark transition hover:text-white">Связаться с нами</a>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="mb-2 text-lg font-semibold">Контакты</h3>
                <a href="tel:+72342742323" class="w-fit text-sm text-gray-dark transition hover:text-white">+7 (234) 274 23 23</a>
                <a href="mailto:maild@mail.com" class="w-fit text-sm text-gray-dark transition hover:text-white">maild@mail.com</a>
                <p class="text-sm leading-relaxed text-gray-dark">400078 г. Волгоград, Козловская, дом 58, 2 (этаж)</p>
                <p class="text-sm text-gray-dark">с 9:00 до 22:00</p>
            </div>
        </div>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9)): ?>
<?php $attributes = $__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9; ?>
<?php unset($__attributesOriginalf79b4dba555e8b4113e3494d784cf4e9); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalf79b4dba555e8b4113e3494d784cf4e9)): ?>
<?php $component = $__componentOriginalf79b4dba555e8b4113e3494d784cf4e9; ?>
<?php unset($__componentOriginalf79b4dba555e8b4113e3494d784cf4e9); ?>
<?php endif; ?>
</footer>
<?php /**PATH C:\OSPanel\home\KadrYp\resources\views/components/layout/footer.blade.php ENDPATH**/ ?>