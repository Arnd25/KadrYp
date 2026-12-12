
<?php

use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public $editing = false;

    // Основные данные
    public $form = [];

    // Временная копия для отмены
    public $formBackup = [];

    // Новый аватар
    public $newAvatar;

    public function mount()
    {
        $user = auth()->user();
        $user->load('photographer');

        $this->form = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'about' => $user->photographer?->about,
            'avatar' => $user->avatar,
            'experience' => $user->photographer?->experience,
            'price' => $user->photographer?->price,
        ];
    }

    public function edit()
    {
        $this->formBackup = $this->form;
        $this->newAvatar = null;
        $this->editing = true;
    }

    public function save()
    {
        $this->validate([
            'form.name' => 'required|string|min:2|max:255',
            'form.email' => 'required|email|max:255',
            'form.password' => 'nullable|string|min:6',
            'newAvatar' => 'nullable|image|max:2048',
        ]);

        $user = auth()->user();

        $data = [
            'name' => $this->form['name'],
            'email' => $this->form['email'],
        ];

        if (filled($this->form['password'])) {
            $data['password'] = $this->form['password'];
        }

        if ($this->newAvatar) {
            $oldAvatar = $user->avatar;

            $path = $this->newAvatar->store('avatars', 'public');

            $data['avatar'] = $path;

            $this->form['avatar'] = $path;

            if ($oldAvatar) {
                \Storage::disk('public')->delete($oldAvatar);
            }
        }

        $user->update($data);

        if ($user->role === \App\UserRoles::Photographer) {
            $user->photographer()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'about' => $this->form['about'] ?? null,
                    'experience' => (int) ($this->form['experience'] ?? 0),
                    'price' => $this->form['price'] ?? 0,
                ]
            );
        }

        $user->refresh();
        $user->load('photographer');

        $this->form['about'] = $user->photographer?->about;
        $this->form['experience'] = $user->photographer?->experience;
        $this->form['price'] = $user->photographer?->price;
        $this->form['password'] = '';

        $this->formBackup = $this->form;

        $this->newAvatar = null;
        $this->editing = false;

        session()->flash('success', 'Данные профиля успешно сохранены!');
    }

    public function cancel()
    {
        $this->form = $this->formBackup;
        $this->newAvatar = null;
        $this->resetValidation();
        $this->editing = false;
    }
};
?>

<div class="w-full min-w-0 rounded-xl bg-white p-4 sm:p-5 md:p-6 lg:p-8">

    <form wire:submit="save" class="flex min-w-0 flex-col gap-5 sm:gap-6">

        {{-- Заголовок --}}
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <h2 class="text-xl font-semibold text-black sm:text-2xl">
                Данные профиля
            </h2>

            @if (!$editing)
                <button
                    type="button"
                    wire:click="edit"
                    class="w-fit cursor-pointer text-sm font-semibold text-accent transition hover:opacity-70 sm:text-base"
                >
                    Редактировать
                </button>
            @else
                <button
                    type="button"
                    wire:click="cancel"
                    class="w-fit cursor-pointer text-sm font-semibold text-accent transition hover:opacity-70 sm:text-base"
                >
                    Отменить
                </button>
            @endif
        </div>

        {{-- Основное содержимое --}}
        <div class="flex min-w-0 flex-col gap-6 sm:gap-8 lg:flex-row lg:gap-10">

            {{-- Левая колонка: аватар и роль --}}
            <div class="flex shrink-0 flex-col items-center gap-4 sm:flex-row sm:items-start lg:w-36 lg:flex-col lg:items-center">

                {{-- Аватар --}}
                <div class="flex flex-col items-center gap-3">

                    @if ($newAvatar)
                        <img
                            src="{{ $newAvatar->temporaryUrl() }}"
                            alt="Аватар"
                            class="aspect-square h-28 w-28 rounded-full object-cover sm:h-32 sm:w-32"
                        >
                    @elseif ($form['avatar'])
                        <img
                            src="{{ Storage::url($form['avatar']) }}"
                            alt="Аватар"
                            class="aspect-square h-28 w-28 rounded-full object-cover sm:h-32 sm:w-32"
                        >
                    @else
                        <div class="flex h-28 w-28 items-center justify-center rounded-full bg-gray-200 text-sm text-gray-500 sm:h-32 sm:w-32">
                            Нет фото
                        </div>
                    @endif

                    @if ($editing)
                        <label class="cursor-pointer whitespace-nowrap rounded-lg bg-[#F5F5F5] px-4 py-2.5 text-center text-xs font-medium text-[#4D4D4D] transition hover:bg-[#D9D9D9] sm:text-sm">
                            Изменить фото

                            <input
                                type="file"
                                wire:model="newAvatar"
                                accept="image/*"
                                class="hidden"
                            >
                        </label>
                    @endif

                    @error('newAvatar')
                    <span class="max-w-36 text-center text-xs text-red-500">
                            {{ $message }}
                        </span>
                    @enderror

                    <div wire:loading wire:target="newAvatar" class="text-xs text-gray-500">
                        Загрузка фото...
                    </div>
                </div>

                {{-- Роль пользователя --}}
                <div class="flex flex-col items-center gap-2 sm:items-start lg:items-center">

                    @if(auth()->user()->role === \App\UserRoles::User)
                        <div class="rounded-lg bg-green-100 px-3 py-2 text-xs font-semibold text-green-900 sm:text-sm">
                            Пользователь
                        </div>
                    @elseif(auth()->user()->role === \App\UserRoles::Admin)
                        <div class="rounded-lg bg-red-100 px-3 py-2 text-xs font-semibold text-red-900 sm:text-sm">
                            Администратор
                        </div>
                    @elseif(auth()->user()->role === \App\UserRoles::Photographer)
                        <div class="rounded-lg bg-blue-100 px-3 py-2 text-xs font-semibold text-blue-900 sm:text-sm">
                            Фотограф
                        </div>
                    @endif

                </div>
            </div>

            {{-- Правая колонка: данные --}}
            <div class="flex min-w-0 flex-1 flex-col gap-4 sm:gap-5">

                {{-- ФИО --}}
                <div class="w-full min-w-0">
                    @if ($editing)
                        <x-form.input
                            name="name"
                            type="text"
                            model="form.name"
                            label="ФИО"
                        />
                    @else
                        <div class="w-full rounded-lg text-sm">
                            <p class="mb-2 block font-semibold text-slate-700">
                                ФИО
                            </p>

                            <p class="w-full break-words rounded-lg bg-[#F5F5F5] px-3.5 py-3">
                                {{ $form['name'] }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Email --}}
                <div class="w-full min-w-0">
                    @if ($editing)
                        <x-form.input
                            name="email"
                            type="email"
                            model="form.email"
                            label="Email"
                        />
                    @else
                        <div class="w-full rounded-lg text-sm">
                            <p class="mb-2 block font-semibold text-slate-700">
                                Email
                            </p>

                            <p class="w-full break-all rounded-lg bg-[#F5F5F5] px-3.5 py-3">
                                {{ $form['email'] }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Дата регистрации --}}
                <div class="w-full min-w-0">
                    <label class="mb-2 block text-xs text-gray-400">
                        Дата регистрации
                    </label>

                    <div class="w-full rounded-lg bg-[#F5F5F5] px-4 py-3 text-sm text-black">
                        {{ auth()->user()->created_at->format('d.m.Y') }}
                    </div>
                </div>

                {{-- Кнопки --}}
                @if ($editing)
                    <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:flex-wrap">

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="w-full rounded-lg bg-accent px-5 py-3 text-sm font-medium text-white transition hover:opacity-90 disabled:opacity-50 sm:w-auto sm:py-2.5"
                        >
                            <span wire:loading.remove wire:target="save">
                                Сохранить изменения
                            </span>

                            <span wire:loading wire:target="save">
                                Сохранение...
                            </span>
                        </button>

                        <button
                            type="button"
                            wire:click="cancel"
                            class="w-full rounded-lg bg-[#F5F5F5] px-5 py-3 text-sm font-medium text-black transition hover:bg-[#D9D9D9] sm:w-auto sm:py-2.5"
                        >
                            Отменить изменения
                        </button>

                    </div>
                @endif

                {{-- Успешное сохранение --}}
                @if (session()->has('success'))
                    <p class="text-sm font-medium text-green-600">
                        {{ session('success') }}
                    </p>
                @endif

            </div>
        </div>

    </form>
</div>
