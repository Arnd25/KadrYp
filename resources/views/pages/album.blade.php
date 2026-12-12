
@section('title', $album->title . ' — КАДР')

<x-layout>
    <section class="bg-[#FAFAF7] py-6 sm:py-10 md:py-12 lg:py-16">
        <x-container>
            <div class="flex flex-col gap-5 rounded-xl border border-[#D7D7D7] bg-white p-3 shadow-sm sm:gap-6 sm:p-5 md:gap-7 md:p-8">

                {{-- Заголовок альбома --}}
                <div class="flex flex-col gap-1">
                    <h1 class="text-2xl font-bold leading-tight text-[#1A1A1A] sm:text-3xl md:text-4xl">
                        Альбом «{{ $album->title }}»
                    </h1>

                    @if($album->photographer?->user)
                        <p class="text-sm text-[#666] sm:text-base md:text-lg">
                            Фотограф: {{ $album->photographer->user->name }}
                        </p>
                    @endif
                </div>

                {{-- Фотографии --}}
                <div class="columns-2 gap-2 sm:columns-3 sm:gap-3 lg:columns-4">
                    @forelse($album->images ?? [] as $image)
                        <div class="mb-2 overflow-hidden rounded-lg bg-[#EDEDED] sm:mb-3 sm:rounded-xl">
                            <img
                                src="{{ Storage::url($image) }}"
                                alt="Фото из альбома {{ $album->title }}"
                                loading="lazy"
                                class="h-auto w-full object-cover transition duration-300 hover:scale-[1.02] cursor-pointer"
                                onclick="window.dispatchEvent(new CustomEvent('open-image', { detail: this.src }))"
                            >
                        </div>
                    @empty
                        <p class="text-sm text-[#878787] sm:text-base">
                            Фотографии альбома ещё не загружены.
                        </p>
                    @endforelse
                </div>

            </div>
        </x-container>
    </section>
</x-layout>
