<?php

namespace App\Controllers;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login', [
            'title' => 'Login - BeepMart'
        ]);
    }

    public function register()
    {
        return view('auth/register', [
            'title' => 'Register - BeepMart'
        ]);
    }
}