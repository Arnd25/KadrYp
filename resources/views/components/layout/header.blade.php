@if ($type === 'home')
    <header class="w-full absolute top-4 z-10 ">
        <x-container>
            <x-layout.header.navigation/>
        </x-container>
    </header>
@elseif ($type === 'default')
    <header class="w-full z-10 bg-white">
        <x-container>
           <x-layout.header.navigation/>
        </x-container>
    </header>
@endif
