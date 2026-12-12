
@if ($type === 'home')
    <header class="absolute top-4 z-10 w-full px-0">
        <x-container>
            <x-layout.header.navigation />
        </x-container>
    </header>
@elseif ($type === 'default')
    <header class="relative z-10 w-full bg-white">
        <x-container>
            <x-layout.header.navigation />
        </x-container>
    </header>
@endif

