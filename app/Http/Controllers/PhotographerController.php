<?php

namespace App\Http\Controllers;

use App\Models\Photographer;
use Illuminate\View\View;

class PhotographerController extends Controller
{
    public function index(): View
    {
        $photographers = Photographer::query()
            ->with('user')
            ->orderBy('id')
            ->get();

        return view('pages.photographers.index', compact('photographers'));
    }

    public function show(Photographer $photographer): View
    {
        $photographer->load(['user', 'albums', 'bookings']);

        return view('pages.photographers.show', compact('photographer'));
    }
}
