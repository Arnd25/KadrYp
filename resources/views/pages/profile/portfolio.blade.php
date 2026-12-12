
<x-layout>
    <x-container>
        <div class="mt-5 grid w-full grid-cols-1 items-start gap-5 sm:mt-8 sm:gap-6 lg:mt-10 lg:grid-cols-6 lg:gap-10">

            {{-- Навигация профиля --}}
            <div class="min-w-0 lg:col-span-2">
                <x-profile-navigation/>
            </div>

            {{-- Портфолио --}}
            <div class="flex min-w-0 flex-col gap-4 rounded-xl bg-white p-4 sm:p-5 lg:col-span-4">

                <div class="flex flex-col gap-1">
                    <h1 class="text-2xl font-semibold text-[#121212] sm:text-3xl lg:text-4xl">
                        Портфолио
                    </h1>

                    <p class="text-xs text-[#808080] sm:text-sm">
                        Описание, опыт и стоимость ваших услуг
                    </p>
                </div>

                <livewire:portfolio.edit/>

            </div>
        </div>
    </x-container>
</x-layout>
