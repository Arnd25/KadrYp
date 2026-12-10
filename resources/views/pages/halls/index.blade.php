@section('title', 'Залы студии — КАДР')

<x-layout>
    <section class="bg-[#F1F2ED] py-16 md:py-20">
        <x-container>
            <div class="mb-8">
                <h1 class="text-4xl font-semibold leading-tight text-black-background md:text-[40px]">
                    Залы студии
                </h1>
                <p class="mt-1 text-base text-[#878787]">
                    Выберите интерьер для вашей съёмки
                </p>
            </div>

            <div class="flex flex-col gap-8 md:gap-5">
                @forelse($halls as $hall)
                    <article class="grid grid-cols-2 items-center gap-5  md:gap-6.25">
                        <a href="{{ route('halls.show', $hall) }}"
                           class="group relative h-65 overflow-hidden rounded-[10px] bg-gray-dark md:h-75">
                            @if($hall->cover_image)
                                <img src="{{ Storage::url($hall->cover_image) }}"
                                     alt="{{ $hall->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="h-full w-full bg-linear-to-br from-[#d9d9d9] to-[#aaa]"></div>
                            @endif
                        </a>

                        <div class="flex flex-col items-start gap-4 md:gap-4.75">
                            <h2 class="text-[26px] font-semibold leading-tight text-black-background md:text-[28px]">
                                {{ $hall->name }}
                            </h2>

                            <p class="text-base leading-relaxed text-[#878787]">
                                {{ $hall->description }}
                            </p>

                            <strong class="text-[22px] font-bold text-accent">
                                {{ number_format($hall->price, 0, ',', ' ') }} ₽/час
                            </strong>

                            <a href="{{ route('halls.show', $hall) }}"
                               class="inline-flex min-w-40 items-center justify-center rounded-lg bg-accent px-6 py-3 text-sm font-semibold text-white transition hover:opacity-80">
                                Подробнее
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="text-[#878787]">Пока нет доступных залов.</p>
                @endforelse
            </div>
        </x-container>
    </section>
</x-layout>
