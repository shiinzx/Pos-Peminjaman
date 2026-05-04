<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function loginForm()
    {
        return view('auth.login');
    }

    public function login(Request $r)
    {
        if (Auth::attempt($r->only('email','password'))) {
            return redirect('/');
        }

        return back()->with('error','Login gagal');
    }

    public function logout()
    {
        Auth::logout();
        return redirect('/login');
    }
}