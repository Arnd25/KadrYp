<x-layout>
    <x-container>
        <div class="flex flex-col md:grid grid-cols-1 md:grid-cols-6 mt-10 my-10 w-full gap-10">
            <x-profile-navigation/>
            <div class="col-span-4 w-full">
                <livewire:album.edit :album="$album"/>

            </div>
        </div>
    </x-container>
</x-layout>
