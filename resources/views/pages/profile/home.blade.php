
<x-layout>
    <x-container>
        <div class="mt-5 grid w-full grid-cols-1 items-start gap-5 sm:mt-8 sm:gap-6 lg:mt-10 lg:grid-cols-6 lg:gap-10">

            {{-- Навигация профиля --}}
            <div class="min-w-0 lg:col-span-2">
                <x-profile-navigation/>
            </div>

            {{-- Редактирование профиля --}}
            <div class="min-w-0 lg:col-span-4">
                <livewire:profile.edit/>
            </div>

        </div>
    </x-container>
</x-layout>
