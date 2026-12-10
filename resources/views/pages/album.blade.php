@section('title', $album->title.' — КАДР')

<x-layout>
    <section class="bg-[#FAFAF7] py-12 md:py-16">
        <x-container>
            <div class="rounded-[10px] border border-[#D7D7D7] bg-white p-5 flex flex-col gap-2 shadow-sm md:p-8">
                <div class="flex flex-col">
                    <h1 class=" text-3xl font-bold text-[#1A1A1A] md:text-4xl">
                        Альбом «{{ $album->title }}»
                    </h1>
                    @if($album->user)
                        <p class=" text-lg text-[#666]">Фотограф: {{ $album->user->name }}</p>
                    @endif
                </div>

                <div class="columns-4 gap-2">
                    @forelse($album->images ?? [] as $image)
                        <img src="{{ Storage::url($image) }}" alt="Фото из альбома {{ $album->title }}" class="h-full mb-3 rounded-lg w-full object-cover">
                    @empty
                        <p class="text-[#878787]">Фотографии альбома ещё не загружены.</p>
                    @endforelse
                </div>
            </div>
        </x-container>
    </section>
</x-layout>
