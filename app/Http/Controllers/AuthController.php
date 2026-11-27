<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

// Login and logout
class AuthController extends Controller
{
    // Shows the login page (or sends a logged in user to their own page)
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect($this->homePage(Auth::user()->role));
        }
        return view('login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect($this->homePage(Auth::user()->role));
        }

        return back()->withErrors(['email' => 'Wrong email or password.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }

    // Each role starts on a different page
    private function homePage($role)
    {
        if ($role === 'guard') {
            return '/guard';
        }
        if ($role === 'manager') {
            return '/manager';
        }
        return '/admin';
    }
}
