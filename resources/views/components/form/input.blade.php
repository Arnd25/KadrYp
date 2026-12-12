
@props([
    'name',
    'label' => null,
    'type' => 'text',
    'model',
    'disabled' => false,
])

<div class="w-full">
    @if($label)
        <label
            for="{{ $name }}"
            class="mb-2 block text-sm font-semibold text-slate-700"
        >
            {{ $label }}
        </label>
    @endif

    <input
        id="{{ $name }}"
        type="{{ $type }}"
        name="{{ $name }}"
        @disabled($disabled)
        wire:model.live="{{ $model }}"
        @if($attributes->get('data-mask') === 'phone')
            data-mask="phone"
        inputmode="numeric"
        @endif
        {{ $attributes->except('data-mask')->merge([
            'class' => 'w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900 outline-none transition focus:border-[#32287E]'
        ]) }}
    >

    @error($model)
    <p class="mt-1.5 text-xs font-medium text-rose-500">
        {{ $message }}
    </p>
    @enderror
</div>
