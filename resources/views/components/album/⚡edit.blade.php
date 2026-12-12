<?php

use App\Models\Album;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public Album $album;

    public string $title = '';

    public bool $is_public = true;

    public array $existingImages = [];

    public array $newImages = [];

    public function mount(Album $album): void
    {
        $this->authorizeAlbum($album);

        $this->album = $album;
        $this->title = $album->title;
        $this->is_public = (bool) $album->is_public;
        $this->existingImages = $album->images ?? [];
    }

    private function authorizeAlbum(Album $album): void
    {
        abort_unless(
            Auth::user()?->photographer?->id === $album->photographer_id,
            403
        );
    }

    protected function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'is_public' => ['required', 'boolean'],
            'newImages' => ['nullable', 'array'],
            'newImages.*' => ['image', 'max:10240'],
        ];
    }

    public function removeExistingImage(int $index): void
    {
        if (!isset($this->existingImages[$index])) {
            return;
        }

        unset($this->existingImages[$index]);

        $this->existingImages = array_values($this->existingImages);
    }

    public function removeNewImage(int $index): void
    {
        if (!isset($this->newImages[$index])) {
            return;
        }

        unset($this->newImages[$index]);

        $this->newImages = array_values($this->newImages);
    }

    public function save(): void
    {
        $this->validate();

        $album = Album::query()
            ->where('photographer_id', Auth::user()->photographer->id)
            ->findOrFail($this->album->id);

        $oldImages = $album->images ?? [];

        // Удаляем фотографии, которые убрали из альбома
        $removedImages = array_diff($oldImages, $this->existingImages);

        foreach ($removedImages as $image) {
            Storage::disk('public')->delete($image);
        }

        // Добавляем новые фотографии
        foreach ($this->newImages as $image) {
            $this->existingImages[] = $image->store('albums', 'public');
        }

        $album->update([
            'title' => $this->title,
            'is_public' => $this->is_public,
            'images' => array_values($this->existingImages),
        ]);

        session()->flash('success', 'Альбом успешно обновлён.');

        $this->redirectRoute('profile.albums');
    }
};
?>

<div class="flex flex-col gap-6 bg-white p-4 rounded-lg">
    <div>
        <h1 class="text-3xl font-semibold text-[#121212]">
            Редактирование альбома
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Измените информацию и фотографии альбома.
        </p>
    </div>

    <form wire:submit="save" class="flex flex-col gap-6">

        {{-- Название --}}
        <div>
            <label class="mb-2 block font-medium text-[#121212]">
                Название альбома
            </label>

            <input
                type="text"
                wire:model="title"
                class="w-full rounded-xl border border-gray-300 p-3 outline-none focus:border-[#32287E]"
            >

            @error('title')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- Публичность --}}
        <label class="flex items-center gap-3">
            <input
                type="checkbox"
                wire:model="is_public"
                class="size-4 accent-[#32287E]"
            >

            <span class="text-[#121212]">
                Публичный альбом
            </span>
        </label>

        {{-- Старые фотографии --}}
        <div>
            <h2 class="mb-3 text-xl font-semibold">
                Фотографии альбома
            </h2>

                @if(count(
                $existingImages))
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                    @foreach($existingImages as $index => $image)
                    <div
                        wire:key="existing-{{ $index }}"
                        class="group relative overflow-hidden rounded-xl"
                    >
                        <img
                            src="{{ Storage::url($image) }}"
                            alt="Фотография альбома"
                            class="aspect-square w-full object-cover"
                            onclick="window.dispatchEvent(new CustomEvent('open-image', { detail: this.src }))"

                        >

                        <button
                            type="button"
                            wire:click="removeExistingImage({{ $index }})"
                            class="absolute right-2 top-2 flex size-8 items-center justify-center rounded-full bg-red-600 text-xl text-white opacity-100 transition hover:bg-red-700 sm:opacity-0 sm:group-hover:opacity-100"
                        >
                            ×
                        </button>
                    </div>
                    @endforeach
                </div>
            @else
                <p class="text-sm text-gray-500">
                    В альбоме пока нет фотографий.
                </p>
            @endif
        </div>

        {{-- Новые фотографии --}}
        <div>
            <h2 class="mb-3 text-xl font-semibold">
                Добавить фотографии
            </h2>

            <label class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 p-8 text-center transition hover:border-[#32287E]">
                <span class="text-3xl text-[#32287E]">+</span>

                <span class="mt-2 font-medium">
                    Выбрать фотографии
                </span>

                <span class="mt-1 text-sm text-gray-500">
                    JPG, PNG, WEBP до 10 МБ
                </span>

                <input
                    type="file"
                    wire:model="newImages"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="hidden"
                >
            </label>

            @error('newImages.*')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <div wire:loading wire:target="newImages" class="mt-3 text-sm text-gray-500">
                Загружаем фотографии...
            </div>

            @if(count($newImages))
            <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 md:grid-cols-4">
                @foreach($newImages as $index => $image)
                <div
                    wire:key="new-{{ $index }}"
                    class="group relative overflow-hidden rounded-xl"
                >
                    <img
                        src="{{ $image->temporaryUrl() }}"
                        alt="Новая фотография"
                        class="aspect-square w-full object-cover"
                        onclick="window.dispatchEvent(new CustomEvent('open-image', { detail: this.src }))"

                    >

                    <button
                        type="button"
                        wire:click="removeNewImage({{ $index }})"
                        class="absolute right-2 top-2 flex size-8 items-center justify-center rounded-full bg-red-600 text-xl text-white opacity-100 transition hover:bg-red-700 sm:opacity-0 sm:group-hover:opacity-100"
                    >
                        ×
                    </button>
                </div>
                @endforeach
            </div>
            @endif
        </div>

        {{-- Кнопки --}}
        <div class="flex flex-wrap gap-3 border-t border-gray-200 pt-5">
            <button
                type="submit"
                wire:loading.attr="disabled"
                class="rounded-xl bg-[#32287E] px-6 py-3 font-semibold text-white transition hover:opacity-90 disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">
                    Сохранить изменения
                </span>

                <span wire:loading wire:target="save">
                    Сохранение...
                </span>
            </button>

            <a
                href="{{ route('profile.albums') }}"
                class="rounded-xl border border-gray-300 px-6 py-3 transition hover:bg-gray-100"
            >
                Отмена
            </a>
        </div>

    </form>
</div>
