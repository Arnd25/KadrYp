
<?php

use App\BookingStatus;
use App\Models\Booking;
use App\Models\Hall;
use App\Models\Photographer;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Livewire\Component;

new class extends Component
{
    public $hall_id = '';
    public $photographer_id = '';
    public $date = '';

    public array $selectedSlots = [];

    public string $contact_name = '';
    public string $contact_phone = '';
    public string $contact_email = '';
    public bool $isForOther = false;

    public function mount(): void
    {
        $this->date = now()->toDateString();
        $this->fillContacts();
    }

    private function fillContacts(): void
    {
        $user = auth()->user();

        if (!$user) {
            $this->contact_name = '';
            $this->contact_phone = '';
            $this->contact_email = '';

            return;
        }

        $this->contact_name = $user->name;
        $this->contact_phone = $user->phone ?? '';
        $this->contact_email = $user->email;
    }

    public function updated($property): void
    {
        if (in_array($property, ['date', 'hall_id', 'photographer_id'], true)) {
            $this->selectedSlots = [];
        }
    }

    public function updatedIsForOther(): void
    {
        if ($this->isForOther) {
            $this->reset(['contact_name', 'contact_phone', 'contact_email']);
        } else {
            $this->fillContacts();
        }

        $this->resetValidation();
    }

    public function getHallsProperty()
    {
        return Hall::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();
    }

    public function getPhotographersProperty()
    {
        return Photographer::with('user')
            ->orderBy('id')
            ->get();
    }

    public function getSelectedHallProperty(): ?Hall
    {
        if (!$this->hall_id) {
            return null;
        }

        return $this->halls->firstWhere('id', (int) $this->hall_id);
    }

    public function getSelectedPhotographerProperty(): ?Photographer
    {
        if (!$this->photographer_id) {
            return null;
        }

        return $this->photographers->firstWhere('id', (int) $this->photographer_id);
    }

    private function blockingStatuses(): array
    {
        return [
            BookingStatus::New->value,
            BookingStatus::inProgress->value,
            'pending',
            'confirmed',
            'New',
            'in-progress',
        ];
    }

    public function getAvailableSlotsProperty(): array
    {
        if (!$this->hall_id || !$this->date) {
            return [];
        }

        $hallBookings = Booking::query()
            ->where('hall_id', $this->hall_id)
            ->whereDate('date', $this->date)
            ->whereIn('status', $this->blockingStatuses())
            ->get(['start_time', 'end_time']);

        $photographerBookings = collect();

        if ($this->photographer_id) {
            $photographerBookings = Booking::query()
                ->where('photographer_id', $this->photographer_id)
                ->whereDate('date', $this->date)
                ->whereIn('status', $this->blockingStatuses())
                ->get(['start_time', 'end_time', 'hall_id']);
        }

        $slots = [];

        for ($time = 10; $time < 22; $time++) {
            $start = sprintf('%02d:00', $time);
            $end = sprintf('%02d:00', $time + 1);

            $startFull = $start . ':00';
            $endFull = $end . ':00';

            $hallBusy = $hallBookings->contains(
                fn ($booking) => (string) $booking->start_time < $endFull
                    && (string) $booking->end_time > $startFull
            );

            $photographerBusy = $photographerBookings->contains(
                fn ($booking) => (string) $booking->start_time < $endFull
                    && (string) $booking->end_time > $startFull
            );

            $isPast = Carbon::parse($this->date . ' ' . $start)->isPast();

            $slots[] = [
                'time' => $start,
                'available' => !$hallBusy && !$photographerBusy && !$isPast,
                'photographer_busy' => $photographerBusy && !$hallBusy && !$isPast,
            ];
        }

        return $slots;
    }

    public function selectSlot(string $time): void
    {
        $slot = collect($this->availableSlots)->firstWhere('time', $time);

        if (!$slot || !$slot['available']) {
            return;
        }

        $selected = $this->selectedSlots;
        sort($selected);

        if (in_array($time, $selected, true)) {
            if ($time === $selected[0]) {
                array_shift($selected);
            } elseif ($time === end($selected)) {
                array_pop($selected);
            } else {
                return;
            }
        } elseif (empty($selected)) {
            $selected[] = $time;
        } else {
            $first = Carbon::parse($this->date . ' ' . $selected[0]);
            $last = Carbon::parse($this->date . ' ' . end($selected));
            $clicked = Carbon::parse($this->date . ' ' . $time);

            if (
                $clicked->equalTo($first->copy()->subHour()) ||
                $clicked->equalTo($last->copy()->addHour())
            ) {
                $selected[] = $time;
            }
        }

        sort($selected);

        $this->selectedSlots = array_values($selected);
    }

    public function getStartTimeProperty(): string
    {
        return empty($this->selectedSlots) ? '' : min($this->selectedSlots);
    }

    public function getEndTimeProperty(): string
    {
        if (empty($this->selectedSlots)) {
            return '';
        }

        return Carbon::parse($this->date . ' ' . max($this->selectedSlots))
            ->addHour()
            ->format('H:i');
    }

    public function getTotalPriceProperty(): float
    {
        $hours = count($this->selectedSlots);

        if ($hours === 0) {
            return 0;
        }

        $hallPrice = (float) ($this->selectedHall?->price ?? 0);
        $photographerPrice = (float) ($this->selectedPhotographer?->price ?? 0);

        return ($hallPrice + $photographerPrice) * $hours;
    }

    protected function rules(): array
    {
        return [
            'hall_id' => ['required', Rule::exists('halls', 'id')->where('is_active', true)],
            'photographer_id' => [
                'nullable',
                Rule::exists('photographers', 'id'),
            ],
            'date' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'selectedSlots' => ['required', 'array', 'min:1'],
            'selectedSlots.*' => ['required', 'date_format:H:i'],
            'contact_name' => ['required', 'string', 'min:2', 'max:255'],
            'contact_phone' => ['nullable', 'string', 'max:30', 'required_without:contact_email'],
            'contact_email' => ['nullable', 'email', 'max:255', 'required_without:contact_phone'],
        ];
    }

    protected function messages(): array
    {
        return [
            'hall_id.required' => 'Выберите зал.',
            'date.after_or_equal' => 'Нельзя выбрать прошедшую дату.',
            'selectedSlots.required' => 'Выберите время бронирования.',
            'selectedSlots.min' => 'Выберите хотя бы один час.',
            'contact_name.required' => 'Введите ФИО.',
            'contact_phone.required_without' => 'Укажите телефон или почту.',
            'contact_email.required_without' => 'Укажите телефон или почту.',
            'contact_email.email' => 'Введите корректную почту.',
        ];
    }

    public function save()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $this->validate();

        $slots = array_values(array_unique($this->selectedSlots));
        sort($slots);

        if (count($slots) !== count($this->selectedSlots)) {
            $this->addError('selectedSlots', 'Некорректный выбор времени.');

            return;
        }

        for ($i = 1; $i < count($slots); $i++) {
            $previous = Carbon::parse($this->date . ' ' . $slots[$i - 1]);

            if (
                !Carbon::parse($this->date . ' ' . $slots[$i])
                    ->equalTo($previous->copy()->addHour())
            ) {
                $this->addError('selectedSlots', 'Выберите последовательные часы.');

                return;
            }
        }

        $available = collect($this->availableSlots)->keyBy('time');

        foreach ($slots as $slot) {
            if (!($available->get($slot)['available'] ?? false)) {
                $this->addError('selectedSlots', 'Выбранное время уже занято.');

                return;
            }
        }

        $start = Carbon::parse($this->date . ' ' . $slots[0]);
        $end = Carbon::parse($this->date . ' ' . end($slots))->addHour();

        if ($start->isPast()) {
            $this->addError('selectedSlots', 'Выберите будущее время.');

            return;
        }

        $user = auth()->user();
        $hall = $this->selectedHall;

        if (!$hall) {
            $this->addError('hall_id', 'Выберите зал.');

            return;
        }

        $totalPrice = $this->totalPrice;

        $created = DB::transaction(function () use ($start, $end, $user, $hall, $totalPrice) {
            $hallOverlap = Booking::query()
                ->where('hall_id', $hall->id)
                ->whereDate('date', $this->date)
                ->whereIn('status', $this->blockingStatuses())
                ->where('start_time', '<', $end->format('H:i:s'))
                ->where('end_time', '>', $start->format('H:i:s'))
                ->lockForUpdate()
                ->exists();

            if ($hallOverlap) {
                return 'hall';
            }

            if ($this->photographer_id) {
                $photographerOverlap = Booking::query()
                    ->where('photographer_id', $this->photographer_id)
                    ->whereDate('date', $this->date)
                    ->whereIn('status', $this->blockingStatuses())
                    ->where('start_time', '<', $end->format('H:i:s'))
                    ->where('end_time', '>', $start->format('H:i:s'))
                    ->lockForUpdate()
                    ->exists();

                if ($photographerOverlap) {
                    return 'photographer';
                }
            }

            Booking::create([
                'user_id' => $user->id,
                'hall_id' => $hall->id,
                'photographer_id' => $this->photographer_id ?: null,
                'date' => $this->date,
                'start_time' => $start->format('H:i:s'),
                'end_time' => $end->format('H:i:s'),
                'status' => BookingStatus::New->value,
                'total_price' => $totalPrice,
                'contact_name' => $this->contact_name,
                'contact_phone' => $this->contact_phone ?: null,
                'contact_email' => $this->contact_email ?: null,
            ]);

            return true;
        });

        if ($created === 'hall') {
            $this->addError('selectedSlots', 'Это время в зале уже занято. Выберите другие часы.');

            return;
        }

        if ($created === 'photographer') {
            $this->addError('photographer_id', 'Фотограф уже занят в другом зале в это время.');
            $this->addError('selectedSlots', 'Фотограф недоступен в выбранные часы.');

            return;
        }

        session()->flash('success', 'Бронирование успешно отправлено!');

        return redirect()->route('profile.bookings');
    }
};
?>

<div class="w-full">
    <form wire:submit="save" class="grid grid-cols-1 items-start gap-4 sm:gap-6 lg:grid-cols-3">

        <div class="flex min-w-0 flex-col gap-4 sm:gap-6 lg:col-span-2">

            {{-- 1. Залы --}}
            <section class="rounded-2xl bg-white p-4 sm:p-5 md:p-6">
                <h2 class="mb-4 text-lg font-semibold text-[#121212] sm:text-xl">
                    1. Выбор зала
                </h2>

                <div class="grid grid-cols-2 gap-2.5 sm:grid-cols-3 sm:gap-3">
                    @foreach ($this->halls as $hall)
                        @php
                            $isSelected = (string) $hall_id === (string) $hall->id;
                            $cover = $hall->cover_image
                                ? \Illuminate\Support\Facades\Storage::url($hall->cover_image)
                                : null;
                        @endphp

                        <label
                            wire:key="hall-{{ $hall->id }}"
                            class="group relative block min-w-0 cursor-pointer overflow-hidden rounded-xl"
                        >
                            <input
                                type="radio"
                                wire:model.live="hall_id"
                                value="{{ $hall->id }}"
                                class="sr-only"
                            >

                            <div class="aspect-[4/3] w-full overflow-hidden rounded-xl bg-[#D9D9D9]">
                                @if($cover)
                                    <img
                                        src="{{ $cover }}"
                                        alt="{{ $hall->name }}"
                                        loading="lazy"
                                        class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                                    >
                                @else
                                    <div class="h-full w-full bg-gradient-to-br from-[#cfcfcf] to-[#9a9a9a]"></div>
                                @endif
                            </div>

                            <div @class([
                                'absolute inset-x-0 bottom-0 flex items-end rounded-b-xl px-2 py-2 sm:px-3 sm:py-2.5 transition',
                                'bg-[#32287E] text-white' => $isSelected,
                                'bg-gradient-to-t from-black/70 to-transparent text-white' => !$isSelected,
                            ])>
                                <span class="text-xs font-semibold sm:text-sm md:text-base">
                                    {{ $hall->name }}
                                </span>
                            </div>

                            @if($isSelected)
                                <div class="pointer-events-none absolute inset-0 rounded-xl ring-2 ring-[#32287E]"></div>
                            @endif
                        </label>
                    @endforeach
                </div>

                @error('hall_id')
                <p class="mt-3 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </section>

            {{-- 2. Дата и время --}}
            <section class="rounded-2xl bg-white p-4 sm:p-5 md:p-6">
                <h2 class="mb-4 text-lg font-semibold text-[#121212] sm:text-xl">
                    2. Выбор даты и времени
                </h2>

                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 md:grid-cols-3 sm:gap-4">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#333]">
                            Дата
                        </label>

                        <input
                            type="date"
                            wire:model.live="date"
                            min="{{ now()->toDateString() }}"
                            class="w-full min-w-0 rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-[#32287E]"
                        >

                        @error('date')
                        <p class="mt-1.5 text-sm text-red-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#333]">
                            Начало бронирования
                        </label>

                        <input
                            readonly
                            value="{{ $this->startTime ?: '—' }}"
                            class="w-full min-w-0 rounded-lg border border-gray-200 bg-[#F5F5F5] px-3 py-2.5 text-sm text-[#666]"
                        >
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-[#333]">
                            Конец бронирования
                        </label>

                        <input
                            readonly
                            value="{{ $this->endTime ?: '—' }}"
                            class="w-full min-w-0 rounded-lg border border-gray-200 bg-[#F5F5F5] px-3 py-2.5 text-sm text-[#666]"
                        >
                    </div>
                </div>

                <div class="mt-5">
                    <p class="mb-3 text-sm font-medium text-[#333]">
                        Доступные слоты
                    </p>

                    @if (!$hall_id)
                        <p class="text-sm text-gray-500">
                            Сначала выберите зал.
                        </p>
                    @else
                        <div class="grid grid-cols-3 gap-2 min-[400px]:grid-cols-4 sm:grid-cols-6 md:grid-cols-8 lg:grid-cols-10">
                            @foreach ($this->availableSlots as $slot)
                                <button
                                    type="button"
                                    wire:key="slot-{{ $slot['time'] }}"
                                    wire:click="selectSlot('{{ $slot['time'] }}')"
                                    @disabled(!$slot['available'])
                                    title="{{ ($slot['photographer_busy'] ?? false) ? 'Фотограф занят в это время' : '' }}"
                                    @class([
                                        'rounded-lg border px-1.5 py-2.5 text-xs transition sm:rounded-xl sm:px-2 sm:text-sm',
                                        'cursor-not-allowed border-gray-200 bg-gray-100 text-gray-400' => !$slot['available'],
                                        'border-[#32287E] bg-[#32287E] text-white' => $slot['available'] && in_array($slot['time'], $selectedSlots, true),
                                        'border-gray-200 bg-white text-gray-700 hover:border-[#32287E]' => $slot['available'] && !in_array($slot['time'], $selectedSlots, true),
                                    ])
                                >
                                    {{ $slot['time'] }}
                                </button>
                            @endforeach
                        </div>

                        @if($photographer_id)
                            <p class="mt-3 text-xs leading-relaxed text-[#666]">
                                Слоты, где фотограф уже занят в другом зале, недоступны.
                            </p>
                        @endif
                    @endif

                    @error('selectedSlots')
                    <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                    @enderror
                </div>
            </section>

            {{-- 3. Фотограф --}}
            <section class="rounded-2xl bg-white p-4 sm:p-5 md:p-6">
                <h2 class="mb-4 text-lg font-semibold text-[#121212] sm:text-xl">
                    3. Выбор фотографа
                </h2>

                <label class="mb-2 block text-sm font-medium text-[#333]">
                    Фотограф
                </label>

                <select
                    wire:model.live="photographer_id"
                    class="w-full max-w-md rounded-lg border border-gray-300 px-3 py-2.5 text-sm outline-none focus:border-[#32287E]"
                >
                    <option value="">Без фотографа</option>

                    @foreach ($this->photographers as $photographer)
                        <option value="{{ $photographer->id }}">
                            {{ $photographer->user?->name ?? ('Фотограф #'.$photographer->id) }}

                            @if($photographer->price > 0)
                                — {{ number_format((float) $photographer->price, 0, ',', ' ') }} ₽/ч
                            @endif
                        </option>
                    @endforeach
                </select>

                @error('photographer_id')
                <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                @enderror
            </section>
        </div>

        {{-- Итог бронирования --}}
        <aside class="h-fit rounded-2xl bg-white p-4 shadow-sm sm:p-5 lg:sticky lg:top-4 lg:self-start lg:p-6">
            <h2 class="mb-5 text-lg font-semibold text-[#121212] sm:text-xl">
                Ваша бронь
            </h2>

            @php
                $hours = count($selectedSlots);
                $hall = $this->selectedHall;
                $hallPrice = (float) ($hall?->price ?? 0);
                $photographer = $this->selectedPhotographer;
                $photographerPrice = (float) ($photographer?->price ?? 0);
            @endphp

            <div class="space-y-3 text-sm text-[#555]">
                @if($hall)
                    <div class="flex justify-between gap-3">
                        <span class="min-w-0">
                            Зал «{{ $hall->name }}»
                        </span>

                        <span class="shrink-0 text-right">
                            @if($hours > 0)
                                {{ $hours }} ч × {{ number_format($hallPrice, 0, ',', ' ') }} ₽
                            @else
                                {{ number_format($hallPrice, 0, ',', ' ') }} ₽/ч
                            @endif
                        </span>
                    </div>
                @else
                    <p>Зал не выбран</p>
                @endif

                @if($photographer)
                    <div class="flex justify-between gap-3">
                        <span class="min-w-0">
                            Фотограф {{ $photographer->user?->name }}
                        </span>

                        <span class="shrink-0 text-right">
                            @if($hours > 0)
                                {{ $hours }} ч × {{ number_format($photographerPrice, 0, ',', ' ') }} ₽
                            @else
                                {{ number_format($photographerPrice, 0, ',', ' ') }} ₽/ч
                            @endif
                        </span>
                    </div>
                @endif
            </div>

            <div class="my-5 border-t border-gray-100"></div>

            <div class="flex items-center justify-between gap-3">
                <span class="text-base font-semibold">
                    Итого
                </span>

                <span class="text-xl font-bold text-[#121212] sm:text-2xl">
                    {{ number_format($this->totalPrice, 0, ',', ' ') }} ₽
                </span>
            </div>

            <button
                type="submit"
                wire:loading.attr="disabled"
                class="mt-5 min-h-12 w-full rounded-xl bg-[#32287E] px-5 py-3.5 text-sm font-semibold text-white transition hover:bg-[#251d60] disabled:opacity-50 sm:mt-6"
            >
                <span wire:loading.remove wire:target="save">
                    Забронировать
                </span>

                <span wire:loading wire:target="save">
                    Отправка…
                </span>
            </button>

            <p class="mt-3 text-xs leading-5 text-gray-500">
                После отправки заявки администратор подтвердит бронирование.
            </p>
        </aside>

    </form>
</div>
