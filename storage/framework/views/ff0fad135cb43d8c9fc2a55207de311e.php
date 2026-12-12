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

        <div class="grid grid-cols-6 mt-10 w-full gap-10 py-10">
            <?php if (isset($component)) { $__componentOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4 = $attributes; } ?>
<?php $component = App\View\Components\ProfileNavigation::resolve([] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('profile-navigation'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\ProfileNavigation::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4)): ?>
<?php $attributes = $__attributesOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4; ?>
<?php unset($__attributesOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4)): ?>
<?php $component = $__componentOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4; ?>
<?php unset($__componentOriginalb0d7afa77fb7ab74acaaef4ae3f7dee4); ?>
<?php endif; ?>

            <div class="col-span-4 flex flex-col gap-5 ">
                <a href="<?php echo e(route('profile.bookings')); ?>"
                   class="w-fit text-lg font-semibold hover:text-accent hover:underline">
                    ← К списку бронирований
                </a>

                <div class="rounded-2xl bg-white p-6 md:p-8">
                    <h1 class="text-3xl font-semibold text-[#121212] md:text-4xl">
                        Бронирование #<?php echo e($booking->id); ?>

                    </h1>

                    <div class="mt-8 grid grid-cols-2 gap-y-6 gap-x-4 sm:grid-cols-3 lg:grid-cols-7">
                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Id</span>
                            <span class="text-sm font-semibold text-[#121212]">#<?php echo e($booking->id); ?></span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Клиент</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                <?php echo e($booking->contact_name ?: ($booking->user?->name ?? '—')); ?>

                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Фотограф</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                <?php echo e($booking->photographer?->user?->name ?? 'Не назначен'); ?>

                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Дата</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                <?php echo e($booking->date?->format('d.m.Y') ?? '—'); ?>

                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Время</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                <?php echo e(\Illuminate\Support\Str::substr($booking->start_time, 0, 5)); ?>–<?php echo e(\Illuminate\Support\Str::substr($booking->end_time, 0, 5)); ?>

                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Зал</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                <?php echo e($booking->hall?->name ?? '—'); ?>

                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Статус</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                <?php
                                    $statusLabels = [
                                        'New' => 'Новый',
                                        'pending' => 'Ожидает',
                                        'confirmed' => 'Подтверждён',
                                        'in-progress' => 'В работе',
                                        'Complete' => 'Завершён',
                                    ];
                                ?>
                                <?php echo e($statusLabels[$booking->status] ?? $booking->status); ?>

                            </span>
                        </div>
                    </div>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($booking->total_price): ?>
                        <div class="mt-6 border-t border-[#F0F0F0] pt-4 text-sm text-[#666]">
                            Стоимость:
                            <span class="font-semibold text-[#121212]">
                                <?php echo e(number_format($booking->total_price, 0, ',', ' ')); ?> ₽
                            </span>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <div class="rounded-2xl bg-white p-6 md:p-8">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <h2 class="text-xl font-semibold text-[#121212]">Фотографии</h2>
                        <?php
                            $photosCount = count($booking->photos ?? []);
                            $photosWord = match (true) {
                                $photosCount % 100 >= 11 && $photosCount % 100 <= 14 => 'фотографий',
                                $photosCount % 10 === 1 => 'фотография',
                                $photosCount % 10 >= 2 && $photosCount % 10 <= 4 => 'фотографии',
                                default => 'фотографий',
                            };
                        ?>
                        <span class="rounded-full bg-[#F5F5F5] px-3 py-1 text-sm text-[#666]">
                            <?php echo e($photosCount); ?> <?php echo e($photosWord); ?>

                        </span>
                    </div>

                    <?php
$__split = function ($name, $params = []) {
    return [$name, $params];
};
[$__name, $__params] = $__split('booking.photos', ['booking' => $booking,'can-upload' => $isPhotographer]);

$__keyOuter = $__key ?? null;

$__key = 'booking-photos-'.$booking->id;
$__componentSlots = [];

$__key ??= \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::generateKey('lw-1920356485-0', $__key);

$__html = app('livewire')->mount($__name, $__params, $__key, $__componentSlots);

echo $__html;

unset($__html);
unset($__key);
$__key = $__keyOuter;
unset($__keyOuter);
unset($__name);
unset($__params);
unset($__componentSlots);
unset($__split);
?>
                </div>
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
<?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\resources\views/pages/profile/bookings/show.blade.php ENDPATH**/ ?>