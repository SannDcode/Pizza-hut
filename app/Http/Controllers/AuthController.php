<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if (Auth::guard('staff')->check()) {
            return redirect()->route('backend.beranda');
        }
        if (! $request->routeIs('backend.login') && Auth::guard('web')->check()) {
            return redirect()->route('menu.index');
        }

        return view('frontend.auth.login', [
            'judul' => $request->routeIs('backend.login')
                ? 'Masuk Panel Admin - Pizza Hut'
                : 'Masuk / Daftar - Pizza Hut',
            'mode' => 'login',
        ]);
    }

    public function showRegister()
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('menu.index');
        }

        return view('frontend.auth.login', [
            'judul' => 'Daftar Akun - Pizza Hut',
            'mode' => 'register',
        ]);
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::guard('web')->attempt($credentials)) {
            $request->session()->regenerate();

            return redirect()->intended(route('menu.index'))
                ->with('success', 'Berhasil masuk sebagai pelanggan.');
        }

        if (Auth::guard('staff')->attempt($credentials)) {
            $staff = Auth::guard('staff')->user();
            if (! $staff->canAccessAdmin()) {
                Auth::guard('staff')->logout();

                return back()
                    ->withInput($request->only('email'))
                    ->with('error', 'Akun staff ini tidak memiliki hak akses panel admin.');
            }

            $request->session()->regenerate();

            return redirect()->intended(route('backend.beranda'))
                ->with('success', 'Berhasil masuk ke panel administrator.');
        }

        return back()
            ->withInput($request->only('email'))
            ->with('error', 'Email atau password tidak sesuai.');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'firstName' => ['required', 'string', 'max:255'],
            'lastName' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'contact' => ['required', 'string', 'min:10', 'max:15'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        User::create([
            'firstName' => $validated['firstName'],
            'lastName' => $validated['lastName'],
            'email' => $validated['email'],
            'contact' => $validated['contact'],
            'password' => Hash::make($validated['password']),
            'profile_image' => 'default.jpg',
        ]);

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Silakan masuk dengan akun Anda.');
    }

    public function logout(Request $request)
    {
        Auth::guard('web')->logout();
        if (! Auth::guard('staff')->check()) {
            $request->session()->invalidate();
        }
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar.');
    }

    public function logoutBackend(Request $request)
    {
        Auth::guard('staff')->logout();
        if (! Auth::guard('web')->check()) {
            $request->session()->invalidate();
        }
        $request->session()->regenerateToken();

        return redirect()->route('backend.login')->with('success', 'Anda telah keluar dari panel admin.');
    }
}
