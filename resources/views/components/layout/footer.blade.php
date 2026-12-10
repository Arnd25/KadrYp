<footer class="bg-black-background py-12 mt-auto text-white">
    <x-container>
        <div class="flex justify-between">
            <div>
                <a href="{{ route('home') }}" class="text-3xl font-bold tracking-wider text-white transition hover:text-accent">
                    КАДР
                </a>
                <p class="mt-5 max-w-sm text-sm leading-relaxed text-gray-dark">
                    Создаём пространство, где каждый кадр становится историей.
                    Арендуйте стильные фотозалы, воплощайте творческие идеи
                    и сохраняйте самые яркие моменты вместе с нами.
                </p>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="mb-2 text-lg font-semibold">Разделы</h3>
                <a href="{{ route('halls.index') }}" class="w-fit text-sm text-gray-dark transition hover:text-white">Залы</a>
                <a href="{{ route('photographers') }}" class="w-fit text-sm text-gray-dark transition hover:text-white">Фотографы</a>
                <a href="{{ route('booking') }}" class="w-fit text-sm text-gray-dark transition hover:text-white">Бронирование</a>
                <a href="{{ route('rules') }}" class="w-fit text-sm text-gray-dark transition hover:text-white">Правила</a>
                <a href="mailto:maild@mail.com" class="w-fit text-sm text-gray-dark transition hover:text-white">Связаться с нами</a>
            </div>

            <div class="flex flex-col gap-3">
                <h3 class="mb-2 text-lg font-semibold">Контакты</h3>
                <a href="tel:+72342742323" class="w-fit text-sm text-gray-dark transition hover:text-white">+7 (234) 274 23 23</a>
                <a href="mailto:maild@mail.com" class="w-fit text-sm text-gray-dark transition hover:text-white">maild@mail.com</a>
                <p class="text-sm leading-relaxed text-gray-dark">400078 г. Волгоград, Козловская, дом 58, 2 (этаж)</p>
                <p class="text-sm text-gray-dark">с 9:00 до 22:00</p>
            </div>
        </div>
    </x-container>
</footer>
