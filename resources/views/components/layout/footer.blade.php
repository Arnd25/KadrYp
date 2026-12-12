<footer class="mt-auto bg-black-background py-10 sm:py-12 text-white">
    <x-container>
        <div class="grid grid-cols-1 gap-10 sm:grid-cols-2 lg:grid-cols-[1.5fr_1fr_1fr] lg:gap-16">

            {{-- О студии --}}
            <div class="flex flex-col">
                <a href="{{ route('home') }}"
                   class="w-fit text-3xl font-bold tracking-wider text-white transition hover:text-accent">
                    КАДР
                </a>

                <p class="mt-5 max-w-sm text-sm leading-relaxed text-gray-dark">
                    Создаём пространство, где каждый кадр становится историей.
                    Арендуйте стильные фотозалы, воплощайте творческие идеи
                    и сохраняйте самые яркие моменты вместе с нами.
                </p>
            </div>

            {{-- Разделы --}}
            <div class="flex flex-col gap-3">
                <h3 class="mb-2 text-lg font-semibold">Разделы</h3>

                <a href="{{ route('halls.index') }}"
                   class="w-fit text-sm text-gray-dark transition hover:text-white">
                    Залы
                </a>

                <a href="{{ route('photographers') }}"
                   class="w-fit text-sm text-gray-dark transition hover:text-white">
                    Фотографы
                </a>

                <a href="{{ route('booking') }}"
                   class="w-fit text-sm text-gray-dark transition hover:text-white">
                    Бронирование
                </a>

                <a href="{{ route('rules') }}"
                   class="w-fit text-sm text-gray-dark transition hover:text-white">
                    Правила
                </a>

                <a href="mailto:maild@mail.com"
                   class="w-fit text-sm text-gray-dark transition hover:text-white">
                    Связаться с нами
                </a>
            </div>

            {{-- Контакты --}}
            <div class="flex flex-col gap-3">
                <h3 class="mb-2 text-lg font-semibold">Контакты</h3>

                <a href="tel:+72342742323"
                   class="w-fit text-sm text-gray-dark transition hover:text-white">
                    +7 (234) 274 23 23
                </a>

                <a href="mailto:maild@mail.com"
                   class="w-fit text-sm text-gray-dark transition hover:text-white">
                    maild@mail.com
                </a>

                <p class="max-w-xs text-sm leading-relaxed text-gray-dark">
                    400078 г. Волгоград, Козловская, дом 58, 2 (этаж)
                </p>

                <p class="text-sm text-gray-dark">
                    с 9:00 до 22:00
                </p>
            </div>

        </div>
    </x-container>
</footer>
