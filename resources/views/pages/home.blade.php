
@section('title', 'КАДР — пространство для ваших идей')

<x-layout type="home">

    {{-- Hero --}}
    <section
        class="relative flex items-center overflow-hidden bg-cover bg-center bg-no-repeat"
        style="background-image: url('{{ Storage::url('hero.jpg') }}')"
    >
        <div class="absolute inset-0">
            <div class="absolute inset-0 z-[1] bg-gradient-to-b from-transparent to-black/50"></div>
            <div class="absolute inset-0 z-[2] bg-gradient-to-l from-transparent to-black/30"></div>
        </div>

        <div class="relative z-[3] w-full">
            <x-container>
                <div class="flex flex-col gap-4 py-24 sm:gap-5 sm:py-32 md:py-40 lg:py-50">
                    <h1 class="max-w-3xl text-3xl font-bold leading-tight text-white sm:text-4xl md:text-5xl">
                        Пространство для ваших идей
                    </h1>

                    <p class="max-w-2xl text-sm leading-relaxed text-gray-dark sm:text-base md:text-lg">
                        Три уникальных зала · Профессиональные фотографы · Почасовая аренда
                    </p>

                    <div class="flex flex-col gap-3 pt-2 sm:flex-row sm:gap-4">
                        <a
                            href="{{ route('booking') }}"
                            class="flex items-center justify-center rounded-md bg-accent px-5 py-3 text-sm font-semibold text-white transition hover:opacity-80 sm:text-base"
                        >
                            Забронировать зал
                        </a>

                        <a
                            href="{{ route('halls.index') }}"
                            class="flex items-center justify-center rounded-md bg-[#333333] px-5 py-3 text-sm font-semibold text-white transition hover:bg-[#444444] sm:text-base"
                        >
                            Просмотреть залы
                        </a>
                    </div>
                </div>
            </x-container>
        </div>
    </section>

    {{-- Залы --}}
    <section class="py-12 sm:py-16 md:py-20">
        <x-container>
            <div class="mb-6 flex items-center justify-between sm:mb-10">
                <h2 class="text-2xl font-semibold text-black-background sm:text-3xl md:text-4xl">
                    Наши залы
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 lg:gap-5">
                @foreach ($halls as $hall)
                    <a
                        href="{{ route('halls.show', $hall) }}"
                        class="group relative min-h-[250px] overflow-hidden rounded-xl sm:min-h-[280px] lg:min-h-[320px]
                            {{ $loop->iteration === 1 || $loop->iteration === 3 ? 'lg:col-span-2' : '' }}
                            {{ $loop->iteration === 2 ? 'lg:row-span-2' : '' }}"
                    >
                        @if ($hall->cover_image)
                            <img
                                src="{{ Storage::url($hall->cover_image) }}"
                                alt="{{ $hall->name }}"
                                class="absolute inset-0 h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        @else
                            <div class="absolute inset-0 h-full w-full bg-gray-dark"></div>
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/70 via-transparent to-transparent"></div>

                        <span class="absolute bottom-4 left-4 text-xl font-semibold text-white sm:bottom-6 sm:left-6 sm:text-2xl">
                            {{ $hall->name }}
                        </span>
                    </a>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- Работы --}}
    <section class="bg-black-background py-12 sm:py-16 md:py-20">
        <x-container>
            <div class="mb-6 sm:mb-10">
                <h2 class="text-2xl font-semibold text-white sm:text-3xl md:text-4xl">
                    Работы, снятые в наших залах
                </h2>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4 lg:gap-5">
                @foreach ($albums as $album)
                    <a
                        href="{{ route('album.show', $album) }}"
                        class="group relative aspect-[4/5] overflow-hidden rounded-xl bg-[#323232]"
                    >
                        @if (!empty($album->images[0]))
                            <img
                                src="{{ Storage::url($album->images[0]) }}"
                                alt="{{ $album->title }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        @endif

                        <div class="absolute inset-0 bg-gradient-to-t from-black/80 via-transparent to-transparent"></div>

                        <div class="absolute bottom-0 left-0 p-4 text-white sm:p-5">
                            <strong class="block text-base sm:text-lg">
                                {{ $album->title }}
                            </strong>

                            <small class="mt-1 block text-white/70">
                                {{ count($album->images ?? []) }} фотографий
                            </small>
                        </div>
                    </a>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- Фотографы --}}
    <section class="py-12 sm:py-16 md:py-20">
        <x-container>
            <div class="flex flex-col gap-6 sm:gap-8">

                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <h2 class="text-2xl font-semibold text-black-background sm:text-3xl md:text-4xl">
                        Наши фотографы
                    </h2>

                    <a
                        href="{{ route('home') }}"
                        class="flex w-fit items-center justify-center rounded-md bg-accent px-4 py-2.5 text-sm font-semibold text-white transition hover:opacity-80 sm:text-base"
                    >
                        Подробнее
                    </a>
                </div>

                <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 sm:gap-5 lg:grid-cols-5">
                    @foreach ($photographers as $photographer)
                        <a
                            href="{{ route('photographer.show', $photographer) }}"
                            class="group min-w-0"
                        >
                            <div class="aspect-[3/4] overflow-hidden rounded-lg bg-gray-dark">
                                @if ($photographer->user?->avatar)
                                    <img
                                        src="{{ Storage::url($photographer->user->avatar) }}"
                                        alt="{{ $photographer->user->name }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                @endif
                            </div>

                            <strong class="mt-3 block text-base font-semibold text-black-background transition group-hover:text-accent sm:mt-4 sm:text-xl">
                                {{ $photographer->user->name }}
                            </strong>
                        </a>
                    @endforeach
                </div>

            </div>
        </x-container>
    </section>

    {{-- FAQ --}}
    <section id="faq" class="bg-black-background py-12 sm:py-16">
        <x-container>
            <div class="flex flex-col items-center gap-6 sm:gap-8">
                <h2 class="text-center text-2xl font-semibold text-white sm:text-3xl md:text-4xl">
                    Ответы на вопросы
                </h2>

                <div class="grid w-full grid-cols-1 gap-3 sm:grid-cols-2 sm:gap-4">
                    @foreach ($faqs as $faq)
                        <div class="flex w-full flex-col gap-2 rounded-lg bg-white px-4 py-4 sm:gap-3 sm:py-5">
                            <h3 class="text-base font-semibold sm:text-xl">
                                {{ $faq->question }}
                            </h3>

                            <p class="text-sm text-[#878787] sm:text-base">
                                {{ $faq->answer }}
                            </p>
                        </div>
                    @endforeach
                </div>
            </div>
        </x-container>
    </section>

    {{-- Обратное обращение --}}
    <section id="contact" class="py-12 sm:py-16">
        <x-container>
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 md:gap-12 lg:gap-24">

                {{-- Контактная информация --}}
                <div>
                    <h2 class="text-3xl font-semibold text-black-background sm:text-4xl md:text-5xl">
                        Остались вопросы?
                    </h2>

                    <p class="mt-4 max-w-xl text-sm leading-relaxed text-[#848484] sm:text-base md:text-lg">
                        Напишите нам, и мы поможем подобрать зал, расскажем об услугах и ответим на ваши вопросы.
                        Ответим в течение двух часов в рабочее время. Ежедневно 9:00–22:00.
                    </p>

                    <div class="mt-6 space-y-4 text-base sm:text-lg">
                        <div>
                            <p class="font-semibold text-[#878787]">Телефон</p>
                            <a
                                href="tel:+72342742323"
                                class="mt-1 inline-block font-medium text-black-background"
                            >
                                +7 (234) 274 23 23
                            </a>
                        </div>

                        <div>
                            <p class="font-semibold text-[#878787]">Почта</p>
                            <a
                                href="mailto:dfgdfg@mail.com"
                                class="mt-1 inline-block break-all font-medium text-black-background"
                            >
                                dfgdfg@mail.com
                            </a>
                        </div>

                        <div>
                            <p class="font-semibold text-[#878787]">Адрес</p>
                            <p class="mt-1 font-medium text-black-background">
                                400078 г. Волгоград, Козловская, дом 58, 2 (этаж)
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Форма обратной связи --}}
                <div class="mx-auto w-full max-w-[420px] rounded-lg bg-black-background p-4 text-white sm:p-6">
                    <h3 class="mb-5 text-center text-base font-medium">
                        Напишите нам
                    </h3>

                    <form
                        action="{{ route('contact') }}"
                        method="POST"
                        class="space-y-4"
                    >
                        @csrf

                        <div>
                            <label for="name" class="mb-1 block text-xs">
                                Ваше имя
                            </label>

                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Имя"
                                required
                                class="w-full rounded-lg bg-white px-3 py-2.5 text-sm text-black-background outline-none focus:ring-2 focus:ring-accent"
                            >
                        </div>

                        <div>
                            <label for="phone" class="mb-1 block text-xs">
                                Телефон
                            </label>

                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                data-mask="phone"
                                placeholder="+7 24232134234"
                                required
                                class="w-full rounded-lg bg-white px-3 py-2.5 text-sm text-black-background outline-none focus:ring-2 focus:ring-accent"
                            >
                        </div>

                        <div>
                            <label for="email" class="mb-1 block text-xs">
                                Ваша почта
                            </label>

                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="email@email.com"
                                required
                                class="w-full rounded-lg bg-white px-3 py-2.5 text-sm text-black-background outline-none focus:ring-2 focus:ring-accent"
                            >
                        </div>

                        <div>
                            <label for="message" class="mb-1 block text-xs">
                                Ваше сообщение
                            </label>

                            <textarea
                                id="message"
                                name="message"
                                rows="4"
                                placeholder="Текст"
                                required
                                class="w-full resize-none rounded-lg bg-white px-3 py-2.5 text-sm text-black-background outline-none focus:ring-2 focus:ring-accent"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-accent py-3 text-sm font-medium text-white transition hover:opacity-80"
                        >
                            Отправить
                        </button>

                        @if (session('success'))
                            <div class="flex justify-center rounded-lg bg-green-100 px-4 py-2 text-sm text-green-700">
                                {{ session('success') }}
                            </div>
                        @endif
                    </form>
                </div>

            </div>
        </x-container>
    </section>

</x-layout>
