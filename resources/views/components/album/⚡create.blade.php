<?php

use App\Models\Album;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public array $album = [
        'title' => '',
        'is_public' => true,
        'images' => [],
    ];

    protected function rules(): array
    {
        return [
            'album.title' => 'required|string|min:2|max:50',
            'album.is_public' => 'boolean',
            'album.images' => 'required|array|min:1',
            'album.images.*' => 'image|mimes:jpg,jpeg,png,webp|max:10240',
        ];
    }

    protected function messages(): array
    {
        return [
            'album.title.required' => 'Введите название альбома.',
            'album.title.min' => 'Название должно содержать минимум 2 символа.',
            'album.images.required' => 'Добавьте фотографии.',
            'album.images.min' => 'Добавьте хотя бы одну фотографию.',
            'album.images.max' => 'Можно загрузить не более 50 фотографий.',
            'album.images.*.image' => 'Файл должен быть изображением.',
            'album.images.*.max' => 'Размер фотографии не должен превышать 10 МБ.',
        ];
    }

    public function removeImage(int $index): void
    {
        unset($this->album['images'][$index]);

        $this->album['images'] = array_values($this->album['images']);
    }

    public function save()
    {
        $this->validate();

        $images = [];

        foreach ($this->album['images'] as $image) {
            $images[] = $image->store('albums', 'public');
        }

        $photographer = auth()->user()->photographer;

        if (!$photographer) {
            session()->flash('error', 'Профиль фотографа не найден.');
            return;
        }

        Album::create([
            'photographer_id' => $photographer->id,
            'title' => $this->album['title'],
            'slug' => Str::slug($this->album['title']) . '-' . Str::random(6),
            'is_public' => $this->album['is_public'],
            'images' => $images,
        ]);

        session()->flash('success', 'Альбом успешно создан!');

        return redirect()->route('profile.albums');
    }
};
?>

<div class="w-full">
    <form wire:submit="save" class="flex flex-col gap-3 py-10 ">
        <div class="bg-white rounded-lg flex flex-col gap-4 p-4">
            <h1 class="text-3xl font-semibold">Создание альбома</h1>
            <div class="flex flex-col gap-2">
                <x-form.input name="title" model="album.title" label="Название льбома" />
                @error('album.title')
                <span class="text-sm text-red-500">{{ $message }}</span>
                @enderror
            </div>
            <div class=" items-center gap-4">
                <div class="flex gap-4 items-center">
                    <input
                        type="checkbox"
                        wire:model="album.is_public"
                        class="h-5 w-5 accent-accent"
                    >
                    <p class="font-medium text-xl">Публичный альбом</p>
                </div>
                <p class="text-sm text-gray-500">
                    Альбом будет отображаться в портфолио.
                </p>
            </div>

        </div>


        <div class="flex flex-col gap-4 bg-white p-4 rounded-lg">
            <h2 class="text-lg font-medium">Фотографии</h2>

            <label class="flex min-h-40 cursor-pointer flex-col items-center justify-center gap-3 rounded-xl border-2 border-dashed border-gray-300 bg-white transition hover:border-accent">
                <span class="text-3xl text-gray-400">+</span>

                <span class="text-sm font-medium">
                    Выбрать фотографии
                </span>

                <span class="text-xs text-gray-400">
                    JPG, PNG, WEBP — до 10 МБ
                </span>

                <input
                    type="file"
                    wire:model="album.images"
                    accept="image/jpeg,image/png,image/webp"
                    multiple
                    class="hidden"
                >
            </label>

            @error('album.images')
            <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror

            @error('album.images.*')
            <span class="text-sm text-red-500">{{ $message }}</span>
            @enderror

            <div wire:loading wire:target="album.images" class="text-sm text-gray-500">
                Загрузка фотографий...
            </div>

            @if (count($album['images']))
                <div class="columns-4">
                    @foreach ($album['images'] as $index => $image)
                        <div wire:key="album-image-{{ $index }}" class="relative h-full mb-3 rounded-lg w-full object-cover break-inside-avoid">
                            <img
                                src="{{ $image->temporaryUrl() }}"
                                alt="Предпросмотр"
                                class="rounded-lg object-cover"
                            >

                            <button
                                type="button"
                                wire:click="removeImage({{ $index }})"
                                class="absolute right-2 top-2 flex h-7 w-7 items-center justify-center cursor-pointer rounded-full bg-black/70 text-white"
                                aria-label="Удалить фотографию"
                            >
                                ×
                            </button>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="flex justify-end gap-3">
            <a
                href="{{ route('profile.albums') }}"
                class="rounded-lg border border-gray-300 px-6 py-3 text-sm"
            >
                Отмена
            </a>

            <button
                type="submit"
                wire:loading.attr="disabled"
                wire:target="save"
                class="rounded-lg bg-accent px-6 py-3 text-sm text-white disabled:opacity-50"
            >
                <span wire:loading.remove wire:target="save">
                    Создать альбом
                </span>

                <span wire:loading wire:target="save">
                    Сохранение...
                </span>
            </button>
        </div>

    </form>
</div>
