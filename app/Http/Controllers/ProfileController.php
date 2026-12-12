<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\Booking;
use App\UserRoles;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function home()
    {
        if (Auth::check()) {
            $user = Auth::user();
            $user->load('photographer');

            return view('pages.profile.home', compact('user'));
        }

        return view('pages.auth');
    }

    public function albumsView(): View
    {
        $user = Auth::user();
        $photographer = $user->photographer;

        $albums = $photographer
            ? Album::query()->where('photographer_id', $photographer->id)->get()
            : collect();

        return view('pages.profile.albums.index', compact('albums'));
    }


    public function bookings(): View
    {
        $user = Auth::user();

        $asClient = Booking::query()
            ->with(['hall', 'photographer.user'])
            ->where('user_id', $user->id)
            ->orderByDesc('date')
            ->orderByDesc('start_time')
            ->get();

        $asPhotographer = collect();

        if ($user->role === UserRoles::Photographer && $user->photographer) {
            $asPhotographer = Booking::query()
                ->with(['hall', 'user', 'photographer.user'])
                ->where('photographer_id', $user->photographer->id)
                ->orderByDesc('date')
                ->orderByDesc('start_time')
                ->get();
        }

        return view('pages.profile.bookings.index', compact('asClient', 'asPhotographer'));
    }

    public function showBooking(Booking $booking): View
    {
        $user = Auth::user();
        $this->authorizeBookingAccess($booking, $user);

        $booking->load(['hall', 'user', 'photographer.user']);

        $isPhotographer = $user->role === UserRoles::Photographer
            && $user->photographer
            && (int) $booking->photographer_id === (int) $user->photographer->id;

        return view('pages.profile.bookings.show', compact('booking', 'isPhotographer'));
    }

    public function portfolio(): View
    {
        $user = Auth::user();

        abort_unless($user->role === UserRoles::Photographer, 403);

        $user->load('photographer');

        if (!$user->photographer) {
            $user->photographer()->firstOrCreate(
                ['user_id' => $user->id],
                ['about' => null, 'experience' => 0, 'price' => 0]
            );
            $user->load('photographer');
        }

        return view('pages.profile.portfolio', compact('user'));
    }

    private function authorizeBookingAccess(Booking $booking, $user): void
    {
        $isClient = (int) $booking->user_id === (int) $user->id;
        $isPhotographer = $user->role === UserRoles::Photographer
            && $user->photographer
            && (int) $booking->photographer_id === (int) $user->photographer->id;
        $isAdmin = $user->role === UserRoles::Admin;

        abort_unless($isClient || $isPhotographer || $isAdmin, 403);
    }
    public function edit(Album $album): View
    {
        abort_unless(
            auth()->user()->photographer?->id === $album->photographer_id,
            403
        );

        return view('pages.profile.albums.edit', compact('album'));
    }
}
