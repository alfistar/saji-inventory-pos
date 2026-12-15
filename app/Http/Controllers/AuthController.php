<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validated =$request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $username = trim($validated['username']);
        $user = User::where('username',$username)->first();

        if (!$user || !Hash::check($validated['password'],$user->password)) {
            return back()
                ->withErrors(['username' => 'Username atau password tidak sesuai.'])
                ->onlyInput('username');
        }

        if (!$user->is_active) {
            return back()
                ->withErrors(['username' => 'Akun ini sedang nonaktif. Hubungi Supervisor.'])
                ->onlyInput('username');
        }

        Auth::login($user);$request->session()->regenerate();

        $defaultRoute = match ($user->role) {
            User::ROLE_KASIR => 'sales.create',
            User::ROLE_STAFF_KITCHEN => 'damages.index',
            default => 'dashboard',
        };

        return redirect()->intended(route($defaultRoute));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();$request->session()->regenerateToken();

        return redirect()->route('login');
    }
}