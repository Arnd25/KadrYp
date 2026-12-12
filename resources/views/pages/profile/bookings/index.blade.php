<x-layout>
    <x-container>
        <div class="grid grid-cols-6 mt-10 w-full gap-10">
            <x-profile-navigation/>

            <div class="bg-white rounded-lg p-5 flex flex-col gap-8 col-span-4">
                <div class="flex flex-col">
                    <h1 class="font-semibold text-4xl">Бронирования</h1>
                    <p class="text-sm text-[#808080]">История ваших заявок и съёмок</p>
                </div>

                {{-- Как клиент --}}
                <section class="flex flex-col gap-4">
                    <h2 class="text-2xl font-semibold">Мои заявки</h2>

                    @forelse($asClient as $booking)
                        <a href="{{ route('profile.bookings.show', $booking) }}"
                           class="block rounded-xl border border-[#E6E6E6] p-4 transition hover:border-accent hover:shadow-sm">
                            <div class="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <p class="text-lg font-semibold text-[#121212]">
                                        {{ $booking->hall?->name ?? 'Зал' }}
                                    </p>
                                    <p class="mt-1 text-sm text-[#666]">
                                        {{ $booking->date?->translatedFormat('j F Y') }}
                                        · {{ \Illuminate\Support\Str::substr($booking->start_time, 0, 5) }}–{{ \Illuminate\Support\Str::substr($booking->end_time, 0, 5) }}
                                    </p>
                                    @if($booking->photographer?->user)
                                        <p class="mt-1 text-sm text-[#666]">
                                            Фотограф: {{ $booking->photographer->user->name }}
                                        </p>
                                    @endif
                                </div>
                                <div class="flex flex-col items-end gap-1">
                                    <span class="rounded-full bg-[#F5F5F5] px-3 py-1 text-xs font-medium text-[#333]">
                                        {{ $booking->status }}
                                    </span>
                                    <span class="text-sm font-semibold text-accent">
                                        {{ number_format($booking->total_price, 0, ',', ' ') }} ₽
                                    </span>
                                </div>
                            </div>
                        </a>
                    @empty
                        <p class="text-[#878787]">У вас пока нет бронирований.</p>
                    @endforelse
                </section>

                {{-- Как фотограф --}}
                @if(auth()->user()->role === \App\UserRoles::Photographer)
                    <section class="flex flex-col gap-4 border-t border-[#E6E6E6] pt-8">
                        <h2 class="text-2xl font-semibold">Съёмки как фотограф</h2>

                        @forelse($asPhotographer as $booking)
                            <a href="{{ route('profile.bookings.show', $booking) }}"
                               class="block rounded-xl border border-[#E6E6E6] p-4 transition hover:border-accent hover:shadow-sm">
                                <div class="flex flex-wrap items-start justify-between gap-3">
                                    <div>
                                        <p class="text-lg font-semibold text-[#121212]">
                                            {{ $booking->hall?->name ?? 'Зал' }}
                                        </p>
                                        <p class="mt-1 text-sm text-[#666]">
                                            {{ $booking->date?->translatedFormat('j F Y') }}
                                            · {{ \Illuminate\Support\Str::substr($booking->start_time, 0, 5) }}–{{ \Illuminate\Support\Str::substr($booking->end_time, 0, 5) }}
                                        </p>
                                        <p class="mt-1 text-sm text-[#666]">
                                            Клиент: {{ $booking->contact_name ?: ($booking->user?->name ?? '—') }}
                                        </p>
                                    </div>
                                    <div class="flex flex-col items-end gap-1">
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-800">
                                            {{ $booking->status }}
                                        </span>
                                        <span class="text-sm text-[#666]">
                                            {{ count($booking->photos ?? []) }} фото
                                        </span>
                                    </div>
                                </div>
                            </a>
                        @empty
                            <p class="text-[#878787]">Вас ещё не назначали на съёмки.</p>
                        @endforelse
                    </section>
                @endif
            </div>
        </div>
    </x-container>
</x-layout>
