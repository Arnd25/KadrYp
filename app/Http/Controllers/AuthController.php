<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function logout(request $request)
    {
        Auth::logout();
        return redirect('/');
    }

    public function View() {
        return view('pages.auth.auth');
    }
}
