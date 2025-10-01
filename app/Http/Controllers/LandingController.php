<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LandingController extends Controller
{
    /**
     * Display the landing page.
     */
    public function index()
    {
        return view('landing');
    }

    /**
     * Show the login form for specific role.
     */
    public function showLoginForm($role)
    {
        if (!in_array($role, ['admin', 'petugas', 'anggota'])) {
            abort(404);
        }

        return view('auth.login', compact('role'));
    }

    /**
     * Show the register form for anggota.
     */
    public function showRegisterForm()
    {
        return view('auth.register');
    }
}
