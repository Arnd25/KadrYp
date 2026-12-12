<x-layout title="Бронирование">
    <main class="bg-[#F1F2ED] py-16">
        <x-container>
            <div class="mb-10">
                <p class="mb-3 text-sm font-medium text-[#32287E]">
                    ФОТОСТУДИЯ «КАДР»
                </p>

                <h1 class="text-4xl font-semibold">
                    Бронирование зала
                </h1>

                <p class="mt-3 text-gray-500">
                    Выберите зал, дату и время съёмки.
                </p>
            </div>

            <livewire:booking.create />
        </x-container>
    </main>
</x-layout>
