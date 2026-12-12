
<x-layout>
    <section class="py-6 sm:py-8 md:py-10">
        <x-container>

            {{-- Информация о фотографе --}}
            <div class="flex flex-col gap-5 rounded-xl border border-[#E6E6E6] bg-white p-4 sm:p-5 md:gap-6 md:p-6">

                <h1 class="text-3xl font-bold leading-tight text-[#121212] sm:text-4xl md:text-5xl">
                    {{ $photographer->user->name }}
                </h1>

                <div class="flex flex-col-reverse gap-6 md:flex-row md:items-start md:justify-between md:gap-8 lg:gap-12">

                    {{-- О себе и статистика --}}
                    <div class="flex min-w-0 flex-1 flex-col gap-4">
                        <div>
                            <h2 class="text-2xl font-bold text-[#121212] sm:text-3xl">
                                Обо мне
                            </h2>

                            <p class="mt-2 text-base leading-relaxed text-[#2B2B2B] sm:text-lg">
                                {{ $photographer->about }}
                            </p>
                        </div>

                        {{-- Статистика --}}
                        <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3">
                            <div class="flex flex-col items-center justify-center rounded-lg border border-[#EEEEEE] px-2 py-4 text-center">
                                <span class="text-xl font-semibold sm:text-2xl">
                                    {{ $photographer->albums->count() }}
                                </span>
                                <span class="text-sm text-[#878787] sm:text-base">
                                    Альбомов
                                </span>
                            </div>

                            <div class="flex flex-col items-center justify-center rounded-lg border border-[#EEEEEE] px-2 py-4 text-center">
                                <span class="text-xl font-semibold sm:text-2xl">
                                    {{ $photographer->bookings->count() }}
                                </span>
                                <span class="text-sm text-[#878787] sm:text-base">
                                    Сессий
                                </span>
                            </div>

                            <div class="col-span-2 flex flex-col items-center justify-center rounded-lg border border-[#EEEEEE] px-2 py-4 text-center sm:col-span-1">
                                <span class="text-xl font-semibold sm:text-2xl">
                                    {{ $photographer->experience }} лет
                                </span>
                                <span class="text-sm text-[#878787] sm:text-base">
                                    Опыта
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Фотография --}}
                    @if($photographer->user?->avatar)
                        <div class="mx-auto w-full max-w-[220px] shrink-0 sm:max-w-[260px] md:mx-0 md:max-w-[240px] lg:max-w-[300px]">
                            <img
                                src="{{ Storage::url($photographer->user->avatar) }}"
                                alt="{{ $photographer->user->name }}"
                                class="aspect-square w-full rounded-full object-cover"
                            >
                        </div>
                    @endif

                </div>
            </div>

            {{-- Альбомы --}}
            <div class="mt-8 flex flex-col gap-4 sm:mt-10">
                <h2 class="text-2xl font-bold text-[#121212] sm:text-3xl md:text-4xl">
                    Мои альбомы
                </h2>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 md:grid-cols-4 md:gap-5 lg:gap-6">
                    @forelse($photographer->albums as $album)
                        <a
                            href="{{ route('album.show', $album) }}"
                            class="group relative aspect-[4/5] min-w-0 overflow-hidden rounded-lg bg-[#D9D9D9] sm:rounded-xl"
                        >
                            @if(!empty($album->images[0]))
                                <img
                                    src="{{ Storage::url($album->images[0]) }}"
                                    alt="{{ $album->title }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            @endif

                            <div class="absolute inset-0 z-10 bg-gradient-to-b from-black/0 via-black/0 to-black/60"></div>

                            <div class="absolute bottom-0 left-0 z-20 flex w-full flex-col gap-1 p-2.5 text-white sm:p-3">
                                <h3 class="line-clamp-2 text-sm font-semibold leading-snug sm:text-base md:text-lg">
                                    {{ $album->title }}
                                </h3>

                                <p class="text-xs text-white/80 sm:text-sm">
                                    {{ count($album->images ?? []) }} фотографий
                                </p>
                            </div>
                        </a>
                    @empty
                        <p class="col-span-full text-sm text-[#878787] sm:text-base">
                            У фотографа пока нет альбомов.
                        </p>
                    @endforelse
                </div>
            </div>

        </x-container>
    </section>
</x-layout>
