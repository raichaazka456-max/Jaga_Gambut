<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }


    public function login(Request $request)
    {
        $cred = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'captcha' => 'required|captcha',
        ], [
            'captcha.required' => 'Captcha wajib diisi.',
            'captcha.captcha' => 'Kode captcha salah.',
        ]);

        unset($cred['captcha']);

        if (!Auth::attempt($cred, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'Email atau kata sandi salah.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        $user = $request->user();
        $intended = $request->session()->get('url.intended');
        $intendedPath = is_string($intended) ? (string) parse_url($intended, PHP_URL_PATH) : '';

        if ($user->isAdmin()) {
            if (str_starts_with($intendedPath, '/guru')) {
                $request->session()->forget('url.intended');
            }

            return redirect()->intended(route('admin.dashboard'));
        }

        if ($user->isGuru()) {
            if (str_starts_with($intendedPath, '/admin')) {
                $request->session()->forget('url.intended');
            }

            return redirect()->intended(route('guru.dashboard'));
        }

        if (str_starts_with($intendedPath, '/guru') || str_starts_with($intendedPath, '/admin')) {
            $request->session()->forget('url.intended');
        }

        return redirect()->intended(route('dashboard'));
    }


    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:60',
            'email' => 'required|email|max:120|unique:users,email',
            'kelas' => 'nullable|string|max:50',
            'password' => 'required|string|min:6|confirmed',
        ]);
        $kelas = trim((string) ($data['kelas'] ?? ''));
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => User::ROLE_SISWA,
            'kelas' => $kelas !== '' ? $kelas : null,
        ]);
        Auth::login($user);
        $request->session()->regenerate();
        return redirect()->route('dashboard');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }
}
