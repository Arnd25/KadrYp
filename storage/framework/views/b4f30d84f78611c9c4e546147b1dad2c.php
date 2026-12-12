<?php
use App\BookingStatus;
use App\Models\Booking;
use App\Models\Hall;
use App\Models\Photographer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;
?>

<div class="w-full">
    <form wire:submit="save" class="grid grid-cols-1 items-start gap-4 sm:gap-6 lg:grid-cols-3">

        <div class="flex min-w-0 flex-col gap-4 sm:gap-6 lg:col-span-2">

            
            <section class="rounded-2xl bg-white p-4 sm:p-5 md:p-6">
                <h2 class="mb-4 text-lg font-semibold text-[#121212] sm:text-xl">
                    1. Выбор зала
                </h2>

                <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->halls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $hall): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $isSelected = (string) $hall_id === (string) $hall->id;
                            $cover = $hall->cover_image
                                ? \Illuminate\Support\Facades\Storage::url($hall->cover_image)
                                : null;
                        ?>

                        <label
                            <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'hall-'.e($hall->id).''; ?>wire:key="hall-<?php echo e($hall->id); ?>"
                            class="group relative block min-w-0 cursor-pointer overflow-hidden rounded-xl"
                        >
                            <input
                                type="radio"
                                wire:model.live="hall_id"
                                value="<?php echo e($hall->id); ?>"
                                class="sr-only"
                            >

                            <div class="aspect-[4/3] w-full overflow-hidden rounded-xl bg-[#D9D9D9]">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($cover): ?>
                                    <img
                                        src="<?php echo e($cover); ?>"
                                        alt="<?php echo e($hall->name); ?>"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                    >
                                <?php else: ?>
                                    <div class="h-full w-full bg-gradient-to-br from-[#cfcfcf] to-[#9a9a9a]"></div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>

                            <div class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                'absolute inset-x-0 bottom-0 flex items-end rounded-b-xl px-2 py-2 sm:px-3 sm:py-2.5 transition',
                                'bg-[#32287E] text-white' => $isSelected,
                                'bg-gradient-to-t from-black/70 to-transparent text-white' => !$isSelected,
                            ]); ?>">
                                <span class="text-xs font-semibold sm:text-sm md:text-base">
                                    <?php echo e($hall->name); ?>

                                </span>
                            </div>

                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($isSelected): ?>
                                <div class="pointer-events-none absolute inset-0 rounded-xl ring-2 ring-[#32287E]"></div>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </label>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['hall_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-3 text-sm text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>

            
            <section class="rounded-2xl bg-white p-4 sm:p-5 md:p-6">
                <h2 class="mb-4 text-lg font-semibold text-[#121212] sm:text-xl">
                    2. Выбор даты и времени
                </h2>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3 sm:gap-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#333]">
                            Дата
                        </label>

                        <input
                            type="date"
                            wire:model.live="date"
                            min="<?php echo e(now()->toDateString()); ?>"
                            class="w-full min-w-0 rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-[#32287E]"
                        >

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['date'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <p class="mt-1.5 text-sm text-red-500"><?php echo e($message); ?></p>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#333]">
                            Начало бронирования
                        </label>

                        <input
                            readonly
                            value="<?php echo e($this->startTime ?: '—'); ?>"
                            class="w-full min-w-0 rounded-lg border border-gray-200 bg-[#F5F5F5] px-3 py-2.5 text-sm text-[#666]"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#333]">
                            Конец бронирования
                        </label>

                        <input
                            readonly
                            value="<?php echo e($this->endTime ?: '—'); ?>"
                            class="w-full min-w-0 rounded-lg border border-gray-200 bg-[#F5F5F5] px-3 py-2.5 text-sm text-[#666]"
                        >
                    </div>
                </div>

                <div class="mt-5">
                    <p class="mb-3 text-sm font-medium text-[#333]">
                        Доступные слоты
                    </p>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$hall_id): ?>
                        <p class="text-sm text-gray-500">
                            Сначала выберите зал.
                        </p>
                    <?php else: ?>
                        <div class="grid grid-cols-3 gap-2 min-[400px]:grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->availableSlots; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $slot): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <button
                                    type="button"
                                    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'slot-'.e($slot['time']).''; ?>wire:key="slot-<?php echo e($slot['time']); ?>"
                                    wire:click="selectSlot('<?php echo e($slot['time']); ?>')"
                                    <?php if(!$slot['available']): echo 'disabled'; endif; ?>
                                    title="<?php echo e(($slot['photographer_busy'] ?? false) ? 'Фотограф занят в это время' : ''); ?>"
                                    class="<?php echo \Illuminate\Support\Arr::toCssClasses([
                                        'rounded-lg border px-1.5 py-2.5 text-xs transition sm:rounded-xl sm:px-2 sm:text-sm',
                                        'cursor-not-allowed border-gray-200 bg-gray-100 text-gray-400' => !$slot['available'],
                                        'border-[#32287E] bg-[#32287E] text-white' => $slot['available'] && in_array($slot['time'], $selectedSlots, true),
                                        'border-gray-200 bg-white text-gray-700 hover:border-[#32287E]' => $slot['available'] && !in_array($slot['time'], $selectedSlots, true),
                                    ]); ?>"
                                >
                                    <?php echo e($slot['time']); ?>

                                </button>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </div>

                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photographer_id): ?>
                            <p class="mt-3 text-xs leading-relaxed text-[#666]">
                                Слоты, где фотограф уже занят в другом зале, недоступны.
                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['selectedSlots'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <p class="mt-2 text-sm text-red-500"><?php echo e($message); ?></p>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            </section>

            
            <section class="rounded-2xl bg-white p-4 sm:p-5 md:p-6">
                <h2 class="mb-4 text-lg font-semibold text-[#121212] sm:text-xl">
                    3. Выбор фотографа
                </h2>

                <label class="mb-2 block text-sm font-medium text-[#333]">
                    Фотограф
                </label>

                <select
                    wire:model.live="photographer_id"
                    class="w-full max-w-md rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-[#32287E]"
                >
                    <option value="">Без фотографа</option>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->photographers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $photographer): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <option value="<?php echo e($photographer->id); ?>">
                            <?php echo e($photographer->user?->name ?? ('Фотограф #'.$photographer->id)); ?>


                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photographer->price > 0): ?>
                                — <?php echo e(number_format((float) $photographer->price, 0, ',', ' ')); ?> ₽/ч
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </option>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </select>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['photographer_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <p class="mt-2 text-sm text-red-500"><?php echo e($message); ?></p>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </section>
        </div>

        
        <aside class="h-fit rounded-2xl bg-white p-4 shadow-sm sm:p-5 lg:sticky lg:top-4 lg:self-start lg:p-6">
            <h2 class="mb-5 text-lg font-semibold text-[#121212] sm:text-xl">
                Ваша бронь
            </h2>

            <?php
                $hours = count($selectedSlots);
                $hall = $this->selectedHall;
                $hallPrice = (float) ($hall?->price ?? 0);
                $photographer = $this->selectedPhotographer;
                $photographerPrice = (float) ($photographer?->price ?? 0);
            ?>

            <div class="space-y-3 text-sm text-[#555]">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hall): ?>
                    <div class="flex justify-between gap-3">
                        <span class="min-w-0">
                            Зал «<?php echo e($hall->name); ?>»
                        </span>

                        <span class="shrink-0 text-right">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hours > 0): ?>
                                <?php echo e($hours); ?> ч × <?php echo e(number_format($hallPrice, 0, ',', ' ')); ?> ₽
                            <?php else: ?>
                                <?php echo e(number_format($hallPrice, 0, ',', ' ')); ?> ₽/ч
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                    </div>
                <?php else: ?>
                    <p>Зал не выбран</p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($photographer): ?>
                    <div class="flex justify-between gap-3">
                        <span class="min-w-0">
                            Фотограф <?php echo e($photographer->user?->name); ?>

                        </span>

                        <span class="shrink-0 text-right">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($hours > 0): ?>
                                <?php echo e($hours); ?> ч × <?php echo e(number_format($photographerPrice, 0, ',', ' ')); ?> ₽
                            <?php else: ?>
                                <?php echo e(number_format($photographerPrice, 0, ',', ' ')); ?> ₽/ч
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </span>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <div class="my-5 border-t border-gray-100"></div>

            <div class="flex items-center justify-between gap-3">
                <span class="text-base font-semibold">
                    Итого
                </span>

                <span class="text-xl font-bold text-[#121212] sm:text-2xl">
                    <?php echo e(number_format($this->totalPrice, 0, ',', ' ')); ?> ₽
                </span>
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="mt-5 min-h-12 w-full rounded-xl bg-[#32287E] px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#251d60] disabled:opacity-50 sm:mt-6"
            >
                <span wire:loading.remove wire:target="save">
                    Забронировать
                </span>

                <span wire:loading wire:target="save">
                    Отправка…
                </span>
            </button>

            <p class="mt-3 text-xs leading-5 text-gray-500">
                После отправки заявки администратор подтвердит бронирование.
            </p>
        </aside>

    </form>
</div><?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\storage\framework\views/livewire/views/fbd7ba23.blade.php ENDPATH**/ ?>