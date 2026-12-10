<div class="bg-white border-[#CECECE] rounded-xl p-5 flex flex-col gap-2.5 col-span-2 h-fit">
    <a href="{{route('profile.home')}}"  class="w-full text-lg {{ request()->routeIs('profile.home') ? 'text-accent font-semibold bg-indigo-200 rounded-md p-2' : 'text-gray-500 hover:text-accent' }}">Профиль</a>
    <a href="{{route('profile.albums')}}" class="w-full text-lg px-2 {{ request()->routeIs('profile.albums') ? 'text-accent font-semibold bg-indigo-200 rounded-md p-2' : 'text-gray-500 hover:text-accent' }}">Альбомы</a>
    <form action="{{route('logout')}}" class=" border-t-gray-400 border-t-2 pt-3" method="POST">
        @csrf
        <button type="submit" class="px-4 py-3 bg-red-200 text-red-900 cursor-pointer w-full font-semibold text-sm rounded-sm flex" >Выйти</button>
    </form>
</div>
