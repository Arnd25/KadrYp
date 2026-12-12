
<?php $__env->startSection('title', $hall->name . ' — КАДР'); ?>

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

    <div>
        <section class="py-8 sm:py-10 md:py-14">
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

                <div class="grid grid-cols-1 items-start gap-7 md:gap-9 lg:grid-cols-2 lg:gap-12">

                    
                    <div class="flex min-w-0 flex-col gap-4 lg:pt-4">
                        <div>
                            <h1 class="text-2xl font-semibold leading-tight text-black-background sm:text-3xl md:text-[42px]">
                                Зал <?php echo e($hall->name); ?>

                            </h1>

                            <p class="mt-3 w-full border-b-2 pb-5 text-sm leading-relaxed text-[#8B8B8B] sm:text-[15px]">
                                <?php echo e($hall->description); ?>

                            </p>
                        </div>

                        
                        <div class="grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap">
                            <div class="rounded-xl bg-white px-3 py-3 text-center sm:px-5">
                                <p class="text-[11px] text-[#9A9A9A]">
                                    Площадь зала
                                </p>

                                <p class="mt-0.5 text-base font-semibold text-black-background sm:text-[17px]">
                                    <?php echo e(rtrim(rtrim(number_format((float) $hall->area, 1, ',', ''), '0'), ',')); ?> м²
                                </p>
                            </div>

                            <div class="rounded-xl bg-white px-3 py-3 text-center sm:px-5">
                                <p class="text-[11px] text-[#9A9A9A]">
                                    Высота потолка
                                </p>

                                <p class="mt-0.5 text-base font-semibold text-[#121212] sm:text-[17px]">
                                    <?php echo e(rtrim(rtrim(number_format((float) $hall->height, 1, ',', ''), '0'), ',')); ?> м
                                </p>
                            </div>
                        </div>

                        
                        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:gap-3.5">
                            <span class="text-2xl font-bold tracking-tight text-accent sm:text-[26px] md:text-[30px]">
                                <?php echo e(number_format((float) $hall->price, 0, ',', ' ')); ?> ₽/ч
                            </span>

                            <a
                                href="<?php echo e(route('booking', ['hall' => $hall->id])); ?>"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#32287E] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#281f66] sm:w-auto"
                            >
                                Забронировать
                            </a>
                        </div>
                    </div>

                    
                    <div class="flex min-w-0 flex-col gap-3 sm:gap-4" id="hall-gallery">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($galleryUrls->isNotEmpty()): ?>
                            <div class="overflow-hidden rounded-xl bg-[#E5E5E5] sm:rounded-2xl">
                                <img
                                    id="hall-main-image"
                                    src="<?php echo e($galleryUrls[0]); ?>"
                                    alt="<?php echo e($hall->name); ?>"
                                    class="aspect-[16/10] w-full object-cover transition duration-300"
                                >
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($galleryUrls->count() > 1): ?>
                                <div class="flex gap-2.5 overflow-x-auto px-1 py-2 sm:gap-3">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $galleryUrls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <button
                                            type="button"
                                            data-image="<?php echo e($url); ?>"
                                            aria-label="Показать фотографию <?php echo e($index + 1); ?>"
                                            class="hall-thumbnail h-16 w-22 shrink-0 cursor-pointer overflow-hidden rounded-lg transition sm:h-19 sm:w-25 sm:rounded-xl
                                                <?php echo e($index === 0
                                                    ? 'ring-2 ring-accent ring-offset-2 ring-offset-[#F7F7F4] opacity-100'
                                                    : 'opacity-65 hover:opacity-100'); ?>"
                                        >
                                            <img
                                                src="<?php echo e($url); ?>"
                                                alt=""
                                                loading="lazy"
                                                class="h-full w-full object-cover"
                                            >
                                        </button>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php else: ?>
                            <div class="flex aspect-[16/10] items-center justify-center rounded-xl bg-[#E5E5E5] sm:rounded-2xl">
                                <span class="text-sm text-[#878787]">
                                    Фотография отсутствует
                                </span>
                            </div>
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

        
        <section class="bg-white pb-12 pt-8 sm:pb-16 sm:pt-10 md:pb-20 md:pt-12">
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


                
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-semibold text-[#121212] sm:text-[28px] md:text-[32px]">
                        О зале
                    </h2>

                    <div class="mt-4 text-sm leading-[1.7] text-[#3D3D3D] sm:mt-5 sm:text-[15px]">
                        <?php echo nl2br(e($hall->content)); ?>

                    </div>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hall->equipment->isNotEmpty()): ?>
                    <div class="mt-10 sm:mt-14">
                        <h2 class="text-2xl font-semibold text-black-background sm:text-[28px] md:text-[32px]">
                            Оборудование зала
                        </h2>

                        <div class="mt-5 grid grid-cols-2 gap-2.5 sm:mt-7 sm:grid-cols-3 sm:gap-3 md:grid-cols-4 lg:grid-cols-6">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $hall->equipment; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div class="flex h-fit min-w-0 flex-col rounded-xl border border-[#EFEFEF] bg-white p-1 sm:rounded-2xl">
                                    <div class="flex aspect-square items-center justify-center overflow-hidden rounded-lg bg-[#FAFAFA] sm:rounded-xl">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($item->image): ?>
                                            <img
                                                src="<?php echo e(Storage::url($item->image)); ?>"
                                                alt="<?php echo e($item->name); ?>"
                                                loading="lazy"
                                                class="h-full w-full object-cover"
                                            >
                                        <?php else: ?>
                                            <span class="text-xs text-[#B0B0B0]">
                                                Нет фото
                                            </span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>

                                    <div class="min-w-0 p-1 sm:p-2">
                                        <p class="mt-2 text-sm font-medium leading-snug text-[#1A1A1A] sm:mt-3 sm:text-base lg:text-lg">
                                            <?php echo e($item->name); ?>

                                        </p>

                                        <p class="mt-1 text-xs text-[#8A8A8A] sm:text-sm">
                                            <?php echo e($item->pivot->quantity); ?> шт.
                                        </p>
                                    </div>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <div
                    class="mt-10 sm:mt-14"
                    x-data="{
                        open: false,
                        list: <?php echo e(\Illuminate\Support\Js::from($works)); ?>,
                        index: 0,

                        show(i) {
                            this.index = i;
                            this.open = true;
                            document.body.style.overflow = 'hidden';
                        },

                        close() {
                            this.open = false;
                            document.body.style.overflow = '';
                        },

                        prev() {
                            this.index = (this.index - 1 + this.list.length) % this.list.length;
                        },

                        next() {
                            this.index = (this.index + 1) % this.list.length;
                        }
                    }"
                    @keydown.escape.window="if (open) close()"
                    @keydown.arrow-left.window="if (open) prev()"
                    @keydown.arrow-right.window="if (open) next()"
                >
                    <h2 class="text-2xl font-semibold text-black-background sm:text-[28px] md:text-[32px]">
                        Работы, снятые в этом зале
                    </h2>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($works->isNotEmpty()): ?>
                        <div class="mt-5 grid grid-cols-2 gap-2.5 sm:mt-7 sm:grid-cols-3 sm:gap-3 md:grid-cols-4">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $works; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button
                                    type="button"
                                    class="aspect-[4/3] overflow-hidden rounded-xl bg-[#EDEDED] sm:rounded-2xl"
                                    @click="show(<?php echo e($i); ?>)"
                                >
                                    <img
                                        src="<?php echo e($url); ?>"
                                        alt="Работа из зала <?php echo e($hall->name); ?>"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 hover:scale-[1.03]"
                                    >
                                </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        
                        <div
                            x-show="open"
                            x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-3 sm:p-4"
                            @click.self="close()"
                            style="display: none"
                        >
                            <button
                                type="button"
                                class="absolute right-3 top-3 rounded-full bg-white/15 px-3 py-2 text-sm text-white hover:bg-white/25 sm:right-4 sm:top-4"
                                @click="close()"
                            >
                                Закрыть
                            </button>

                            <button
                                type="button"
                                class="absolute left-2 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-3 py-2 text-2xl text-white hover:bg-white/25 sm:left-8 sm:px-4"
                                @click.stop="prev()"
                                x-show="list.length > 1"
                            >
                                ‹
                            </button>

                            <img
                                :src="list[index]"
                                alt="Предпросмотр"
                                class="max-h-[80vh] max-w-[90vw] rounded-xl object-contain sm:max-h-[85vh] sm:max-w-[92vw]"
                                @click.stop
                            >

                            <button
                                type="button"
                                class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-3 py-2 text-2xl text-white hover:bg-white/25 sm:right-8 sm:px-4"
                                @click.stop="next()"
                                x-show="list.length > 1"
                            >
                                ›
                            </button>

                            <div
                                class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/50 px-3 py-1 text-sm text-white"
                                x-text="(index + 1) + ' / ' + list.length"
                            ></div>
                        </div>
                    <?php else: ?>
                        <p class="mt-4 text-sm text-[#8A8A8A] sm:mt-5">
                            Пока нет опубликованных работ из этого зала.
                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gallery = document.getElementById('hall-gallery');

            if (!gallery) return;

            const mainImage = gallery.querySelector('#hall-main-image');
            const thumbnails = gallery.querySelectorAll('.hall-thumbnail');

            if (!mainImage || !thumbnails.length) return;

            thumbnails.forEach(btn => {
                btn.addEventListener('click', () => {
                    const url = btn.dataset.image;

                    if (!url) return;

                    mainImage.src = url;

                    thumbnails.forEach(t => {
                        t.classList.remove(
                            'ring-2',
                            'ring-[#32287E]',
                            'ring-offset-2',
                            'ring-offset-[#F7F7F4]',
                            'opacity-100'
                        );

                        t.classList.add('opacity-65');
                    });

                    btn.classList.remove('opacity-65');

                    btn.classList.add(
                        'ring-2',
                        'ring-[#32287E]',
                        'ring-offset-2',
                        'ring-offset-[#F7F7F4]',
                        'opacity-100'
                    );
                });
            });
        });
    </script>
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
<?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\resources\views/pages/halls/show.blade.php ENDPATH**/ ?>