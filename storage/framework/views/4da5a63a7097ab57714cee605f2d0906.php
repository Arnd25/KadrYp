<?php
use Livewire\Component;
?>

<div class="w-full col-span-4 rounded-xl bg-white p-6 md:p-8">

    <form wire:submit="save" class="flex flex-col gap-5">

        
        <div class=" flex items-center justify-between">
            <h2 class="text-xl font-semibold text-black">
                Данные профиля
            </h2>

            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$editing): ?>
                <button
                    type="button"
                    wire:click="edit"
                    class="text-lg font-semibold cursor-pointer text-accent hover:opacity-70"
                >
                    Редактировать
                </button>
            <?php else: ?>
                <button
                    type="button"
                    wire:click="cancel"
                    class="text-lg font-semibold cursor-pointer text-accent hover:opacity-70"
                >
                    Редактировать
                </button>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </div>

        <div class="flex gap-12">

            
            <div class="flex flex-col items-center gap-4">

                
                <div class="flex flex-col items-center gap-3">

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($newAvatar): ?>
                        <img
                            src="<?php echo e($newAvatar->temporaryUrl()); ?>"
                            alt="Аватар"
                            class="w-32 aspect-square rounded-full object-cover"
                            style="max-width: 144px"
                        >
                    <?php elseif($form['avatar']): ?>
                        <img
                            src="<?php echo e(Storage::url($form['avatar'])); ?>"
                            alt="Аватар"
                            class="h-32 w-32 aspect-square rounded-full object-cover"
                            style="max-width: 144px"


                        >
                    <?php else: ?>
                        <div class="flex h-32 w-32 items-center justify-center rounded-full bg-gray-200 text-lg text-gray-500">
                            Нет фото
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editing): ?>
                            <label
                                class="cursor-pointer font-medium rounded-lg px-4 py-2 text-sm whitespace-nowrap text-[#4D4D4D]"
                                style="background-color: #f5f5f5; "
                            >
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
                    <span class="text-xs text-red-500">
                            <?php echo e($message); ?>

                        </span>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                </div>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(auth()->user()->role === \App\UserRoles::User): ?>
                    <div class="py-2 px-3 bg-green-100 text-green-900 rounded-lg text-sm font-semibold">Пользователь</div>
                <?php elseif(auth()->user()->role === \App\UserRoles::Admin): ?>
                    <div class="py-2 px-3 bg-red-100 text-red-900 rounded-lg text-sm font-semibold">Администратор</div>
                <?php elseif(auth()->user()->role === \App\UserRoles::Photographer): ?>
                    <div class="py-2 px-3 bg-blue-100 text-blue-900 rounded-lg text-sm font-semibold">Фотограф</div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            
            <div class="flex flex-col gap-4 w-full">

                
                <div class="w-full">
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
                        <div class="rounded-lg text-sm w-full">
                            <p class="block text-sm font-semibold text-slate-700 mb-2">ФИО</p>
                            <p class="bg-[#F5F5F5] px-3.5 py-2.5 w-full rounded-lg">
                                <?php echo e($form['name']); ?>

                            </p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="w-full">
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
                        <div class="rounded-lg text-sm w-full">
                            <p class="block text-sm font-semibold text-slate-700 mb-2">Email</p>
                            <p class="bg-[#F5F5F5] px-3.5 py-2.5 w-full rounded-lg">
                                <?php echo e($form['email']); ?>

                            </p>
                        </div>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                
                <div class="w-full">
                    <label class="mb-1.5 block text-xs text-gray-400">
                        Дата регистрации
                    </label>

                    <div class="rounded-lg bg-[#F5F5F5] px-4 py-3 text-sm text-black">
                        <?php echo e(auth()->user()->created_at->format('d.m.Y')); ?>

                    </div>
                </div>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($editing): ?>
                    <div class="flex flex-wrap gap-3 pt-1">

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="rounded-lg bg-accent px-5 py-2 text-sm font-medium text-white transition hover:opacity-90 disabled:opacity-50"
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
                            class="rounded-lg bg-[#F5F5F5] px-5 py-2 text-sm font-medium text-black transition hover:bg-[#D9D9D9]"
                        >
                            Отменить изменения
                        </button>

                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session()->has('success')): ?>
                    <p class="text-lg text-green-600">
                        <?php echo e(session('success')); ?>

                    </p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

            </div>
        </div>

    </form>
</div><?php /**PATH C:\OSPanel\home\KadrYp\storage\framework\views/livewire/views/61a91161.blade.php ENDPATH**/ ?>