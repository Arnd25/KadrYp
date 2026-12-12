
@section('title', $hall->name . ' — КАДР')

<x-layout>
    <div>
        <section class="py-8 sm:py-10 md:py-14">
            <x-container>
                <div class="grid grid-cols-1 items-start gap-7 md:gap-9 lg:grid-cols-2 lg:gap-12">

                    {{-- Информация о зале --}}
                    <div class="flex min-w-0 flex-col gap-4 lg:pt-4">
                        <div>
                            <h1 class="text-2xl font-semibold leading-tight text-black-background sm:text-3xl md:text-[42px]">
                                Зал {{ $hall->name }}
                            </h1>

                            <p class="mt-3 w-full border-b-2 pb-5 text-sm leading-relaxed text-[#8B8B8B] sm:text-[15px]">
                                {{ $hall->description }}
                            </p>
                        </div>

                        {{-- Характеристики --}}
                        <div class="grid grid-cols-2 gap-2.5 sm:flex sm:flex-wrap">
                            <div class="rounded-xl bg-white px-3 py-3 text-center sm:px-5">
                                <p class="text-[11px] text-[#9A9A9A]">
                                    Площадь зала
                                </p>

                                <p class="mt-0.5 text-base font-semibold text-black-background sm:text-[17px]">
                                    {{ rtrim(rtrim(number_format((float) $hall->area, 1, ',', ''), '0'), ',') }} м²
                                </p>
                            </div>

                            <div class="rounded-xl bg-white px-3 py-3 text-center sm:px-5">
                                <p class="text-[11px] text-[#9A9A9A]">
                                    Высота потолка
                                </p>

                                <p class="mt-0.5 text-base font-semibold text-[#121212] sm:text-[17px]">
                                    {{ rtrim(rtrim(number_format((float) $hall->height, 1, ',', ''), '0'), ',') }} м
                                </p>
                            </div>
                        </div>

                        {{-- Цена и бронирование --}}
                        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:gap-3.5">
                            <span class="text-2xl font-bold tracking-tight text-accent sm:text-[26px] md:text-[30px]">
                                {{ number_format((float) $hall->price, 0, ',', ' ') }} ₽/ч
                            </span>

                            <a
                                href="{{ route('booking', ['hall' => $hall->id]) }}"
                                class="inline-flex w-full items-center justify-center rounded-xl bg-[#32287E] px-6 py-3.5 text-sm font-semibold text-white transition hover:bg-[#281f66] sm:w-auto"
                            >
                                Забронировать
                            </a>
                        </div>
                    </div>

                    {{-- Галерея --}}
                    <div class="flex min-w-0 flex-col gap-3 sm:gap-4" id="hall-gallery">
                        @if ($galleryUrls->isNotEmpty())
                            <div class="overflow-hidden rounded-xl bg-[#E5E5E5] sm:rounded-2xl">
                                <img
                                    id="hall-main-image"
                                    src="{{ $galleryUrls[0] }}"
                                    alt="{{ $hall->name }}"
                                    class="aspect-[16/10] w-full object-cover transition duration-300"
                                >
                            </div>

                            @if ($galleryUrls->count() > 1)
                                <div class="flex gap-2.5 overflow-x-auto px-1 py-2 sm:gap-3">
                                    @foreach ($galleryUrls as $index => $url)
                                        <button
                                            type="button"
                                            data-image="{{ $url }}"
                                            aria-label="Показать фотографию {{ $index + 1 }}"
                                            class="hall-thumbnail h-16 w-22 shrink-0 cursor-pointer overflow-hidden rounded-lg transition sm:h-19 sm:w-25 sm:rounded-xl
                                                {{ $index === 0
                                                    ? 'ring-2 ring-accent ring-offset-2 ring-offset-[#F7F7F4] opacity-100'
                                                    : 'opacity-65 hover:opacity-100' }}"
                                        >
                                            <img
                                                src="{{ $url }}"
                                                alt=""
                                                loading="lazy"
                                                class="h-full w-full object-cover"
                                            >
                                        </button>
                                    @endforeach
                                </div>
                            @endif
                        @else
                            <div class="flex aspect-[16/10] items-center justify-center rounded-xl bg-[#E5E5E5] sm:rounded-2xl">
                                <span class="text-sm text-[#878787]">
                                    Фотография отсутствует
                                </span>
                            </div>
                        @endif
                    </div>

                </div>
            </x-container>
        </section>

        {{-- О зале, оборудование и работы --}}
        <section class="bg-white pb-12 pt-8 sm:pb-16 sm:pt-10 md:pb-20 md:pt-12">
            <x-container>

                {{-- О зале --}}
                <div class="max-w-3xl">
                    <h2 class="text-2xl font-semibold text-[#121212] sm:text-[28px] md:text-[32px]">
                        О зале
                    </h2>

                    <div class="mt-4 text-sm leading-[1.7] text-[#3D3D3D] sm:mt-5 sm:text-[15px]">
                        {!! nl2br(e($hall->content)) !!}
                    </div>
                </div>

                {{-- Оборудование --}}
                @if ($hall->equipment->isNotEmpty())
                    <div class="mt-10 sm:mt-14">
                        <h2 class="text-2xl font-semibold text-black-background sm:text-[28px] md:text-[32px]">
                            Оборудование зала
                        </h2>

                        <div class="mt-5 grid grid-cols-2 gap-2.5 sm:mt-7 sm:grid-cols-3 sm:gap-3 md:grid-cols-4 lg:grid-cols-6">
                            @foreach ($hall->equipment as $item)
                                <div class="flex h-fit min-w-0 flex-col rounded-xl border border-[#EFEFEF] bg-white p-1 sm:rounded-2xl">
                                    <div class="flex aspect-square items-center justify-center overflow-hidden rounded-lg bg-[#FAFAFA] sm:rounded-xl">
                                        @if ($item->image)
                                            <img
                                                src="{{ Storage::url($item->image) }}"
                                                alt="{{ $item->name }}"
                                                loading="lazy"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            <span class="text-xs text-[#B0B0B0]">
                                                Нет фото
                                            </span>
                                        @endif
                                    </div>

                                    <div class="min-w-0 p-1 sm:p-2">
                                        <p class="mt-2 text-sm font-medium leading-snug text-[#1A1A1A] sm:mt-3 sm:text-base lg:text-lg">
                                            {{ $item->name }}
                                        </p>

                                        <p class="mt-1 text-xs text-[#8A8A8A] sm:text-sm">
                                            {{ $item->pivot->quantity }} шт.
                                        </p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Работы, снятые в этом зале --}}
                <div
                    class="mt-10 sm:mt-14"
                    x-data="{
                        open: false,
                        list: {{ \Illuminate\Support\Js::from($works) }},
                        index: 0,

                        show(i) {
                            this.index = i;
                            this.open = true;
                            document.body.style.overflow = 'hidden';
                        },

                        close() {
                            this.open = false;
                            document.body.style.overflow = '';
                        },

                        prev() {
                            this.index = (this.index - 1 + this.list.length) % this.list.length;
                        },

                        next() {
                            this.index = (this.index + 1) % this.list.length;
                        }
                    }"
                    @keydown.escape.window="if (open) close()"
                    @keydown.arrow-left.window="if (open) prev()"
                    @keydown.arrow-right.window="if (open) next()"
                >
                    <h2 class="text-2xl font-semibold text-black-background sm:text-[28px] md:text-[32px]">
                        Работы, снятые в этом зале
                    </h2>

                    @if ($works->isNotEmpty())
                        <div class="mt-5 grid grid-cols-2 gap-2.5 sm:mt-7 sm:grid-cols-3 sm:gap-3 md:grid-cols-4">
                            @foreach ($works as $i => $url)
                                <button
                                    type="button"
                                    class="aspect-[4/3] overflow-hidden rounded-xl bg-[#EDEDED] sm:rounded-2xl"
                                    @click="show({{ $i }})"
                                >
                                    <img
                                        src="{{ $url }}"
                                        alt="Работа из зала {{ $hall->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 hover:scale-[1.03]"
                                    >
                                </button>
                            @endforeach
                        </div>

                        {{-- Просмотр фотографий --}}
                        <div
                            x-show="open"
                            x-cloak
                            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-3 sm:p-4"
                            @click.self="close()"
                            style="display: none"
                        >
                            <button
                                type="button"
                                class="absolute right-3 top-3 rounded-full bg-white/15 px-3 py-2 text-sm text-white hover:bg-white/25 sm:right-4 sm:top-4"
                                @click="close()"
                            >
                                Закрыть
                            </button>

                            <button
                                type="button"
                                class="absolute left-2 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-3 py-2 text-2xl text-white hover:bg-white/25 sm:left-8 sm:px-4"
                                @click.stop="prev()"
                                x-show="list.length > 1"
                            >
                                ‹
                            </button>

                            <img
                                :src="list[index]"
                                alt="Предпросмотр"
                                class="max-h-[80vh] max-w-[90vw] rounded-xl object-contain sm:max-h-[85vh] sm:max-w-[92vw]"
                                @click.stop
                            >

                            <button
                                type="button"
                                class="absolute right-2 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-3 py-2 text-2xl text-white hover:bg-white/25 sm:right-8 sm:px-4"
                                @click.stop="next()"
                                x-show="list.length > 1"
                            >
                                ›
                            </button>

                            <div
                                class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/50 px-3 py-1 text-sm text-white"
                                x-text="(index + 1) + ' / ' + list.length"
                            ></div>
                        </div>
                    @else
                        <p class="mt-4 text-sm text-[#8A8A8A] sm:mt-5">
                            Пока нет опубликованных работ из этого зала.
                        </p>
                    @endif
                </div>

            </x-container>
        </section>
    </div>

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>

    {{-- Переключение главного изображения --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const gallery = document.getElementById('hall-gallery');

            if (!gallery) return;

            const mainImage = gallery.querySelector('#hall-main-image');
            const thumbnails = gallery.querySelectorAll('.hall-thumbnail');

            if (!mainImage || !thumbnails.length) return;

            thumbnails.forEach(btn => {
                btn.addEventListener('click', () => {
                    const url = btn.dataset.image;

                    if (!url) return;

                    mainImage.src = url;

                    thumbnails.forEach(t => {
                        t.classList.remove(
                            'ring-2',
                            'ring-[#32287E]',
                            'ring-offset-2',
                            'ring-offset-[#F7F7F4]',
                            'opacity-100'
                        );

                        t.classList.add('opacity-65');
                    });

                    btn.classList.remove('opacity-65');

                    btn.classList.add(
                        'ring-2',
                        'ring-[#32287E]',
                        'ring-offset-2',
                        'ring-offset-[#F7F7F4]',
                        'opacity-100'
                    );
                });
            });
        });
    </script>
</x-layout>
