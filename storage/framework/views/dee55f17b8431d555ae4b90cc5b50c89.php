<div
    x-data="{ open: false, image: '' }"
    @open-image.window="image = $event.detail; open = true"
    @keydown.escape.window="open = false"
>
    <div
        x-show="open"
        x-transition.opacity
        x-cloak
        class="fixed inset-0 z-[9999] flex items-center justify-center bg-black/90 p-3 sm:p-6"
        @click.self="open = false"
    >
        <button
            type="button"
            @click="open = false"
            class="absolute right-4 top-4 z-10 rounded-full bg-white/10 p-3 text-white transition hover:bg-white/20"
            aria-label="Закрыть изображение"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="size-6" fill="none"
                 viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <img
            :src="image"
            alt="Изображение"
            class="max-h-full max-w-full object-contain rounded-lg"
            @click.stop
        >
    </div>
</div>
<?php /**PATH C:\OSPanel\home\KadrYp\resources\views/components/image-viewer.blade.php ENDPATH**/ ?>