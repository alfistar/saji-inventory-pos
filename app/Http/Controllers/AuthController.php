<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->to($this->redirectPathForRole(Auth::user()?->role));
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Email atau password tidak sesuai.',
                ]);
        }

        $request->session()->regenerate();

        $role = $request->user()?->role;

        return redirect()->intended($this->redirectPathForRole($role));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function redirectPathForRole(?string $role): string
    {
        return match ($role) {
            User::ROLE_KASIR => route('sales.create'),
            User::ROLE_STAFF_KITCHEN => route('damages.index'),
            User::ROLE_SUPERVISOR, User::ROLE_OWNER => route('dashboard'),
            default => route('login'),
        };
    }
}