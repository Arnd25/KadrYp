<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\View\View;

class AlbumController extends Controller
{
    public function showAlbum(Album $album): View
    {
        $album->load('photographer.user');

        return view('pages.album', compact('album'));
    }

    public function create()
    {
        return view('pages.profile.albums.create');
    }
}
