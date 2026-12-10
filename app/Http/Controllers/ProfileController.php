<?php

namespace App\Http\Controllers;

use App\Models\Album;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
    public function home() {
        if (Auth::check()) {
            $user = Auth::user();
            return view('pages.profile.home', compact('user'));
        }
        else {
            return view('pages.auth');
        }
    }
    public function AlbumsView() {
        Auth::user();
        $albums = Album::query()->where('user_id', Auth::id())->get();
        return view('pages.profile.albums.index', compact('albums'));
    }

    public function createAlbum()
    {
        return view('pages.profile.albums.create');
    }
}
