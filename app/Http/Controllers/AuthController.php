<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Membership;

class AuthController extends Controller
{

    /**
     * Handle login request.
     */
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,petugas,anggota'
        ]);

        $credentials = $request->only('email', 'password', 'role');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            
            // Redirect based on role
            switch ($user->role) {
                case 'admin':
                    return redirect()->route('admin.dashboard');
                case 'petugas':
                    return redirect()->route('petugas.dashboard');
                case 'anggota':
                    return redirect()->route('anggota.dashboard');
                default:
                    Auth::logout();
                    return back()->withErrors(['role' => 'Invalid role.']);
            }
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    /**
     * Handle register request for anggota.
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'anggota'
        ]);

        // Create membership
        Membership::create([
            'user_id' => $user->id,
            'valid_until' => now()->addYear(),
            'status' => 'active'
        ]);

        Auth::login($user);

        return redirect()->route('anggota.dashboard');
    }

    /**
     * Handle logout request.
     */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('landing');
    }
}
