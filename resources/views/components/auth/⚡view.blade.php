<?php

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

new class extends Component
{
    public $type = 'login';

    public $name = '';
    public $email = '';
    public $phone = '';
    public $password = '';
    public $password_confirmation = '';

    public function switchType($type)
    {
        if (!in_array($type, ['login', 'register'])) {
            return;
        }

        $this->resetValidation();

        $this->type = $type;
    }

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Введите email.',
            'email.email' => 'Введите корректный email.',
            'password.required' => 'Введите пароль.',
        ]);

        if (!Auth::attempt([
            'email' => $this->email,
            'password' => $this->password,
        ])) {
            $this->addError('email', 'Неверный email или пароль.');
            return;
        }

        request()->session()->regenerate();

        return redirect()->intended(route('profile.home'));
    }

    public function register()
    {
        $this->validate([
            'name' => 'required|string|min:2|max:255',
            'email' => 'required|email|unique:users,email',
            'phone' => [
                'required',
                'regex:/^\+7 \(\d{3}\) \d{3}-\d{2}-\d{2}$/',
                'unique:users,phone',
            ],
            'password' => [
                'required',
                'confirmed',
                'min:6',
            ],
        ],
            [
                'name.required' => 'Введите имя.',
                'name.min' => 'Имя должно содержать минимум 2 символа.',
                'email.required' => 'Введите email.',
                'email.email' => 'Введите корректный email.',
                'email.unique' => 'Пользователь с таким email уже существует.',
                'phone.required' => 'Введите номер телефона.',
                'phone.regex' => 'Формат телефона: +7 (999) 123-45-67.',
                'phone.unique' => 'Пользователь с таким телефоном уже существует.',
                'password.required' => 'Введите пароль.',
                'password.confirmed' => 'Пароли не совпадают.',
                'password.min' => 'Пароль должен содержать минимум 8 символов.',
            ]);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'password' => Hash::make($this->password),
        ]);

        Auth::login($user);

        request()->session()->regenerate();

        return redirect()->route('profile.home');
    }
};
?>

<div class="w-full max-w-2xl rounded-xl flex flex-col gap-4 bg-white p-5">
    <div class=" flex flex-col border-b gap-4 border-gray-dark">
        <h1 class="text-4xl font-semibold text-center text-accent">Авторизация</h1>
        <div class="flex gap-2">
            <button
                type="button"
                wire:click="switchType('login')"
                class="flex-1 border-b-2  cursor-pointer
                {{ $type === 'login'
                    ? ' text-accent text-lg font-semibold'
                    : 'border-transparent text-gray-400 text-sm font-medium' }}">
                Вход
            </button>
            <button
                type="button"
                wire:click="switchType('register')"
                class="flex-1 border-b-2  cursor-pointer
                {{ $type === 'register'
                    ? 'text-accent text-lg font-semibold'
                    : 'border-transparent text-gray-400 text-sm font-medium' }}"
            >
                Регистрация
            </button>
        </div>
    </div>
    @if ($type === 'login')

        <form wire:submit="login" wire:key="login-form" class="flex flex-col gap-5">
            <x-form.input
                name="email"
                model="email"
                label="Email"
                type="email"
                autocomplete="username"
            />
            <x-form.input
                name="password"
                model="password"
                label="Пароль"
                type="password"
                autocomplete="current-password"
            />
            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="login"
                class=" w-full rounded-lg bg-accent py-2  text-lg font-semibold text-white transition hover:bg-accent/80"
            >
                <span wire:loading.remove wire:target="login">
                    Войти
                </span>

                <span wire:loading wire:target="login">
                    Входим...
                </span>
            </button>
        </form>

    @elseif ($type === 'register')

        <form wire:submit="register" wire:key="register-form" class="flex flex-col gap-5">

            <x-form.input
                name="name"
                model="name"
                label="ФИО"
                autocomplete="name"
            />

            <div class="flex gap-4">
                <x-form.input
                    name="phone"
                    model="phone"
                    label="Телефон"
                    type="tel"
                    placeholder="+7 (999) 123-45-67"
                    autocomplete="tel"
                    data-mask="phone"
                />
                <x-form.input
                    name="email"
                    model="email"
                    label="Email"
                    type="email"
                    autocomplete="email"
                />
            </div>
            <x-form.input
                name="password"
                model="password"
                label="Пароль"
                type="password"
                autocomplete="new-password"
            />
            <x-form.input
                name="password_confirmation"
                model="password_confirmation"
                label="Повторите пароль"
                type="password"
                autocomplete="new-password"
            />

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="register"
                class=" w-full rounded-lg bg-accent   text-lg font-semibold text-white transition hover:bg-accent/80 py-2"
            >
                <span wire:loading.remove wire:target="register">
                    Зарегистрироваться
                </span>

                <span wire:loading wire:target="register">
                    Регистрация...
                </span>
            </button>

        </form>

    @endif

</div>
