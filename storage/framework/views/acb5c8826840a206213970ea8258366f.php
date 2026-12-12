<?php
use App\Models\Booking;
use App\UserRoles;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
?>

<div
    class="flex flex-col gap-4"
    x-data
    @keydown.escape.window="if ($wire.previewOpen) $wire.closePreview()"
    @keydown.arrow-left.window="if ($wire.previewOpen) $wire.prevPhoto()"
    @keydown.arrow-right.window="if ($wire.previewOpen) $wire.nextPhoto()"
>
    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('photos_success')): ?>
        <p class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
            <?php echo e(session('photos_success')); ?>

        </p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($booking->photos)): ?>
        <div class="flex gap-3 overflow-x-auto pb-2">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $this->photoUrls; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div
                    class="relative shrink-0"
                    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'photo-'.e($index).'-'.e(md5($url)).''; ?>wire:key="photo-<?php echo e($index); ?>-<?php echo e(md5($url)); ?>"
                >
                    <button
                        type="button"
                        wire:click="openPreview(<?php echo e($index); ?>)"
                        class="block h-36 w-36 overflow-hidden rounded-xl bg-[#F0F0F0] transition hover:opacity-90 sm:h-40 sm:w-40"
                    >
                        <img
                            src="<?php echo e($url); ?>"
                            alt="Фото со съёмки"
                            class="h-full w-full object-cover"
                            loading="lazy"
                        >
                    </button>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canUpload): ?>
                        <button
                            type="button"
                            wire:click="removePhoto(<?php echo e($index); ?>)"
                            wire:confirm="Удалить это фото?"
                            class="absolute right-2 top-2 rounded-md bg-red-500/90 px-2 py-1 text-xs font-medium text-white shadow"
                        >
                            Удалить
                        </button>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>
    <?php else: ?>
        <p class="text-sm text-[#878787]">
            <?php echo e($canUpload
                ? 'Загрузите фотографии со съёмки.'
                : 'Фотограф ещё не загрузил материалы.'); ?>

        </p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canUpload): ?>
        <div class="flex flex-col gap-3">
            <label class="text-sm font-semibold text-[#333]">
                Фотографии
            </label>

            <label
                for="booking-photos-input"
                class="flex min-h-[140px] cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-[#D0D0D0] bg-[#F3F3F3] px-4 py-8 text-center transition hover:border-[#32287E] hover:bg-[#EEEEEE]"
                wire:loading.class="pointer-events-none opacity-60"
                wire:target="uploads"
            >
                <span
                    class="text-sm text-[#9A9A9A]"
                    wire:loading.remove
                    wire:target="uploads"
                >
                    Перетащите или выберите фотографии
                </span>

                <span
                    class="text-sm text-[#9A9A9A]"
                    wire:loading
                    wire:target="uploads"
                >
                    Загрузка…
                </span>

                <input
                    id="booking-photos-input"
                    type="file"
                    wire:model="uploads"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="sr-only"
                >

                <span class="mt-2 text-xs text-[#9A9A9A]">
                    Выбрано файлов: <?php echo e(count($uploads)); ?>

                </span>
            </label>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['uploads'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="text-sm text-red-500"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['uploads.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="text-sm text-red-500"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($uploads)): ?>
                <div class="flex flex-wrap gap-2">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $uploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $file): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <div
                            class="h-20 w-20 overflow-hidden rounded-lg bg-[#F0F0F0]"
                            <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'upload-'.e($i).''; ?>wire:key="upload-<?php echo e($i); ?>"
                        >
                            <img
                                src="<?php echo e($file->temporaryUrl()); ?>"
                                class="h-full w-full object-cover"
                                alt="Новое фото"
                            >
                        </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>

                <button
                    type="button"
                    wire:click="save"
                    wire:loading.attr="disabled"
                    wire:target="save,uploads"
                    class="w-fit rounded-lg bg-accent px-5 py-2.5 text-sm font-medium text-white transition hover:opacity-90 disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="save">
                        Отправить фото
                    </span>

                    <span wire:loading wire:target="save">
                        Отправка…
                    </span>
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($previewOpen && !empty($this->photoUrls)): ?>
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
            wire:click="closePreview"
        >
            <button
                type="button"
                class="absolute right-4 top-4 rounded-full bg-white/15 px-3 py-1.5 text-sm text-white hover:bg-white/25"
                wire:click.stop="closePreview"
            >
                Закрыть
            </button>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($this->photoUrls) > 1): ?>
                <button
                    type="button"
                    class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-4 py-2 text-2xl text-white hover:bg-white/25 md:left-6"
                    wire:click.stop="prevPhoto"
                >
                    ‹
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <img
                src="<?php echo e($this->photoUrls[$previewIndex] ?? ''); ?>"
                alt="Предпросмотр"
                class="max-h-[85vh] max-w-[90vw] rounded-lg object-contain shadow-2xl"
                wire:click.stop
            >

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($this->photoUrls) > 1): ?>
                <button
                    type="button"
                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-4 py-2 text-2xl text-white hover:bg-white/25 md:right-6"
                    wire:click.stop="nextPhoto"
                >
                    ›
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/50 px-3 py-1 text-sm text-white">
                <?php echo e($previewIndex + 1); ?> / <?php echo e(count($this->photoUrls)); ?>

            </div>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div><?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\storage\framework\views/livewire/views/a762ea23.blade.php ENDPATH**/ ?>