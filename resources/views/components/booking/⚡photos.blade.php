<?php

use App\Models\Booking;
use App\UserRoles;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;

new class extends Component
{
    use WithFileUploads;

    public Booking $booking;

    public bool $canUpload = false;

    public array $uploads = [];

    public bool $previewOpen = false;

    public int $previewIndex = 0;

    public function mount(Booking $booking, bool $canUpload = false): void
    {
        $this->booking = $booking->loadMissing(['photographer.user']);
        $this->canUpload = $canUpload;
    }

    public function getPhotoUrlsProperty(): array
    {
        return collect($this->booking->photos ?? [])
            ->map(fn ($path) => Storage::disk('public')->url($path))
            ->values()
            ->all();
    }

    public function openPreview(int $index): void
    {
        if ($index < 0 || $index >= count($this->booking->photos ?? [])) {
            return;
        }

        $this->previewIndex = $index;
        $this->previewOpen = true;
    }

    public function closePreview(): void
    {
        $this->previewOpen = false;
    }

    public function prevPhoto(): void
    {
        $count = count($this->booking->photos ?? []);

        if ($count === 0) {
            return;
        }

        $this->previewIndex = ($this->previewIndex - 1 + $count) % $count;
    }

    public function nextPhoto(): void
    {
        $count = count($this->booking->photos ?? []);

        if ($count === 0) {
            return;
        }

        $this->previewIndex = ($this->previewIndex + 1) % $count;
    }

    public function removePhoto(int $index): void
    {
        $this->authorizeUpload();

        $photos = $this->booking->photos ?? [];

        if (!isset($photos[$index])) {
            return;
        }

        Storage::disk('public')->delete($photos[$index]);

        unset($photos[$index]);

        $this->booking->update([
            'photos' => array_values($photos),
        ]);

        $this->booking->refresh();

        if ($this->previewOpen) {
            if (count($photos) === 0) {
                $this->previewOpen = false;
            } else {
                $this->previewIndex = min(
                    $this->previewIndex,
                    count($photos) - 1
                );
            }
        }
    }

    public function save(): void
    {
        $this->authorizeUpload();

        $this->validate([
            'uploads' => ['required', 'array', 'min:1'],
            'uploads.*' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:10240',
            ],
        ], [
            'uploads.required' => 'Выберите фотографии.',
            'uploads.min' => 'Выберите хотя бы одно фото.',
            'uploads.*.image' => 'Файл должен быть изображением.',
            'uploads.*.mimes' => 'Допустимы форматы: jpg, jpeg, png, webp.',
            'uploads.*.max' => 'Размер файла не больше 10 МБ.',
        ]);

        $photos = $this->booking->photos ?? [];

        foreach ($this->uploads as $file) {
            $path = $file->store(
                'bookings/'.$this->booking->id,
                'public'
            );

            if (!$path) {
                throw new \RuntimeException('Не удалось сохранить фотографию.');
            }

            $photos[] = $path;
        }

        $this->booking->update([
            'photos' => array_values($photos),
        ]);

        $this->booking->refresh();
        $this->reset('uploads');

        session()->flash(
            'photos_success',
            'Фотографии успешно добавлены.'
        );
    }

    private function authorizeUpload(): void
    {
        abort_unless($this->canUpload, 403);

        $user = auth()->user();

        abort_unless($user, 403);

        $role = $user->role instanceof \BackedEnum
            ? $user->role->value
            : (string) $user->role;

        abort_unless($role === UserRoles::Photographer->value, 403);

        $photographer = $user->photographer()->first();

        abort_unless(
            $photographer &&
            (int) $this->booking->photographer_id === (int) $photographer->id,
            403
        );
    }
};
?>

<div
    class="flex flex-col gap-4"
    x-data
    @keydown.escape.window="if ($wire.previewOpen) $wire.closePreview()"
    @keydown.arrow-left.window="if ($wire.previewOpen) $wire.prevPhoto()"
    @keydown.arrow-right.window="if ($wire.previewOpen) $wire.nextPhoto()"
>
    {{-- Уведомление --}}
    @if (session()->has('photos_success'))
        <p class="rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('photos_success') }}
        </p>
    @endif

    {{-- Загруженные фотографии --}}
    @if (!empty($booking->photos))
        <div class="flex gap-3 overflow-x-auto pb-2">
            @foreach ($this->photoUrls as $index => $url)
                <div
                    class="relative shrink-0"
                    wire:key="photo-{{ $index }}-{{ md5($url) }}"
                >
                    <button
                        type="button"
                        wire:click="openPreview({{ $index }})"
                        class="block h-36 w-36 overflow-hidden rounded-xl bg-[#F0F0F0] transition hover:opacity-90 sm:h-40 sm:w-40"
                    >
                        <img
                            src="{{ $url }}"
                            alt="Фото со съёмки"
                            class="h-full w-full object-cover cursor-pointer"
                            loading="lazy"
                        >
                    </button>

                    @if ($canUpload)
                        <button
                            type="button"
                            wire:click="removePhoto({{ $index }})"
                            wire:confirm="Удалить это фото?"
                            class="absolute right-2 top-2 rounded-md bg-red-500/90 hover:bg-red-800 transition-colors duration-300 px-2 py-1 text-xs font-medium text-white shadow"
                        >
                            Удалить
                        </button>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="text-sm text-[#878787]">
            {{ $canUpload
                ? 'Загрузите фотографии со съёмки.'
                : 'Фотограф ещё не загрузил материалы.' }}
        </p>
    @endif

    {{-- Загрузка фотографий --}}
    @if ($canUpload)
        <div class="flex flex-col gap-3">
            <label class="text-sm font-semibold text-[#333]">
                Фотографии
            </label>

            <label
                for="booking-photos-input"
                class="flex min-h-[140px] cursor-pointer flex-col items-center justify-center rounded-xl border border-dashed border-[#D0D0D0] bg-[#F3F3F3] px-4 py-8 text-center transition hover:border-[#32287E] hover:bg-[#EEEEEE]"
                wire:loading.class="pointer-events-none opacity-60"
                wire:target="uploads"
            >
                <span
                    class="text-sm text-[#9A9A9A]"
                    wire:loading.remove
                    wire:target="uploads"
                >
                    Перетащите или выберите фотографии
                </span>

                <span
                    class="text-sm text-[#9A9A9A]"
                    wire:loading
                    wire:target="uploads"
                >
                    Загрузка…
                </span>

                <input
                    id="booking-photos-input"
                    type="file"
                    wire:model="uploads"
                    multiple
                    accept="image/jpeg,image/png,image/webp"
                    class="sr-only"
                >

                <span class="mt-2 text-xs text-[#9A9A9A]">
                    Выбрано файлов: {{ count($uploads) }}
                </span>
            </label>

            {{-- Ошибки --}}
            @error('uploads')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror

            @error('uploads.*')
            <p class="text-sm text-red-500">{{ $message }}</p>
            @enderror

            {{-- Предпросмотр выбранных файлов --}}
            @if (count($uploads))
                <div class="flex flex-wrap gap-2">
                    @foreach ($uploads as $i => $file)
                        <div
                            class="h-20 w-20 overflow-hidden rounded-lg bg-[#F0F0F0]"
                            wire:key="upload-{{ $i }}"
                        >
                            <img
                                src="{{ $file->temporaryUrl() }}"
                                class="h-full w-full object-cover"
                                alt="Новое фото"
                                onclick="window.dispatchEvent(new CustomEvent('open-image', { detail: this.src }))"
                            >
                            >
                        </div>
                    @endforeach
                </div>

                <button
                    type="button"
                    wire:click="save"
                    wire:loading.attr="disabled"
                    wire:target="save,uploads"
                    class="w-fit rounded-lg bg-accent px-5 py-2.5 text-sm font-medium text-white transition hover:opacity-90 disabled:opacity-50"
                >
                    <span wire:loading.remove wire:target="save">
                        Отправить фото
                    </span>

                    <span wire:loading wire:target="save">
                        Отправка…
                    </span>
                </button>
            @endif
        </div>
    @endif

    {{-- Просмотр фотографии --}}
    @if ($previewOpen && !empty($this->photoUrls))
        <div
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 p-4"
            wire:click="closePreview"
        >
            <button
                type="button"
                class="absolute right-4 top-4 rounded-full bg-white/15 px-3 py-1.5 text-sm text-white hover:bg-white/25"
                wire:click.stop="closePreview"
            >
                Закрыть
            </button>

            @if (count($this->photoUrls) > 1)
                <button
                    type="button"
                    class="absolute left-3 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-4 py-2 text-2xl text-white hover:bg-white/25 md:left-6"
                    wire:click.stop="prevPhoto"
                >
                    ‹
                </button>
            @endif

            <img
                src="{{ $this->photoUrls[$previewIndex] ?? '' }}"
                alt="Предпросмотр"
                class="max-h-[85vh] max-w-[90vw] rounded-lg object-contain shadow-2xl"
                wire:click.stop
            >

            @if (count($this->photoUrls) > 1)
                <button
                    type="button"
                    class="absolute right-3 top-1/2 -translate-y-1/2 rounded-full bg-white/15 px-4 py-2 text-2xl text-white hover:bg-white/25 md:right-6"
                    wire:click.stop="nextPhoto"
                >
                    ›
                </button>
            @endif

            <div class="absolute bottom-4 left-1/2 -translate-x-1/2 rounded-full bg-black/50 px-3 py-1 text-sm text-white">
                {{ $previewIndex + 1 }} / {{ count($this->photoUrls) }}
            </div>
        </div>
    @endif
</div>
