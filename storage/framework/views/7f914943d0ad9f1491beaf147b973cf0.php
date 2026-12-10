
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

    <section class="py-10">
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

           <div class="w-full p-3 rounded-xl bg-white border-[#E6E6E6] px-5 py-4 flex flex-col gap-4">
               <h1 class="font-bold text-5xl"><?php echo e($photographer->name); ?></h1>
               <div class="flex justify-between gap-25">
                   <div class="flex flex-col gap-1">
                       <h2 class="font-bold text-3xl">Обо мне</h2>
                       <p class="text-lg font-[#2B2B2B]"><?php echo e($photographer->about); ?></p>
                       <div class="flex gap-3">
                           <div class="border-[#EEEEEE] border px-10 py-4 items-center rounded-lg flex flex-col text-lg">
                               <span class="text-xl font-semibold">
                                    <?php echo e(count($photographer->albums)); ?>

                               </span>
                               Альбомов
                           </div>
                           <div class="border-[#EEEEEE] border px-10 py-4 items-center rounded-lg flex flex-col text-lg">
                               <span class="text-xl font-semibold">
                                    <?php echo e(count($photographer->bookings)); ?>

                               </span>
                               Сессий
                           </div>
                           <div class="border-[#EEEEEE] border px-10 py-4 items-center rounded-lg flex flex-col text-lg">
                               <span class="text-xl font-semibold">
                                    <?php echo e($photographer->experience); ?> лет
                               </span>
                               Опыта
                           </div>
                       </div>
                   </div>
                   <div class="">
                       <img src="<?php echo e(Storage::url($photographer->avatar)); ?>" alt="" class="rounded-full aspect-square object-cover max-w-[300px]">
                   </div>
               </div>
           </div>
            <div class="flex flex-col gap-4 mt-5">
                <h2 class="font-bold text-4xl">Мои Альбомы</h2>
                <div class="grid grid-cols-4 gap-6">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $photographer->albums; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $album): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <a href="<?php echo e(route('albums.show', $album)); ?>" class="rounded-lg overflow-hidden relative">
                            <img src="<?php echo e(Storage::url($album->images[0])); ?>" alt="">
                            <div class="absolute h-full left-0 top-0 w-full bg-linear-to-b from-black/0 to-black/50 z-2"></div>
                            <div class="flex w-full absolute bottom-0 p-3 text-white z-3 font-semibold items-center justify-between">
                                <h3 class="text-xl">
                                    <?php echo e($album->title); ?>

                                </h3>
                                <p class="text-sm"><?php echo e(count($album->images)); ?> фотографий</p>
                            </div>
                        </a>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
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
<?php /**PATH C:\OSPanel\home\KadrYp\resources\views/pages/photographers/show.blade.php ENDPATH**/ ?>