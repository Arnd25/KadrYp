
<x-layout>
    <x-container>
        <div class="mt-5 grid w-full grid-cols-1 items-start gap-5 sm:mt-8 sm:gap-6 lg:mt-10 lg:grid-cols-6 lg:gap-10">

            {{-- Навигация профиля --}}
            <div class="min-w-0 lg:col-span-2">
                <x-profile-navigation/>
            </div>

            {{-- Мои альбомы --}}
            <div class="flex min-w-0 flex-col gap-5 rounded-xl bg-white p-4 sm:p-5 lg:col-span-4">

                {{-- Заголовок --}}
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div class="flex min-w-0 flex-col gap-1">
                        <h1 class="text-2xl font-semibold text-[#121212] sm:text-3xl lg:text-4xl">
                            Мои альбомы
                        </h1>

                        <p class="text-xs text-[#808080] sm:text-sm">
                            Вы видите и редактируете только свои альбомы
                        </p>
                    </div>

                    <x-button
                        text="Новый альбом"
                        href="{{ route('album.create') }}"
                        type="link"
                    />
                </div>

                {{-- Альбомы --}}
                <div class="grid grid-cols-1 gap-4 min-[480px]:grid-cols-2 md:grid-cols-3 sm:gap-5">

                    @foreach($albums as $album)
                        <a
                            href="{{ route('profile.albums.edit', $album) }}"
                            wire:key="album-{{ $album->id }}"
                            class="group relative block min-w-0 overflow-hidden rounded-xl bg-[#D9D9D9]"
                        >
                            <div class="aspect-[4/5] w-full">
                                @if(!empty($album->images))
                                    <img
                                        src="{{ Storage::url($album->images[0]) }}"
                                        alt="{{ $album->title }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-sm text-gray-500">
                                        Нет фотографий
                                    </div>
                                @endif
                            </div>

                            <div class="absolute inset-0 flex items-end bg-gradient-to-b from-transparent via-black/10 to-black/85 p-3 sm:p-4">
                                <div class="flex w-full min-w-0 flex-col gap-1">
                                    <h3 class="truncate text-base font-semibold text-white sm:text-lg">
                                        {{ $album->title }}
                                    </h3>

                                    <div class="flex flex-wrap items-end justify-between gap-x-2 gap-y-1">
                                        <p class="text-xs text-[#D0D0D0] sm:text-sm">
                                            {{ count($album->images) }} фотографий
                                        </p>

                                        <p class="text-[11px] text-[#D0D0D0] sm:text-xs">
                                            {{ $album->created_at->translatedFormat('j F Y') }}
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </a>
                    @endforeach

                </div>

                {{-- Если альбомов нет --}}
                @if($albums->isEmpty())
                    <div class="flex flex-col items-center justify-center gap-3 rounded-xl border border-dashed border-[#D9D9D9] px-4 py-12 text-center">
                        <p class="text-base font-medium text-[#121212]">
                            У вас пока нет альбомов
                        </p>

                        <p class="text-sm text-[#808080]">
                            Создайте первый альбом, чтобы добавить фотографии.
                        </p>

                        <x-button
                            text="Создать альбом"
                            href="{{ route('album.create') }}"
                            type="link"
                        />
                    </div>
                @endif

            </div>
        </div>
    </x-container>
</x-layout>
