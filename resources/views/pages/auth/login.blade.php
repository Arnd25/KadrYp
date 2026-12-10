<x-layout>
    <x-container>
        <div class="mt-30 max-w-xl bg-white mx-auto rounded-lg overflow-hidden">
            <h1 class="text-3xl font-semibold w-full bg-accent py-2 text-white text-center">Авторизация</h1>
            <form action="{{route('auth.login')}}" method="POST" class="flex p-3 flex-col gap-3">
                @csrf
                @method('POST')
                <x-form.input label="Почта" name="email" type="email"/>
                <x-form.input label="Пароль" name="password" type="password"/>
                <x-button type="button" text="Войти" class="w-full"/>
            </form>
            <a href="{{route('auth.register')}}">Нету аккаунта? Зарегестрируйтесь</a>
        </div>
    </x-container>
</x-layout>
