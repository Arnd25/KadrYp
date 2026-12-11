<x-layout>
    <x-container>
        <div class="grid grid-cols-6 mt-10 w-full gap-10">
            <x-profile-navigation/>
            <div class="bg-white rounded-lg p-5 flex flex-col gap-4 col-span-4">
                <div class="flex items-center justify-between">
                    <div class="flex flex-col">
                        <h1 class="font-semibold text-4xl">Мои альбомы</h1>
                        <p class="text-sm text-[#808080]">Вы видите и редактируете только свои альбомы</p>
                    </div>
                    <x-button text="Новый альбом" href="{{route('album.create')}}" type="link"/>
                </div>
                    {{-- альбом--}}
                <div class="grid grid-cols-3">
                    @foreach($albums as $album)
                        <div class="relative rounded-lg overflow-hidden">
                            <img src="{{Storage::url($album->images[0])}}" alt="">
                            <div class="w-full absolute h-full bg-linear-to-b from-black/0 to-black/85 top-0 items-end text-white flex p-2">
                                <div class="flex w-full  justify-between">
                                    <div class=" flex flex-col">
                                        <h3 class="font-semibold text-xl">{{$album->title}}</h3>
                                        <p class="text-sm text-[#B5B5B5]">{{count($album->images)}} фотографий</p>
                                    </div>
                                    <p class="text-sm text-[#B5B5B5] mt-auto">{{ $album->created_at->translatedFormat('j F Y') }} </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </x-container>
</x-layout>
