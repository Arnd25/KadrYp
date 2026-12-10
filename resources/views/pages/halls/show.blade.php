@section('title', $hall->name.' — КАДР')

<x-layout>
    @php
        $gallery = collect(array_merge(
            $hall->cover_image ? [$hall->cover_image] : [],
            is_array($hall->gallery) ? $hall->gallery : []
        ))->filter()->unique()->values();

        $equipment = is_array($hall->equipment) ? $hall->equipment : [];
        $mainImage = $gallery->first();
    @endphp

    <section class=" pt-10">
        <x-container>
            <div class="rounded-[10px] bg-[#F0F0F0] p-3 md:p-5">
                <div class="flex gap-6 justify-between xl:gap-5">


                    <div class="flex flex-col gap-5 p-1 md:p-2">
                        <div class="max-w-[500px]">
                            <h1 class="text-3xl font-semibold leading-tight text-black md:text-[40px]">
                                Зал {{ $hall->name }}
                            </h1>

                            <p class="text-[#878787] text-lg">{{$hall->description}}</p>

                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                <a href="{{ route('booking', ['hall' => $hall->id]) }}"
                                   class="inline-flex items-center justify-center rounded-[10px] bg-accent px-4 py-2.5 text-base font-medium text-white transition hover:opacity-80">
                                    Забронировать
                                </a>

                                <strong class="text-lg font-semibold text-accent text-3xl">
                                    <span class="text-4xl font-semibold"> {{ number_format($hall->price, 0, ',', ' ') }}</span>
                                     ₽/час
                                </strong>
                            </div>
                        </div>

                        @if(count($equipment))
                            <div>
                                <h2 class="mb-2 text-xl font-semibold text-[#121212] md:text-2xl">
                                    Оборудование
                                </h2>
                                <ul class="list-inside list-decimal space-y-1 text-base leading-relaxed text-[#333]">
                                    @foreach($equipment as $item)
                                        <li>{{ is_array($item) ? ($item['name'] ?? $item['label'] ?? json_encode($item, JSON_UNESCAPED_UNICODE)) : $item }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    {{-- Галерея --}}
                    <div class="flex min-w-0 max-w-[960px] flex-col gap-2 rounded-[10px] p-[5px]">
                        <div class="h-[300px] overflow-hidden rounded-md bg-[#D9D9D9] sm:h-[420px] xl:h-[418px]">
                            @if($mainImage)
                                <img src="{{ Storage::url($mainImage) }}"
                                     alt="{{ $hall->name }}"
                                     data-hall-main-image
                                     class="h-full w-full object-cover">
                            @else
                                <div class="h-full w-full bg-gradient-to-br from-[#d9d9d9] to-[#aaa]"></div>
                            @endif
                        </div>

                        <div class="grid grid-cols-5 gap-2">
                            @forelse($gallery->take(5) as $image)
                                <button type="button"
                                        data-hall-thumbnail="{{ Storage::url($image) }}"
                                        class="h-[72px] overflow-hidden rounded-sm bg-[#D9D9D9] ring-2 ring-transparent transition hover:ring-accent focus:ring-accent sm:h-[100px]">
                                    <img src="{{ Storage::url($image) }}"
                                         alt="Фотография зала {{ $hall->name }}"
                                         class="h-full w-full object-cover">
                                </button>
                            @empty
                                @foreach(range(1, 5) as $placeholder)
                                    <div class="h-[72px] bg-[#D9D9D9] sm:h-[100px]"></div>
                                @endforeach
                            @endforelse
                        </div>
                    </div>

                </div>


            </div>
        </x-container>
        <div class="w-full bg-white flex flex-col py-10">
            <x-container>
                <div class="flex flex-col gap-2">
                    <h2 class=" font-semibold text-black-background text-4xl">
                        О зале
                    </h2>
                    <div class="text-lg px-10">
                        {{ $hall->description }}
                    </div>
                </div>
                <div class=""></div>
            </x-container>
        </div>
    </section>
</x-layout>
