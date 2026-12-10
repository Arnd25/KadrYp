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
            return view('profile.home', compact('user'));
        }
        else {
            return view('pages.home');
        }
    }
    public function AlbumsView() {
        Auth::user();
        $albums = Album::query()->where('user_id', Auth::id())->get();
        return view('profile.alboms', compact('albums'));
    }
}
