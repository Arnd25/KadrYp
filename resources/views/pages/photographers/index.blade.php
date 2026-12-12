
@section('title', 'Наши фотографы — КАДР')

<x-layout>
    <section class="bg-[#F1F2ED] py-8 sm:py-12 md:py-16 lg:py-20">
        <x-container>
            <div class="mb-6 sm:mb-8">
                <h1 class="text-3xl font-semibold text-[#121212] sm:text-4xl md:text-[40px]">
                    Наши фотографы
                </h1>

                <p class="mt-2 text-sm text-[#878787] sm:text-base">
                    Профессионалы с опытом работы в разных жанрах
                </p>
            </div>

            <div class="grid grid-cols-2 gap-x-3 gap-y-6 sm:grid-cols-3 sm:gap-x-4 sm:gap-y-8 lg:grid-cols-5 lg:gap-5">
                @forelse($photographers as $photographer)
                    <a
                        href="{{ route('photographer.show', $photographer) }}"
                        class="group flex min-w-0 flex-col"
                    >
                        <div class="aspect-[3/4] overflow-hidden rounded-lg bg-[#D9D9D9] sm:rounded-xl">
                            @if($photographer->user?->avatar)
                                <img
                                    src="{{ Storage::url($photographer->user->avatar) }}"
                                    alt="{{ $photographer->user->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            @else
                                <div class="h-full w-full bg-gradient-to-br from-[#d9d9d9] to-[#aaa]"></div>
                            @endif
                        </div>

                        <strong class="mt-2 text-base font-semibold leading-snug text-[#121212] transition group-hover:text-accent sm:mt-3 sm:text-lg md:text-xl">
                            {{ $photographer->user->name }}
                        </strong>
                    </a>
                @empty
                    <p class="col-span-full text-sm text-[#878787] sm:text-base">
                        Фотографы пока не добавлены.
                    </p>
                @endforelse
            </div>
        </x-container>
    </section>
</x-layout>
