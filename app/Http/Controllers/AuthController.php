<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email', 'max:30'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            $target = Auth::user()->role === 'operator'
                ? route('jadwal')
                : route('beranda');

            return redirect()->intended($target);
        }

        return back()->withErrors(['email' => 'Email atau password salah.'])->onlyInput('email');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'Nama_user' => ['required', 'string', 'max:30'],
            'email'     => ['required', 'email', 'max:30', 'unique:user,email'],
            'password'  => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'Nama_user' => $data['Nama_user'],
            'email'     => $data['email'],
            'password'  => $data['password'],
            'role'      => 'manager',
            'Id_tim'    => null,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('beranda')->with('success', 'Akun manajemen berhasil dibuat.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
