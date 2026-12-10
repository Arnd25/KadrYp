@section('title', $album->title.' — КАДР')

<x-layout>
    <section class="bg-[#FAFAF7] py-12 md:py-16">
        <x-container>
            <div class="rounded-[10px] border border-[#D7D7D7] bg-white p-5 shadow-sm md:p-8">
                <div class="mb-8">
                    <p class="text-xs font-semibold tracking-[0.18em] text-accent">ПОРТФОЛИО · {{ $album->photographer?->name }}</p>
                    <h1 class="mt-2 text-3xl font-bold text-[#1A1A1A] md:text-4xl">
                        Альбом «{{ $album->title }}»
                    </h1>
                    @if($album->description)
                        <p class="mt-2 text-base text-[#666]">{{ $album->description }}</p>
                    @endif
                    @if($album->photographer)
                        <p class="mt-2 text-sm text-[#666]">Фотограф: {{ $album->photographer->name }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4 lg:gap-6" data-lightbox-gallery>
                    @forelse($album->photos ?? [] as $photo)
                        <button type="button"
                                data-lightbox="{{ Storage::url($photo) }}"
                                class="aspect-square overflow-hidden rounded-md bg-[#E5E5EB]">
                            <img src="{{ Storage::url($photo) }}" alt="Фото из альбома {{ $album->title }}" class="h-full w-full object-cover transition duration-300 hover:scale-105">
                        </button>
                    @empty
                        <p class="text-[#878787]">Фотографии альбома ещё не загружены.</p>
                    @endforelse
                </div>
            </div>
        </x-container>
    </section>

    <div class="fixed inset-0 z-50 hidden items-center justify-center bg-black/90 p-5 [&.is-open]:flex"
         data-lightbox aria-hidden="true">
        <button type="button" aria-label="Закрыть" data-lightbox-close class="absolute right-6 top-4 text-5xl text-white">×</button>
        <img src="" alt="Просмотр фотографии" data-lightbox-image class="max-h-[88vh] max-w-[90vw] object-contain">
    </div>
</x-layout>
