@section('title', 'Бронирование зала — КАДР')

<x-layout>
    <section class="bg-[#F1F2ED] py-12 md:py-16">
        <x-container>
            <div class="mb-8">
                <p class="text-sm text-[#878787]">Выберите зал, дату и время. Стоимость рассчитывается автоматически.</p>
                <h1 class="mt-1 text-4xl font-semibold text-[#121212] md:text-[40px]">Бронирование зала</h1>
            </div>

            @if(session('booking_success'))
                <div class="mb-5 rounded-lg bg-green-100 px-5 py-4 text-green-800">{{ session('booking_success') }}</div>
            @endif
            @if($errors->any())
                <div class="mb-5 rounded-lg bg-red-100 px-5 py-4 text-red-800">Проверьте заполнение формы. {{ $errors->first() }}</div>
            @endif

            <form action="{{ route('booking.store') }}" method="POST" data-booking-form
                  class="grid grid-cols-1 items-start gap-6 xl:grid-cols-[minmax(0,1fr)_340px]">
                @csrf

                <div class="rounded-xl border border-[#D9D9D9] bg-white p-5 md:p-7">
                    <section class="border-b border-[#D9D9D9] pb-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">1.</span>Выбор зала</h2>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3">
                            @foreach($halls as $hall)
                                <label class="group relative h-[130px] cursor-pointer overflow-hidden rounded-lg bg-[#D9D9D9] ring-2 ring-transparent transition has-checked:ring-accent">
                                    <input type="radio" name="hall_id" value="{{ $hall->id }}"
                                           data-price="{{ $hall->price_per_hour }}" data-name="{{ $hall->name }}"
                                           class="peer sr-only"
                                           @checked((string) old('hall_id', request('hall', $loop->first ? $hall->id : '')) === (string) $hall->id)
                                           required>
                                    @if($hall->cover_image)
                                        <img src="{{ Storage::url($hall->cover_image) }}" alt="" class="h-full w-full object-cover transition group-hover:scale-105">
                                    @endif
                                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/90 to-transparent px-3 pb-3 pt-8 text-white">
                                        <strong class="block">{{ $hall->name }}</strong>
                                        <small>{{ number_format($hall->price_per_hour, 0, ',', ' ') }} ₽/час</small>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                    </section>

                    <section class="border-b border-[#D9D9D9] py-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">2.</span>Дата и время</h2>
                        <div class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-2 text-sm font-medium">Дата съёмки
                                <input type="date" name="booking_date" min="{{ now()->toDateString() }}"
                                       value="{{ old('booking_date', now()->addDay()->toDateString()) }}"
                                       required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent focus:ring-2 focus:ring-accent/20">
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">Продолжительность
                                <select name="duration" data-duration class="h-11 rounded-md border border-[#D9D9D9] bg-white px-3 outline-none focus:border-accent">
                                    @for($hour = 1; $hour <= 8; $hour++)
                                        <option value="{{ $hour }}" @selected(old('duration', 1) == $hour)>{{ $hour }} {{ $hour === 1 ? 'час' : ($hour < 5 ? 'часа' : 'часов') }}</option>
                                    @endfor
                                </select>
                            </label>
                        </div>

                        <p class="mb-3 text-sm font-semibold">Время начала</p>
                        <div class="grid grid-cols-3 gap-2 sm:grid-cols-4 md:grid-cols-6 lg:grid-cols-7">
                            @foreach(range(9, 21) as $hour)
                                @foreach($hour === 21 ? [0] : [0, 30] as $minute)
                                    @php($time = sprintf('%02d:%02d', $hour, $minute))
                                    <button type="button" data-time="{{ $time }}"
                                            class="rounded-md border px-2 py-2 text-sm transition {{ old('start_time', '10:00') === $time ? 'border-accent bg-accent text-white' : 'border-[#D9D9D9] bg-white text-[#878787] hover:border-accent hover:text-accent' }}">
                                        {{ $time }}
                                    </button>
                                @endforeach
                            @endforeach
                        </div>
                        <input type="hidden" name="start_time" value="{{ old('start_time', '10:00') }}" data-selected-time>
                    </section>

                    <section class="border-b border-[#D9D9D9] py-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">3.</span>Дополнительные услуги</h2>
                        <label class="flex max-w-md flex-col gap-2 text-sm font-medium">Фотограф студии (необязательно)
                            <select name="photographer_id" class="h-11 rounded-md border border-[#D9D9D9] bg-white px-3 outline-none focus:border-accent">
                                <option value="">Без фотографа</option>
                                @foreach($photographers as $photographer)
                                    <option value="{{ $photographer->id }}" @selected(old('photographer_id', request('photographer')) == $photographer->id)>{{ $photographer->name }}</option>
                                @endforeach
                            </select>
                        </label>
                    </section>

                    <section class="pt-7">
                        <h2 class="mb-5 text-2xl font-semibold text-[#121212]"><span class="mr-2 text-accent">4.</span>Контактные данные</h2>
                        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <label class="flex flex-col gap-2 text-sm font-medium">Ваше имя
                                <input name="customer_name" type="text" value="{{ old('customer_name') }}" placeholder="Как к вам обращаться" required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent">
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium">Телефон
                                <input name="phone" type="tel" value="{{ old('phone') }}" placeholder="+7 (___) ___-__-__" required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent">
                            </label>
                            <label class="flex flex-col gap-2 text-sm font-medium sm:col-span-2">Электронная почта
                                <input name="email" type="email" value="{{ old('email') }}" placeholder="example@mail.com" required class="h-11 rounded-md border border-[#D9D9D9] px-3 outline-none focus:border-accent">
                            </label>
                        </div>
                    </section>
                </div>

                <aside class="rounded-xl border border-[#D9D9D9] bg-white p-5 xl:sticky xl:top-6">
                    <h2 class="mb-4 text-2xl font-semibold">Ваш заказ</h2>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Зал</span>
                        <strong data-summary-hall>{{ $halls->firstWhere('id', (int) request('hall'))?->name ?? $halls->first()?->name ?? 'Не выбран' }}</strong>
                    </div>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Дата</span><strong data-summary-date>—</strong>
                    </div>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Время</span><strong data-summary-time>10:00</strong>
                    </div>
                    <div class="flex justify-between gap-3 border-b border-[#EEEEEE] py-3 text-sm">
                        <span class="text-[#878787]">Продолжительность</span><strong data-summary-duration>1 час</strong>
                    </div>
                    <div class="flex items-center justify-between py-5 text-lg">
                        <span>Итого</span>
                        <strong class="text-2xl text-accent" data-summary-total>{{ number_format($halls->first()?->price_per_hour ?? 0, 0, ',', ' ') }} ₽</strong>
                    </div>
                    <button type="submit" class="w-full rounded-lg bg-accent px-5 py-3 font-semibold text-white transition hover:opacity-80">Отправить заявку</button>
                    <p class="mt-3 text-xs leading-relaxed text-[#878787]">Нажимая кнопку, вы отправляете заявку на бронирование. Мы свяжемся с вами для подтверждения.</p>
                </aside>
            </form>
        </x-container>
    </section>
</x-layout>
