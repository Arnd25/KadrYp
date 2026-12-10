@props(['name', 'label' => null, 'type' => 'text', 'model', 'disabled'])

<div class="">
    @if($label)
        <label for="{{ $name }}" class="block text-sm font-semibold text-slate-700 mb-2">{{ $label }}</label>
    @endif
    <input
        type="{{ $type }}"
        name="{{ $name }}"
        @if($disabled)
            disabled
        @endif
        wire:model="{{$model}}"
        {{ $attributes->merge([
            'class' => 'w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-900'
        ]) }}
    >
    @error($name)
        <p class="mt-1.5 text-xs font-medium text-rose-500">{{ $message }}</p>
    @enderror
</div>
