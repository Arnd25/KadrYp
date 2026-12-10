@section('title', 'Наши фотографы — КАДР')

<x-layout>
    <section class="bg-[#F1F2ED] py-16 md:py-20">
        <x-container>
            <div class="mb-8">
                <h1 class="text-4xl font-semibold text-[#121212] md:text-[40px]">Наши фотографы</h1>
                <p class="mt-1 text-base text-[#878787]">Профессионалы с опытом работы в разных жанрах</p>
            </div>

            <div class="grid grid-cols-2 gap-x-4 gap-y-8 sm:grid-cols-3 lg:grid-cols-5 lg:gap-5">
                @forelse($photographers as $photographer)
                    <a href="{{ route('photographer.show', $photographer) }}" class="group flex min-w-0 flex-col">
                        <div class=" overflow-hidden rounded-lg bg-[#D9D9D9]">
                            @if($photographer->avatar)
                                <img src="{{ Storage::url($photographer->avatar) }}"
                                     alt="{{ $photographer->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                            @else
                                <div class="h-full w-full bg-gradient-to-br from-[#d9d9d9] to-[#aaa]"></div>
                            @endif
                        </div>
                        <strong class="mt-3 text-lg font-semibold text-[#121212] transition group-hover:text-accent md:text-xl">
                            {{ $photographer->name }}
                        </strong>
                    </a>
                @empty
                    <p class="text-[#878787]">Фотографы пока не добавлены.</p>
                @endforelse
            </div>
        </x-container>
    </section>
</x-layout>
