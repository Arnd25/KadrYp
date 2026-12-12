<?php
use Livewire\Component;
use Livewire\WithFileUploads;
?>

<div class="w-full min-w-0 rounded-xl bg-white p-4 sm:p-5 md:p-6 lg:p-8">

    <form wire:submit="save" class="flex min-w-0 flex-col gap-5 sm:gap-6">

        
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-black sm:text-2xl">
                Данные профиля
            </h2>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$editing): ?>
                <button
                    type="button"
                    wire:click="edit"
                    class="w-fit cursor-pointer text-sm font-semibold text-accent transition hover:opacity-70 sm:text-base"
                >
                    Редактировать
                </button>
            <?php else: ?>
                <button
                    type="button"
                    wire:click="cancel"
                    class="w-fit cursor-pointer text-sm font-semibold text-accent transition hover:opacity-70 sm:text-base"
                >
                    Отменить
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        
        <div class="flex min-w-0 flex-col gap-6 sm:gap-8 lg:flex-row lg:gap-10">

            
            <div class="flex shrink-0 flex-col items-center gap-4 sm:flex-row sm:items-start lg:w-36 lg:flex-col lg:items-center">

                
                <div class="flex flex-col items-center gap-3">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($newAvatar): ?>
                        <img
                            src="<?php echo e($newAvatar->temporaryUrl()); ?>"
                            alt="Аватар"
                            class="aspect-square h-28 w-28 rounded-full object-cover sm:h-32 sm:w-32"
                        >
                    <?php elseif($form['avatar']): ?>
                        <img
                            src="<?php echo e(Storage::url($form['avatar'])); ?>"
                            alt="Аватар"
                            class="aspect-square h-28 w-28 rounded-full object-cover sm:h-32 sm:w-32"
                        >
                    <?php else: ?>
                        <div class="flex h-28 w-28 items-center justify-center rounded-full bg-gray-200 text-sm text-gray-500 sm:h-32 sm:w-32">
                            Нет фото
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editing): ?>
                        <label class="cursor-pointer whitespace-nowrap rounded-lg bg-[#F5F5F5] px-4 py-2.5 text-center text-xs font-medium text-[#4D4D4D] transition hover:bg-[#D9D9D9] sm:text-sm">
                            Изменить фото

                            <input
                                type="file"
                                wire:model="newAvatar"
                                accept="image/*"
                                class="hidden"
                            >
                        </label>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['newAvatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <span class="max-w-36 text-center text-xs text-red-500">
                            <?php echo e($message); ?>

                        </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <div wire:loading wire:target="newAvatar" class="text-xs text-gray-500">
                        Загрузка фото...
                    </div>
                </div>

                
                <div class="flex flex-col items-center gap-2 sm:items-start lg:items-center">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role === \App\UserRoles::User): ?>
                        <div class="rounded-lg bg-green-100 px-3 py-2 text-xs font-semibold text-green-900 sm:text-sm">
                            Пользователь
                        </div>
                    <?php elseif(auth()->user()->role === \App\UserRoles::Admin): ?>
                        <div class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-900 sm:text-sm">
                            Администратор
                        </div>
                    <?php elseif(auth()->user()->role === \App\UserRoles::Photographer): ?>
                        <div class="rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-900 sm:text-sm">
                            Фотограф
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>
            </div>

            
            <div class="flex min-w-0 flex-1 flex-col gap-4 sm:gap-5">

                
                <div class="w-full min-w-0">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editing): ?>
                        <?php if (isset($component)) { $__componentOriginalc1d2405c7f8100d77292f2d0299ccd96 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96 = $attributes; } ?>
<?php $component = App\View\Components\Form\Input::resolve(['name' => 'name','type' => 'text','model' => 'form.name','label' => 'ФИО'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Form\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96)): ?>
<?php $attributes = $__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96; ?>
<?php unset($__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc1d2405c7f8100d77292f2d0299ccd96)): ?>
<?php $component = $__componentOriginalc1d2405c7f8100d77292f2d0299ccd96; ?>
<?php unset($__componentOriginalc1d2405c7f8100d77292f2d0299ccd96); ?>
<?php endif; ?>
                    <?php else: ?>
                        <div class="w-full rounded-lg text-sm">
                            <p class="mb-2 block font-semibold text-slate-700">
                                ФИО
                            </p>

                            <p class="w-full break-words rounded-lg bg-[#F5F5F5] px-3.5 py-3">
                                <?php echo e($form['name']); ?>

                            </p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="w-full min-w-0">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editing): ?>
                        <?php if (isset($component)) { $__componentOriginalc1d2405c7f8100d77292f2d0299ccd96 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96 = $attributes; } ?>
<?php $component = App\View\Components\Form\Input::resolve(['name' => 'email','type' => 'email','model' => 'form.email','label' => 'Email'] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('form.input'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\App\View\Components\Form\Input::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96)): ?>
<?php $attributes = $__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96; ?>
<?php unset($__attributesOriginalc1d2405c7f8100d77292f2d0299ccd96); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc1d2405c7f8100d77292f2d0299ccd96)): ?>
<?php $component = $__componentOriginalc1d2405c7f8100d77292f2d0299ccd96; ?>
<?php unset($__componentOriginalc1d2405c7f8100d77292f2d0299ccd96); ?>
<?php endif; ?>
                    <?php else: ?>
                        <div class="w-full rounded-lg text-sm">
                            <p class="mb-2 block font-semibold text-slate-700">
                                Email
                            </p>

                            <p class="w-full break-all rounded-lg bg-[#F5F5F5] px-3.5 py-3">
                                <?php echo e($form['email']); ?>

                            </p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="w-full min-w-0">
                    <label class="mb-2 block text-xs text-gray-400">
                        Дата регистрации
                    </label>

                    <div class="w-full rounded-lg bg-[#F5F5F5] px-4 py-3 text-sm text-black">
                        <?php echo e(auth()->user()->created_at->format('d.m.Y')); ?>

                    </div>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editing): ?>
                    <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:flex-wrap">

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full rounded-lg bg-accent px-5 py-3 text-sm font-medium text-white transition hover:opacity-90 disabled:opacity-50 sm:w-auto sm:py-2.5"
                        >
                            <span wire:loading.remove wire:target="save">
                                Сохранить изменения
                            </span>

                            <span wire:loading wire:target="save">
                                Сохранение...
                            </span>
                        </button>

                        <button
                            type="button"
                            wire:click="cancel"
                            class="w-full rounded-lg bg-[#F5F5F5] px-5 py-3 text-sm font-medium text-black transition hover:bg-[#D9D9D9] sm:w-auto sm:py-2.5"
                        >
                            Отменить изменения
                        </button>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
                    <p class="text-sm font-medium text-green-600">
                        <?php echo e(session('success')); ?>

                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>
        </div>

    </form>
</div><?php /**PATH C:\OSPanel\home\kadr-bookings-portfolio\storage\framework\views/livewire/views/0ab9313c.blade.php ENDPATH**/ ?>