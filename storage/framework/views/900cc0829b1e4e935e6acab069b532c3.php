<?php
use App\Models\Album;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
?>

<div class="flex flex-col gap-6 bg-white p-4 rounded-lg">
    <div>
        <h1 class="text-3xl font-semibold text-[#121212]">
            Редактирование альбома
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Измените информацию и фотографии альбома.
        </p>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6">

        
        <div>
            <label class="mb-2 block font-medium text-[#121212]">
                Название альбома
            </label>

            <input
                type="text"
                wire:model="title"
                class="w-full rounded-xl border border-gray-300 p-3 outline-none focus:border-[#32287E]"
            >

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <label class="flex items-center gap-3">
            <input
                type="checkbox"
                wire:model="is_public"
                class="size-4 accent-[#32287E]"
            >

            <span class="text-[#121212]">
                Публичный альбом
            </span>
        </label>

        
        <div>
            <h2 class="mb-3 text-xl font-semibold">
                Фотографии альбома
            </h2>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count(
                $existingImages)): ?>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $existingImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div
                        <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'existing-'.e($index).''; ?>wire:key="existing-<?php echo e($index); ?>"
                        class="group relative overflow-hidden rounded-xl"
                    >
                        <img
                            src="<?php echo e(Storage::url($image)); ?>"
                            alt="Фотография альбома"
                            class="aspect-square w-full object-cover"
                            onclick="window.dispatchEvent(new CustomEvent('open-image', { detail: this.src }))"

                        >

                        <button
                            type="button"
                            wire:click="removeExistingImage(<?php echo e($index); ?>)"
                            class="absolute right-2 top-2 flex size-8 items-center justify-center rounded-full bg-red-600 text-xl text-white opacity-100 transition hover:bg-red-700 sm:opacity-0 sm:group-hover:opacity-100"
                        >
                            ×
                        </button>
                    </div>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            <?php else: ?>
                <p class="text-sm text-gray-500">
                    В альбоме пока нет фотографий.
                </p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div>
            <h2 class="mb-3 text-xl font-semibold">
                Добавить фотографии
            </h2>

            <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 p-8 text-center transition hover:border-[#32287E]">
                <span class="text-3xl text-[#32287E]">+</span>

                <span class="mt-2 font-medium">
                    Выбрать фотографии
                </span>

                <span class="mt-1 text-sm text-gray-500">
                    JPG, PNG, WEBP до 10 МБ
                </span>

                <input
                    type="file"
                    wire:model="newImages"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                >
            </label>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['newImages.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
            <p class="mt-1 text-sm text-red-600"><?php echo e($message); ?></p>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            <div wire:loading wire:target="newImages" class="mt-3 text-sm text-gray-500">
                Загружаем фотографии...
            </div>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(count($newImages)): ?>
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $newImages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $image): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <div
                    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'new-'.e($index).''; ?>wire:key="new-<?php echo e($index); ?>"
                    class="group relative overflow-hidden rounded-xl"
                >
                    <img
                        src="<?php echo e($image->temporaryUrl()); ?>"
                        alt="Новая фотография"
                        class="aspect-square w-full object-cover"
                        onclick="window.dispatchEvent(new CustomEvent('open-image', { detail: this.src }))"

                    >

                    <button
                        type="button"
                        wire:click="removeNewImage(<?php echo e($index); ?>)"
                        class="absolute right-2 top-2 flex size-8 items-center justify-center rounded-full bg-red-600 text-xl text-white opacity-100 transition hover:bg-red-700 sm:opacity-0 sm:group-hover:opacity-100"
                    >
                        ×
                    </button>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="flex flex-wrap gap-3 border-t border-gray-200 pt-5">
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-xl bg-[#32287E] px-6 py-3 font-semibold text-white transition hover:opacity-90 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">
                    Сохранить изменения
                </span>

                <span wire:loading wire:target="save">
                    Сохранение...
                </span>
            </button>

            <a
                href="<?php echo e(route('profile.albums')); ?>"
                class="rounded-xl border border-gray-300 px-6 py-3 transition hover:bg-gray-100"
            >
                Отмена
            </a>
        </div>

    </form>
</div><?php /**PATH C:\OSPanel\home\KadrYp\storage\framework\views/livewire/views/8f8ad99d.blade.php ENDPATH**/ ?>