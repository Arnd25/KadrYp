<?php $__env->startSection('title', 'Бронирование зала — КАДР'); ?>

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

    <section class="bg-[#F1F2ED] py-12 md:py-16">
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

            <div class="mb-8">
                <p class="text-sm text-[#878787]">Выберите зал, дату и время. Стоимость рассчитывается автоматически.</p>
                <h1 class="mt-1 text-4xl font-semibold text-[#121212] md:text-[40px]">Бронирование зала</h1>
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('booking_success')): ?>
                <div class="mb-5 rounded-lg bg-green-100 px-5 py-4 text-green-800"><?php echo e(session('booking_success')); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($errors->any()): ?>
                <div class="mb-5 rounded-lg bg-red-100 px-5 py-4 text-red-800">Проверьте заполнение формы. <?php echo e($errors->first()); ?></div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <form action="<?php echo e(route('booking.store')); ?>" method="POST" data-booking-form
                  class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
                <?php echo csrf_field(); ?>

                <div class="rounded-xl border border-[#D9D9D9] bg-white p-5 md:p-7">
                    <section class="border-b border-[#D9D9D9] pb-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">1.</span>Выбор зала</h2>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $halls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hall): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <label class="group relative h-[130px] cursor-pointer overflow-hidden rounded-lg bg-[#D9D9D9] ring-2 ring-transparent transition has-checked:ring-accent">
                                    <input type="radio" name="hall_id" value="<?php echo e($hall->id); ?>"
                                           data-price="<?php echo e($hall->price_per_hour); ?>" data-name="<?php echo e($hall->name); ?>"
                                           class="peer sr-only"
                                           <?php if((string) old('hall_id', request('hall', $loop->first ? $hall->id : '')) === (string) $hall->id): echo 'checked'; endif; ?>
                                           required>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hall->cover_image): ?>
                                        <img src="<?php echo e(Storage::url($hall->cover_image)); ?>" alt="" class="h-full w-full object-cover transition group-hover:scale-105">
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 to-transparent px-3 pb-3 pt-8 text-white">
                                        <strong class="block"><?php echo e($hall->name); ?></strong>
                                        <small><?php echo e(number_format($hall->price_per_hour, 0, ',', ' ')); ?> ₽/час</small>
                                    </span>
                                </label>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                    </section>

                    <section class="border-b border-[#D9D9D9] py-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">2.</span>Дата и время</h2>
                        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-2 text-sm font-medium">Дата съёмки
                                <input type="date" name="booking_date" min="<?php echo e(now()->toDateString()); ?>"
                                       value="<?php echo e(old('booking_date', now()->addDay()->toDateString())); ?>"
                                       required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">Продолжительность
                                <select name="duration" data-duration class="h-11 rounded-md border border-[#D9D9D9] bg-white px-3 outline-none focus:border-accent">
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($hour = 1; $hour <= 8; $hour++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                        <option value="<?php echo e($hour); ?>" <?php if(old('duration', 1) == $hour): echo 'selected'; endif; ?>><?php echo e($hour); ?> <?php echo e($hour === 1 ? 'час' : ($hour < 5 ? 'часа' : 'часов')); ?></option>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                                </select>
                            </label>
                        </div>

                        <p class="mb-3 text-sm font-semibold">Время начала</p>
                        <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-7">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = range(9, 21); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hour): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $hour === 21 ? [0] : [0, 30]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $minute): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php ($time = sprintf('%02d:%02d', $hour, $minute)); ?>
                                    <button type="button" data-time="<?php echo e($time); ?>"
                                            class="rounded-md border px-2 py-2 text-sm transition <?php echo e(old('start_time', '10:00') === $time ? 'border-accent bg-accent text-white' : 'border-[#D9D9D9] bg-white text-[#878787] hover:border-accent hover:text-accent'); ?>">
                                        <?php echo e($time); ?>

                                    </button>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>
                        <input type="hidden" name="start_time" value="<?php echo e(old('start_time', '10:00')); ?>" data-selected-time>
                    </section>

                    <section class="border-b border-[#D9D9D9] py-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">3.</span>Дополнительные услуги</h2>
                        <label class="flex max-w-md flex-col gap-2 text-sm font-medium">Фотограф студии (необязательно)
                            <select name="photographer_id" class="h-11 rounded-md border border-[#D9D9D9] bg-white px-3 outline-none focus:border-accent">
                                <option value="">Без фотографа</option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $photographers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photographer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <option value="<?php echo e($photographer->id); ?>" <?php if(old('photographer_id', request('photographer')) == $photographer->id): echo 'selected'; endif; ?>><?php echo e($photographer->name); ?></option>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </select>
                        </label>
                    </section>

                    <section class="pt-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">4.</span>Контактные данные</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-2 text-sm font-medium">Ваше имя
                                <input name="customer_name" type="text" value="<?php echo e(old('customer_name')); ?>" placeholder="Как к вам обращаться" required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent">
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">Телефон
                                <input name="phone" type="tel" value="<?php echo e(old('phone')); ?>" placeholder="+7 (___) ___-__-__" required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent">
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium sm:col-span-2">Электронная почта
                                <input name="email" type="email" value="<?php echo e(old('email')); ?>" placeholder="example@mail.com" required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent">
                            </label>
                        </div>
                    </section>
                </div>

                <aside class="rounded-xl border border-[#D9D9D9] bg-white p-5 xl:sticky xl:top-6">
                    <h2 class="mb-4 text-2xl font-semibold">Ваш заказ</h2>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Зал</span>
                        <strong data-summary-hall><?php echo e($halls->firstWhere('id', (int) request('hall'))?->name ?? $halls->first()?->name ?? 'Не выбран'); ?></strong>
                    </div>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Дата</span><strong data-summary-date>—</strong>
                    </div>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Время</span><strong data-summary-time>10:00</strong>
                    </div>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Продолжительность</span><strong data-summary-duration>1 час</strong>
                    </div>
                    <div class="flex items-center justify-between py-5 text-lg">
                        <span>Итого</span>
                        <strong class="text-2xl text-accent" data-summary-total><?php echo e(number_format($halls->first()?->price_per_hour ?? 0, 0, ',', ' ')); ?> ₽</strong>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-accent px-5 py-3 font-semibold text-white transition hover:opacity-80">Отправить заявку</button>
                    <p class="mt-3 text-xs leading-relaxed text-[#878787]">Нажимая кнопку, вы отправляете заявку на бронирование. Мы свяжемся с вами для подтверждения.</p>
                </aside>
            </form>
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
<?php /**PATH C:\OSPanel\home\KadrYp\resources\views/pages/booking.blade.php ENDPATH**/ ?>