<?php

namespace App\Http\Controllers;

use App\Models\Photographer;
use App\Models\User;
use App\UserRoles;
use Illuminate\Http\Request;

class PhotographerController extends Controller
{
    public function index() {
        $photographers = User::all()->where('role', UserRoles::Photographer);
        return view('pages.photographers.index', compact('photographers'));
    }

    public function show(User $photographer) {
        $photographer->load('albums')->load('bookings');
        return view('pages.photographers.show', compact('photographer'));
    }
}
