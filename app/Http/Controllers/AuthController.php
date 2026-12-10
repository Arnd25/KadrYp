<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function logout(request $request)
    {
        Auth::logout();
        return redirect('/');
    }
}
