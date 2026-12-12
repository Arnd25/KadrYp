
<div
    x-data="{ open: false }"
    class="relative flex items-center justify-between gap-4 rounded-2xl bg-white p-3"
>
    {{-- Логотип --}}
    <a class="shrink-0 text-2xl font-bold text-accent"
       href="{{ route('home') }}">
        КАДР
    </a>

    {{-- Навигация для компьютера --}}
    <nav class="hidden items-center gap-6 text-lg font-semibold text-[#878787] lg:flex">
        <a class="{{ request()->routeIs('home') ? 'text-accent' : 'transition-colors duration-200 hover:text-black' }}"
           href="{{ route('home') }}">Главная</a>

        <a class="{{ request()->routeIs('halls.*') ? 'text-accent' : 'transition-colors duration-200 hover:text-black' }}"
           href="{{ route('halls.index') }}">Залы</a>

        <a class="{{ request()->routeIs('photographer*') ? 'text-accent' : 'transition-colors duration-200 hover:text-black' }}"
           href="{{ route('photographers') }}">Фотографы</a>

        <a class="{{ request()->routeIs('booking*') ? 'text-accent' : 'transition-colors duration-200 hover:text-black' }}"
           href="{{ route('booking') }}">Бронирование</a>

        <a class="{{ request()->routeIs('rules') ? 'text-accent' : 'transition-colors duration-200 hover:text-black' }}"
           href="{{ route('rules') }}">Правила</a>
    </nav>

    {{-- Авторизация для компьютера --}}
    <div class="hidden shrink-0 lg:block">
        @auth
            <a class="inline-block rounded-xl bg-accent px-7.5 py-3 text-sm font-semibold text-white"
               href="{{ route('profile.home') }}">
                {{ auth()->user()->name }}
            </a>
        @else
            <a class="inline-block rounded-xl bg-accent px-7.5 py-3 text-sm font-semibold text-white"
               href="{{ route('auth.view') }}">
                Авторизация
            </a>
        @endauth
    </div>

    {{-- Кнопка меню на мобильных --}}
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open"
        aria-label="Открыть меню"
        class="flex size-11 shrink-0 items-center justify-center rounded-xl bg-accent text-white lg:hidden"
    >
        <svg x-show="!open" xmlns="http://www.w3.org/2000/svg"
             fill="none" viewBox="0 0 24 24" stroke="currentColor"
             class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
                  stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
        </svg>

        <svg x-show="open" x-cloak xmlns="http://www.w3.org/2000/svg"
             fill="none" viewBox="0 0 24 24" stroke="currentColor"
             class="size-6">
            <path stroke-linecap="round" stroke-linejoin="round"
                  stroke-width="2" d="M6 18 18 6M6 6l12 12"/>
        </svg>
    </button>

    {{-- Мобильное меню --}}
    <div
        x-show="open"
        x-cloak
        @click.outside="open = false"
        class="absolute left-0 right-0 top-full z-50 mt-2 rounded-2xl bg-white p-5 shadow-xl lg:hidden"
    >
        <nav class="flex flex-col gap-4 text-base font-semibold text-[#878787]">
            <a class="{{ request()->routeIs('home') ? 'text-accent' : 'hover:text-black' }}"
               href="{{ route('home') }}">Главная</a>

            <a class="{{ request()->routeIs('halls.*') ? 'text-accent' : 'hover:text-black' }}"
               href="{{ route('halls.index') }}">Залы</a>

            <a class="{{ request()->routeIs('photographer*') ? 'text-accent' : 'hover:text-black' }}"
               href="{{ route('photographers') }}">Фотографы</a>

            <a class="{{ request()->routeIs('booking*') ? 'text-accent' : 'hover:text-black' }}"
               href="{{ route('booking') }}">Бронирование</a>

            <a class="{{ request()->routeIs('rules') ? 'text-accent' : 'hover:text-black' }}"
               href="{{ route('rules') }}">Правила</a>
        </nav>

        <div class="mt-5 border-t border-gray-200 pt-5">
            @auth
                <a class="block rounded-xl bg-accent px-5 py-3 text-center text-sm font-semibold text-white"
                   href="{{ route('profile.home') }}">
                    {{ auth()->user()->name }}
                </a>
            @else
                <a class="block rounded-xl bg-accent px-5 py-3 text-center text-sm font-semibold text-white"
                   href="{{ route('auth.view') }}">
                    Авторизация
                </a>
            @endauth
        </div>
    </div>
</div>

