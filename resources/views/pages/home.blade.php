
@section('title', 'КАДР — пространство для ваших идей')

<x-layout type="home">
    {{-- Hero        --}}
    <section
        class="relative flex items-center overflow-hidden bg-cover bg-center bg-no-repeat"
        style="background-image: url('{{ Storage::url('hero.jpg') }}')"
    >
        <div class="w-full absolute top-0 left-0 h-full">
            <div class="bg-linear-to-b absolute from-transparent z-1 top-0 to-black/50 w-full h-full"></div>
            <div class="bg-linear-to-l absolute from-transparent z-2 top-0 to-black/30 w-full h-full"></div>
        </div>
        <div class="z-2 w-full">
            <x-container>
                <div class="py-50 flex flex-col gap-5 z-5">
                    <h1 class="text-white font-bold text-5xl">
                        Пространство для ваших идей
                    </h1>
                    <p class="text-lg text-gray-dark">
                        Три уникальных зала · Профессиональные фотографы · Почасовая аренда
                    </p>

                    <div class="flex gap-4">
                        <a href="{{ route('booking') }}"
                           class="bg-accent rounded-md flex items-center px-4 py-2.5 font-semibold text-white">
                            Забронировать зал
                        </a>

                        <a href="{{ route('halls.index') }}"
                           class="bg-[#333333] rounded-md flex items-center px-4 py-2.5 font-semibold text-white">
                            Просмотреть залы
                        </a>
                    </div>
                </div>
            </x-container>
        </div>
    </section>
    {{-- Залы --}}
    <section class="py-20">
        <x-container>
            <div class="mb-10 flex items-center justify-between">
                <h2 class="text-3xl font-semibold text-black-background md:text-4xl">
                    Наши залы
                </h2>
            </div>

            <div class="grid grid-cols-3 gap-5 row-max">
                @foreach($halls as $hall)
                    <a href="{{ route('halls.show', $hall) }}"
                       class="overflow-hidden relative rounded-xl group group-hover:scale-105 transition duration-300
                        {{ $loop->iteration === 3 ? 'col-span-2 max-h-100' : '' }}
                        {{ $loop->iteration === 1 ? 'col-span-2 max-h-100' : '' }}
                        {{ $loop->iteration === 2 ? 'row-span-2' : '' }}"
                    >
                        @if($hall->cover_image)
                            <img
                                src="{{ asset('storage/'.$hall->cover_image) }}"
                                alt="{{ $hall->name }}"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @else
                            <div class="h-full w-full bg-gray-dark"></div>
                        @endif

                        <div class="absolute inset-0 bg-linear-to-t from-black/70 via-transparent to-transparent"></div>

                        <span class="absolute bottom-6 left-6 text-2xl font-semibold text-white">
                        {{ $hall->name }}
                    </span>
                    </a>
                @endforeach
            </div>
        </x-container>

    </section>

    {{-- работы --}}
    <section class="bg-black-background py-20">
        <x-container>
            <div class="mb-5 flex items-center justify-between gap-4">
                <h2 class="text-3xl font-semibold text-white md:text-4xl">
                    Работы, снятые в наших залах
                </h2>

            </div>

            <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($albums as $album)
                    <a href="{{ route('albums.show', $album) }}"
                       class="relative overflow-hidden rounded-xl bg-[#323232]">

                        @if($album->images[1])
                            <img src="{{ asset('storage/'.$album->images[1]) }}"
                                 alt="{{ $album->title }}"
                                 class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                        @endif

                        <div class="absolute inset-0 bg-linear-to-t from-black/80 via-transparent to-transparent"></div>

                        <div class="absolute bottom-0 left-0 p-5 text-white">
                            <strong class="block text-lg">{{ $album->title }}</strong>
                            <small class="mt-1 block text-white/70">
                                {{ count($album->images ?? []) ?: '' }} фотографий
                            </small>
                        </div>
                    </a>
                @endforeach
            </div>
        </x-container>
    </section>

    {{-- фотографы --}}
    <section class="py-20">
        <x-container>
            <div class="flex flex-col gap-5">

                <div class="flex items-center justify-between">
                    <h2 class="text-3xl font-semibold text-black-background md:text-4xl">
                        Наши фотографы
                    </h2>
                    <a href="{{ route('home') }}"
                       class="bg-accent rounded-md flex items-center px-4 py-2.5 font-semibold text-white">
                        Подробнее
                    </a>
                </div>
                <div class="grid grid-cols-2 gap-5 sm:grid-cols-3 lg:grid-cols-5">
                    @foreach($photographers as $photographer)
                        <a href="{{ route('photographer.show', $photographer) }}"
                           class="group">

                            @if($photographer->avatar)
                                <img src="{{ asset('storage/'.$photographer->avatar) }}"
                                     alt="{{ $photographer->name }}"
                                     class="h-full w-full object-cover rounded-lg">
                            @else
                                <div class="h-full w-full bg-gray-dark"></div>
                            @endif

                            <strong class="mt-4 block text-xl font-semibold text-black-background transition group-hover:text-accent">
                                {{ $photographer->name }}
                            </strong>
                        </a>
                    @endforeach
                </div>
            </div>
        </x-container>
    </section>
    {{-- FAQ --}}
    <section id="faq" class="py-10 bg-black-background">
        <x-container>
            <div class="flex flex-col items-center gap-6">
                <h2 class="text-4xl text-white font-semibold">Ответы на вопросы</h2>
                <div class="grid grid-cols-2 gap-4 w-full">
                    @foreach($faqs as $faq)
                    <div class="bg-white py-2 px-4 w-full rounded-lg flex flex-col gap-3">
                        <h3 class="text-xl font-semibold">{{$faq->question}}</h3>
                        <p class="text-[#878787]">{{$faq->answer}}</p>
                    </div>
                    @endforeach
                </div>
            </div>
        </x-container>
    </section>

    {{-- обратное обращение --}}
    <section id="contact" class=" py-16">
        <x-container>
            <div class="grid grid-cols-1 gap-12 md:grid-cols-2 lg:gap-24">

                {{-- Контактная информация --}}
                <div>
                    <h2 class="text-5xl font-semibold text-black-background">
                        Остались вопросы?
                    </h2>

                    <p class="mt-4 max-w-xl text-lg leading-relaxed text-[#848484]">
                        Напишите нам, и мы поможем подобрать зал, расскажем об услугах и ответим на ваши вопросы.
                        Ответим в течение двух часов в рабочее время. Ежедневно 9:00–22:00.
                    </p>

                    <div class="mt-4 space-y-2 text-lg">
                        <div>
                            <p class="text-[#878787] font-semibold">Телефон</p>
                            <a href="tel:+72342742323"
                               class="mt-1 inline-block font-medium text-black-background">
                                +7 (234) 274 23 23
                            </a>
                        </div>

                        <div>
                            <p class="text-[#878787] font-semibold">Почта</p>
                            <a href="mailto:dfgdfg@mail.com"
                               class="mt-1 inline-block font-medium text-black-background">
                                dfgdfg@mail.com
                            </a>
                        </div>

                        <div>
                            <p class="text-[#878787] font-semibold">Адрес</p>
                            <p class="mt-1 font-medium text-black-background">
                                400078 г. Волгоград, Козловская, дом 58, 2 (этаж)
                            </p>
                        </div>
                    </div>
                </div>

                {{-- Форма обратной связи --}}
                <div class="mx-auto w-full max-w-105 rounded-lg bg-black-background p-6 text-white">
                    <h3 class="mb-4 text-center text-base font-medium">
                        Напишите нам
                    </h3>

                    <form action="{{route('contact')}}" method="POST" class="space-y-3">
                        @csrf
                        @method('POST')

                        <div>
                            <label for="name" class="mb-1 block text-xs">Ваше имя</label>
                            <input
                                type="text"
                                id="name"
                                name="name"
                                placeholder="Имя"
                                required
                                class="w-full rounded-lg bg-white px-3 py-2 text-xs text-black-background outline-none focus:ring-2 focus:ring-accent"
                            >
                        </div>

                        <div>
                            <label for="phone" class="mb-1 block text-xs">Телефон</label>
                            <input
                                type="tel"
                                id="phone"
                                name="phone"
                                data-mask="phone"
                                placeholder="+7 24232134234"
                                required
                                class="w-full rounded-lg bg-white px-3 py-2 text-xs text-black-background outline-none focus:ring-2 focus:ring-accent"
                            >
                        </div>

                        <div>
                            <label for="email" class="mb-1 block text-xs">Ваша почта</label>
                            <input
                                type="email"
                                id="email"
                                name="email"
                                placeholder="email@email.com"
                                required
                                class="w-full rounded-lg bg-white px-3 py-2 text-xs text-black-background outline-none focus:ring-2 focus:ring-accent"
                            >
                        </div>

                        <div>
                            <label for="message" class="mb-1 block text-xs">Ваше сообщение</label>
                            <textarea
                                id="message"
                                name="message"
                                rows="4"
                                placeholder="Текст"
                                required
                                class="w-full resize-none rounded-lg bg-white px-3 py-2 text-xs text-black-background outline-none focus:ring-2 focus:ring-accent"
                            ></textarea>
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-accent py-2 text-sm font-medium text-white transition hover:opacity-80"
                        >
                            Отправить
                        </button>
                        @if (session('success'))
                            <div class="rounded-lg bg-green-100 px-4 py-2 justify-center flex text-sm text-green-700">
                                {{ session('success') }}
                            </div>
                        @endif
                    </form>
                </div>

            </div>
        </x-container>
    </section>
</x-layout>
