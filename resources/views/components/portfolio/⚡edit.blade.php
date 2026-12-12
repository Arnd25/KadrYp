
<?php

use App\UserRoles;
use Livewire\Component;

new class extends Component
{
    public array $form = [
        'about' => '',
        'experience' => 0,
        'price' => 0,
    ];

    public function mount(): void
    {
        $user = auth()->user();

        abort_unless($user && $user->role === UserRoles::Photographer, 403);

        $photographer = $user->photographer()->firstOrCreate(
            ['user_id' => $user->id],
            ['about' => null, 'experience' => 0, 'price' => 0]
        );

        $this->form = [
            'about' => $photographer->about ?? '',
            'experience' => (int) $photographer->experience,
            'price' => (float) $photographer->price,
        ];
    }

    public function save(): void
    {
        $user = auth()->user();

        abort_unless($user && $user->role === UserRoles::Photographer, 403);

        $this->validate([
            'form.about' => 'nullable|string|max:5000',
            'form.experience' => 'required|integer|min:0|max:60',
            'form.price' => 'required|numeric|min:0|max:999999',
        ], [
            'form.experience.required' => 'Укажите опыт работы.',
            'form.price.required' => 'Укажите стоимость услуг.',
        ]);

        $user->photographer()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'about' => $this->form['about'] ?: null,
                'experience' => (int) $this->form['experience'],
                'price' => $this->form['price'],
            ]
        );

        session()->flash('success', 'Портфолио обновлено.');
    }
};
?>

<div class="flex min-w-0 flex-col gap-4 sm:gap-5">

    @if (session()->has('success'))
        <p class="rounded-lg bg-green-50 px-3 py-3 text-sm text-green-700 sm:px-4">
            {{ session('success') }}
        </p>
    @endif

    <form wire:submit="save" class="flex min-w-0 flex-col gap-4 sm:gap-5">

        {{-- О себе --}}
        <div class="min-w-0">
            <label class="mb-2 block text-sm font-semibold text-slate-700">
                О себе
            </label>

            <textarea
                wire:model="form.about"
                rows="6"
                class="w-full min-w-0 resize-y rounded-lg border border-slate-300 px-3 py-2.5 text-sm text-slate-900 outline-none transition focus:border-[#32287E] sm:px-3.5"
                placeholder="Расскажите о себе, стиле съёмки и опыте"
            ></textarea>

            @error('form.about')
            <p class="mt-1.5 text-xs font-medium text-rose-500">
                {{ $message }}
            </p>
            @enderror
        </div>

        {{-- Опыт и стоимость --}}
        <div class="grid min-w-0 grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">

            <div class="min-w-0">
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Опыт работы (лет)
                </label>

                <input
                    type="number"
                    min="0"
                    max="60"
                    wire:model="form.experience"
                    class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-[#32287E] sm:px-3.5"
                >

                @error('form.experience')
                <p class="mt-1.5 text-xs font-medium text-rose-500">
                    {{ $message }}
                </p>
                @enderror
            </div>

            <div class="min-w-0">
                <label class="mb-2 block text-sm font-semibold text-slate-700">
                    Стоимость услуг (₽)
                </label>

                <input
                    type="number"
                    min="0"
                    step="100"
                    wire:model="form.price"
                    class="w-full min-w-0 rounded-lg border border-slate-300 px-3 py-2.5 text-sm outline-none transition focus:border-[#32287E] sm:px-3.5"
                >

                @error('form.price')
                <p class="mt-1.5 text-xs font-medium text-rose-500">
                    {{ $message }}
                </p>
                @enderror
            </div>

        </div>

        {{-- Сохранение --}}
        <button
            type="submit"
            wire:loading.attr="disabled"
            class="w-full rounded-lg bg-accent px-5 py-3 text-sm font-medium text-white transition hover:opacity-90 disabled:cursor-not-allowed disabled:opacity-60 sm:w-fit sm:py-2.5"
        >
            <span wire:loading.remove wire:target="save">
                Сохранить
            </span>

            <span wire:loading wire:target="save">
                Сохранение…
            </span>
        </button>

    </form>
</div>
