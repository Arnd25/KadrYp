<?php

namespace App\Http\Controllers;

use App\Models\Album;
use Illuminate\Http\Request;

class AlbumController extends Controller
{
    public function showAlbum(Album $album) {
        $album->load('user');
        return view('pages.album', compact('album'));
    }

    public function create()
    {
        return view('pages.profile.albums.create');
    }
}
