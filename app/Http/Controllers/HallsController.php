<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Hall;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class HallsController extends Controller
{
    public function index(): View
    {
        $halls = Hall::query()
            ->where('is_active', true)
            ->orderBy('id')
            ->get();

        return view('pages.halls.index', compact('halls'));
    }

    public function show(Hall $hall): View
    {
        $hall->load('equipment');

        // Фотографии зала
        $galleryUrls = collect([
            $hall->cover_image,
            ...($hall->additional_images ?? []),
        ])
            ->filter()
            ->unique()
            ->map(fn ($image) => Storage::url($image))
            ->values();

        // Работы, снятые в этом зале
        $works = Booking::query()
            ->where('hall_id', $hall->id)
            ->where('is_public', true)
            ->whereNotNull('photos')
            ->latest('date')
            ->get()
            ->flatMap(fn ($booking) => collect($booking->photos ?? [])
                ->map(fn ($photo) => Storage::disk('public')->url($photo)))
            ->values();

        return view('pages.halls.show', compact(
            'hall',
            'galleryUrls',
            'works'
        ));
    }
}
