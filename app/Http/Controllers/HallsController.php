<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\hall;
use Illuminate\Http\Request;

class HallsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $halls = Hall::all();
        return view('pages.halls.index', compact('halls'));
    }

    /**
     * Show the form for creating a new resource.
     */

    public function show(hall $hall)
    {
        return view('pages.halls.show', compact('hall'));
    }

}
