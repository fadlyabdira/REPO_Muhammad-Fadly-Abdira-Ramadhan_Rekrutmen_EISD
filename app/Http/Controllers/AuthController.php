<?php

namespace App\Http\Controllers;

use App\Models\ProviderProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'role' => ['required', 'in:customer,provider'],
        ]);

        $user = User::create($validated);

        if ($user->role === 'provider') {
            ProviderProfile::create([
                'provider_id' => $user->id,
                'status_verifikasi' => 'pending',
            ]);
        }

        Auth::login($user);

        $request->session()->regenerate();

        return redirect('/')->with(
            'success',
            'Registrasi berhasil. Selamat datang di LocalSkill!'
        );
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $redirect = match (Auth::user()->role) {
                'admin' => '/admin/dashboard',
                'provider' => '/provider/dashboard',
                'customer' => '/customer/dashboard',
            };

            return redirect($redirect)->with(
                'success',
                'Login berhasil. Selamat datang kembali!'
            );
        }

        return back()->withErrors([
            'email' => 'Email atau password yang kamu masukkan salah.',
        ])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with(
            'success',
            'Kamu berhasil logout.'
        );
    }
}