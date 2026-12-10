<?php

use Livewire\Component;

new class extends Component
{
    use \Livewire\WithFileUploads;

    public $editing = false;

    // Основные данные
    public $form = [];

    public function mount()
    {
        $user = auth()->user();

        $this->form = [
            'name' => $user->name,
            'email' => $user->email,
            'password' => '',
            'about' => $user->about,
            'avatar' => $user->avatar,
            'experience' => $user->experience,
        ];
    }

    // Временная копия для отмены
    public $formBackup = [];

    // Для загрузки нового аватара
    public $newAvatar;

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
        $user->refresh();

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


<div class="w-full col-span-4 rounded-xl bg-white p-6 md:p-8">

    <form wire:submit="save" class="flex flex-col gap-5">

        {{-- Заголовок --}}
        <div class=" flex items-center justify-between">
            <h2 class="text-xl font-semibold text-black">
                Данные профиля
            </h2>

            @if (!$editing)
                <button
                    type="button"
                    wire:click="edit"
                    class="text-lg font-semibold cursor-pointer text-accent hover:opacity-70"
                >
                    Редактировать
                </button>
            @else
                <button
                    type="button"
                    wire:click="cancel"
                    class="text-lg font-semibold cursor-pointer text-accent hover:opacity-70"
                >
                    Редактировать
                </button>
            @endif
        </div>

        <div class="flex gap-12">

            {{-- Левая колонка --}}
            <div class="flex flex-col items-center gap-4">

                {{-- Аватар --}}
                <div class="flex flex-col items-center gap-3">

                    @if ($newAvatar)
                        <img
                            src="{{ $newAvatar->temporaryUrl() }}"
                            alt="Аватар"
                            class="w-32 aspect-square rounded-full object-cover"
                            style="max-width: 144px"
                        >
                    @elseif ($form['avatar'])
                        <img
                            src="{{ Storage::url($form['avatar']) }}"
                            alt="Аватар"
                            class="h-32 w-32 aspect-square rounded-full object-cover"
                            style="max-width: 144px"


                        >
                    @else
                        <div class="flex h-32 w-32 items-center justify-center rounded-full bg-gray-200 text-lg text-gray-500">
                            Нет фото
                        </div>
                    @endif

                    @if ($editing)
                            <label
                                class="cursor-pointer font-medium rounded-lg px-4 py-2 text-sm whitespace-nowrap text-[#4D4D4D]"
                                style="background-color: #f5f5f5; "
                            >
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
                    <span class="text-xs text-red-500">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                @if(auth()->user()->role === \App\UserRoles::User)
                    <div class="py-2 px-3 bg-green-100 text-green-900 rounded-lg text-sm font-semibold">Пользователь</div>
                @elseif(auth()->user()->role === \App\UserRoles::Admin)
                    <div class="py-2 px-3 bg-red-100 text-red-900 rounded-lg text-sm font-semibold">Администратор</div>
                @elseif(auth()->user()->role === \App\UserRoles::Photographer)
                    <div class="py-2 px-3 bg-blue-100 text-blue-900 rounded-lg text-sm font-semibold">Фотограф</div>
                @endif
            </div>

            {{-- Правая колонка --}}
            <div class="flex flex-col gap-4 w-full">

                {{-- ФИО --}}
                <div class="w-full">
                    @if ($editing)
                        <x-form.input
                            name="name"
                            type="text"
                            model="form.name"
                            label="ФИО"
                        />
                    @else
                        <div class="rounded-lg text-sm w-full">
                            <p class="block text-sm font-semibold text-slate-700 mb-2">ФИО</p>
                            <p class="bg-[#F5F5F5] px-3.5 py-2.5 w-full rounded-lg">
                                {{ $form['name'] }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Email --}}
                <div class="w-full">
                    @if ($editing)
                        <x-form.input
                            name="email"
                            type="email"
                            model="form.email"
                            label="Email"
                        />
                    @else
                        <div class="rounded-lg text-sm w-full">
                            <p class="block text-sm font-semibold text-slate-700 mb-2">Email</p>
                            <p class="bg-[#F5F5F5] px-3.5 py-2.5 w-full rounded-lg">
                                {{ $form['email'] }}
                            </p>
                        </div>
                    @endif
                </div>

                {{-- Дата регистрации --}}
                <div class="w-full">
                    <label class="mb-1.5 block text-xs text-gray-400">
                        Дата регистрации
                    </label>

                    <div class="rounded-lg bg-[#F5F5F5] px-4 py-3 text-sm text-black">
                        {{ auth()->user()->created_at->format('d.m.Y') }}
                    </div>
                </div>

                {{-- Кнопки --}}
                @if ($editing)
                    <div class="flex flex-wrap gap-3 pt-1">

                        <button
                            type="submit"
                            wire:loading.attr="disabled"
                            class="rounded-lg bg-accent px-5 py-2 text-sm font-medium text-white transition hover:opacity-90 disabled:opacity-50"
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
                            class="rounded-lg bg-[#F5F5F5] px-5 py-2 text-sm font-medium text-black transition hover:bg-[#D9D9D9]"
                        >
                            Отменить изменения
                        </button>

                    </div>
                @endif

                {{-- Успешное сохранение --}}
                @if (session()->has('success'))
                    <p class="text-lg text-green-600">
                        {{ session('success') }}
                    </p>
                @endif

            </div>
        </div>

    </form>
</div>

