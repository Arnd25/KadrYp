
<x-layout>
    <section class="py-10">
        <x-container>
           <div class="w-full p-3 rounded-xl bg-white border-[#E6E6E6] px-5 py-4 flex flex-col gap-4">
               <h1 class="font-bold text-5xl">{{$photographer->name}}</h1>
               <div class="flex justify-between gap-25">
                   <div class="flex flex-col gap-1">
                       <h2 class="font-bold text-3xl">Обо мне</h2>
                       <p class="text-lg font-[#2B2B2B]">{{$photographer->about}}</p>
                       <div class="flex gap-3">
                           <div class="border-[#EEEEEE] border px-10 py-4 items-center rounded-lg flex flex-col text-lg">
                               <span class="text-xl font-semibold">
                                    {{count($photographer->albums)}}
                               </span>
                               Альбомов
                           </div>
                           <div class="border-[#EEEEEE] border px-10 py-4 items-center rounded-lg flex flex-col text-lg">
                               <span class="text-xl font-semibold">
                                    {{count($photographer->bookings)}}
                               </span>
                               Сессий
                           </div>
                           <div class="border-[#EEEEEE] border px-10 py-4 items-center rounded-lg flex flex-col text-lg">
                               <span class="text-xl font-semibold">
                                    {{$photographer->experience}} лет
                               </span>
                               Опыта
                           </div>
                       </div>
                   </div>
                   <div class="">
                       <img src="{{ Storage::url($photographer->avatar) }}" alt="" class="rounded-full aspect-square object-cover max-w-[300px]">
                   </div>
               </div>
           </div>
            <div class="flex flex-col gap-4 mt-5">
                <h2 class="font-bold text-4xl">Мои Альбомы</h2>
                <div class="grid grid-cols-4 gap-6">
                    @foreach($photographer->albums as $album)
                        <a href="{{ route('albums.show', $album) }}" class="rounded-lg overflow-hidden relative">
                            <img src="{{Storage::url($album->images[0])}}" alt="">
                            <div class="absolute h-full left-0 top-0 w-full bg-linear-to-b from-black/0 to-black/50 z-2"></div>
                            <div class="flex w-full absolute bottom-0 p-3 text-white z-3 font-semibold items-center justify-between">
                                <h3 class="text-xl">
                                    {{$album->title}}
                                </h3>
                                <p class="text-sm">{{count($album->images)}} фотографий</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        </x-container>
    </section>
</x-layout>
