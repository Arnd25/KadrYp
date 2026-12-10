<div class="flex justify-between items-center bg-white p-3 rounded-2xl">
    <a class="font-bold text-2xl text-accent" href="{{ route('home') }}">КАДР</a>
    <nav class="flex items-center font-semibold gap-6 text-[#878787] text-lg">
        <a class="{{ request()->routeIs('home') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200' }}" href="{{ route('home') }}">Главная</a>
        <a class="{{ request()->routeIs('halls*') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200' }}" href="{{ route('halls.index') }}">Залы</a>
        <a class="{{ request()->routeIs('photographer*') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200' }}" href="{{ route('photographers') }}">Фотографы</a>
        <a class="{{ request()->routeIs('booking*') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200' }}" href="{{ route('booking') }}">Бронирование</a>
        <a class="{{ request()->routeIs('rules') ? 'text-accent font-semibold' : 'hover:text-black transition-colors duration-200' }}" href="{{ route('rules') }}">Правила</a>
    </nav>
    @if(auth()->user())
        <div class="flex gap-4">
            <a class="px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-xl" href="{{ route('profile.home') }}">{{auth()->user()->name}}</a>

        </div>
    @else
        <a class="px-7.5 py-3 bg-accent text-white font-semibold text-sm rounded-xl" href="{{ route('auth.view') }}">Авторизация</a>
    @endif
</div>
