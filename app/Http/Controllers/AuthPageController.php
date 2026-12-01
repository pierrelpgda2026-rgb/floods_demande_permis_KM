<?php

namespace App\Http\Controllers;

class AuthPageController extends Controller
{
    public function registerForm()
    {
        return view('auth.register');
    }

    public function loginForm()
    {
        return view('auth.login');
    }
}