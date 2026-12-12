<x-layout>
    <x-container>
        <div class="grid grid-cols-6 mt-10 w-full gap-10 py-10">
            <x-profile-navigation/>

            <div class="col-span-4 flex flex-col gap-5 ">
                <a href="{{ route('profile.bookings') }}"
                   class="w-fit text-lg font-semibold hover:text-accent hover:underline">
                    ← К списку бронирований
                </a>

                <div class="rounded-2xl bg-white p-6 md:p-8">
                    <h1 class="text-3xl font-semibold text-[#121212] md:text-4xl">
                        Бронирование #{{ $booking->id }}
                    </h1>

                    <div class="mt-8 grid grid-cols-2 gap-y-6 gap-x-4 sm:grid-cols-3 lg:grid-cols-7">
                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Id</span>
                            <span class="text-sm font-semibold text-[#121212]">#{{ $booking->id }}</span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Клиент</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                {{ $booking->contact_name ?: ($booking->user?->name ?? '—') }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Фотограф</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                {{ $booking->photographer?->user?->name ?? 'Не назначен' }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Дата</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                {{ $booking->date?->format('d.m.Y') ?? '—' }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Время</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                {{ \Illuminate\Support\Str::substr($booking->start_time, 0, 5) }}–{{ \Illuminate\Support\Str::substr($booking->end_time, 0, 5) }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Зал</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                {{ $booking->hall?->name ?? '—' }}
                            </span>
                        </div>

                        <div class="flex flex-col gap-1">
                            <span class="text-sm text-[#8A8A8A]">Статус</span>
                            <span class="text-sm font-semibold text-[#121212]">
                                @php
                                    $statusLabels = [
                                        'New' => 'Новый',
                                        'pending' => 'Ожидает',
                                        'confirmed' => 'Подтверждён',
                                        'in-progress' => 'В работе',
                                        'Complete' => 'Завершён',
                                    ];
                                @endphp
                                {{ $statusLabels[$booking->status] ?? $booking->status }}
                            </span>
                        </div>
                    </div>

                    @if($booking->total_price)
                        <div class="mt-6 border-t border-[#F0F0F0] pt-4 text-sm text-[#666]">
                            Стоимость:
                            <span class="font-semibold text-[#121212]">
                                {{ number_format($booking->total_price, 0, ',', ' ') }} ₽
                            </span>
                        </div>
                    @endif
                </div>

                <div class="rounded-2xl bg-white p-6 md:p-8">
                    <div class="mb-5 flex items-center justify-between gap-3">
                        <h2 class="text-xl font-semibold text-[#121212]">Фотографии</h2>
                        @php
                            $photosCount = count($booking->photos ?? []);
                            $photosWord = match (true) {
                                $photosCount % 100 >= 11 && $photosCount % 100 <= 14 => 'фотографий',
                                $photosCount % 10 === 1 => 'фотография',
                                $photosCount % 10 >= 2 && $photosCount % 10 <= 4 => 'фотографии',
                                default => 'фотографий',
                            };
                        @endphp
                        <span class="rounded-full bg-[#F5F5F5] px-3 py-1 text-sm text-[#666]">
                            {{ $photosCount }} {{ $photosWord }}
                        </span>
                    </div>

                    <livewire:booking.photos
                        :booking="$booking"
                        :can-upload="$isPhotographer"
                        :key="'booking-photos-'.$booking->id"
                    />
                </div>
            </div>
        </div>
    </x-container>
</x-layout>
