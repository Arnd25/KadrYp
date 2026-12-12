
@section('title', 'Залы студии — КАДР')

<x-layout>
    <section class="bg-[#F1F2ED] py-10 sm:py-12 md:py-20">
        <x-container>
            <div class="mb-7 sm:mb-8">
                <h1 class="text-3xl font-semibold leading-tight text-black-background sm:text-4xl md:text-[40px]">
                    Залы студии
                </h1>

                <p class="mt-2 text-sm text-[#878787] sm:text-base">
                    Выберите интерьер для вашей съёмки
                </p>
            </div>

            <div class="flex flex-col gap-8 sm:gap-10 md:gap-8">
                @forelse($halls as $hall)
                    <article class="grid grid-cols-1 items-center gap-4 sm:gap-5 md:grid-cols-2 md:gap-6.25">

                        {{-- Фото зала --}}
                        <a
                            href="{{ route('halls.show', $hall) }}"
                            class="group relative h-60 overflow-hidden rounded-[10px] bg-gray-dark sm:h-80 md:h-75"
                        >
                            @if($hall->cover_image)
                                <img
                                    src="{{ Storage::url($hall->cover_image) }}"
                                    alt="{{ $hall->name }}"
                                    loading="lazy"
                                    class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            @else
                                <div class="h-full w-full bg-linear-to-br from-[#d9d9d9] to-[#aaa]"></div>
                            @endif
                        </a>

                        {{-- Информация --}}
                        <div class="flex min-w-0 flex-col items-start gap-3 sm:gap-4 md:gap-4.75">
                            <h2 class="text-2xl font-semibold leading-tight text-black-background sm:text-[26px] md:text-[28px]">
                                {{ $hall->name }}
                            </h2>

                            <p class="text-sm leading-relaxed text-[#878787] sm:text-base">
                                {{ $hall->description }}
                            </p>

                            <strong class="text-xl font-bold text-accent sm:text-[22px]">
                                {{ number_format($hall->price, 0, ',', ' ') }} ₽/час
                            </strong>

                            <a
                                href="{{ route('halls.show', $hall) }}"
                                class="inline-flex w-full items-center justify-center rounded-lg bg-accent px-6 py-3 text-sm font-semibold text-white transition hover:opacity-80 sm:w-auto sm:min-w-40"
                            >
                                Подробнее
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-sm text-[#878787] sm:text-base">
                        Пока нет доступных залов.
                    </p>
                @endforelse
            </div>
        </x-container>
    </section>
</x-layout>
