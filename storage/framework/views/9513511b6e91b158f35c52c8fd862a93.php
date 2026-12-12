
<?php if (isset($component)) { $__componentOriginal23a33f287873b564aaf305a1526eada4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal23a33f287873b564aaf305a1526eada4 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layout','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layout'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    <section class="py-6 sm:py-8 md:py-10">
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


            
            <div class="flex flex-col gap-5 rounded-xl border border-[#E6E6E6] bg-white p-4 sm:p-5 md:gap-6 md:p-6">

                <h1 class="text-3xl font-bold leading-tight text-[#121212] sm:text-4xl md:text-5xl">
                    <?php echo e($photographer->user->name); ?>

                </h1>

                <div class="flex flex-col-reverse gap-6 md:flex-row md:items-start md:justify-between md:gap-8 lg:gap-12">

                    
                    <div class="flex min-w-0 flex-1 flex-col gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-[#121212] sm:text-3xl">
                                Обо мне
                            </h2>

                            <p class="mt-2 text-base leading-relaxed text-[#2B2B2B] sm:text-lg">
                                <?php echo e($photographer->about); ?>

                            </p>
                        </div>

                        
                        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3">
                            <div class="flex flex-col items-center justify-center rounded-lg border border-[#EEEEEE] px-2 py-4 text-center">
                                <span class="text-xl font-semibold sm:text-2xl">
                                    <?php echo e($photographer->albums->count()); ?>

                                </span>
                                <span class="text-sm text-[#878787] sm:text-base">
                                    Альбомов
                                </span>
                            </div>

                            <div class="flex flex-col items-center justify-center rounded-lg border border-[#EEEEEE] px-2 py-4 text-center">
                                <span class="text-xl font-semibold sm:text-2xl">
                                    <?php echo e($photographer->bookings->count()); ?>

                                </span>
                                <span class="text-sm text-[#878787] sm:text-base">
                                    Сессий
                                </span>
                            </div>

                            <div class="col-span-2 flex flex-col items-center justify-center rounded-lg border border-[#EEEEEE] px-2 py-4 text-center sm:col-span-1">
                                <span class="text-xl font-semibold sm:text-2xl">
                                    <?php echo e($photographer->experience); ?> лет
                                </span>
                                <span class="text-sm text-[#878787] sm:text-base">
                                    Опыта
                                </span>
                            </div>
                        </div>
                    </div>

                    
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photographer->user?->avatar): ?>
                        <div class="mx-auto w-full max-w-[220px] shrink-0 sm:max-w-[260px] md:mx-0 md:max-w-[240px] lg:max-w-[300px]">
                            <img
                                src="<?php echo e(Storage::url($photographer->user->avatar)); ?>"
                                alt="<?php echo e($photographer->user->name); ?>"
                                class="aspect-square w-full rounded-full object-cover"
                            >
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            </div>

            
            <div class="mt-8 flex flex-col gap-4 sm:mt-10">
                <h2 class="text-2xl font-bold text-[#121212] sm:text-3xl md:text-4xl">
                    Мои альбомы
                </h2>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 md:grid-cols-4 md:gap-5 lg:gap-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $photographer->albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a
                            href="<?php echo e(route('album.show', $album)); ?>"
                            class="group relative aspect-[4/5] min-w-0 overflow-hidden rounded-lg bg-[#D9D9D9] sm:rounded-xl"
                        >
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($album->images[0])): ?>
                                <img
                                    src="<?php echo e(Storage::url($album->images[0])); ?>"
                                    alt="<?php echo e($album->title); ?>"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                            <div class="absolute inset-0 z-10 bg-gradient-to-b from-black/0 via-black/0 to-black/60"></div>

                            <div class="absolute bottom-0 left-0 z-20 flex w-full flex-col gap-1 p-2.5 text-white sm:p-3">
                                <h3 class="line-clamp-2 text-sm font-semibold leading-snug sm:text-base md:text-lg">
                                    <?php echo e($album->title); ?>

                                </h3>

                                <p class="text-xs text-white/80 sm:text-sm">
                                    <?php echo e(count($album->images ?? [])); ?> фотографий
                                </p>
                            </div>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <p class="col-span-full text-sm text-[#878787] sm:text-base">
                            У фотографа пока нет альбомов.
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
    </section>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $attributes = $__attributesOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__attributesOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal23a33f287873b564aaf305a1526eada4)): ?>
<?php $component = $__componentOriginal23a33f287873b564aaf305a1526eada4; ?>
<?php unset($__componentOriginal23a33f287873b564aaf305a1526eada4); ?>
<?php endif; ?>
<?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\resources\views/pages/photographers/show.blade.php ENDPATH**/ ?>