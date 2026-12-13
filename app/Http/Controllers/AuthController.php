<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function formMasuk()
    {
        return view('auth.masuk');
    }

    public function masuk(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // Admin hanya boleh masuk lewat /admin/login, agar verifikasi dua langkah (MFA) tidak terlewati.
        if (! Auth::attemptWhen($data, fn (User $user): bool => ! $user->isAdmin(), $request->boolean('ingat'))) {
            $user = Auth::getLastAttempted();
            $pesan = $user?->isAdmin() && Auth::getProvider()->validateCredentials($user, $data)
                ? 'Akun admin masuk lewat halaman /admin/login.'
                : 'Email atau kata sandi salah.';

            return back()->withErrors(['email' => $pesan])->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('menu.index'))->with('ok', 'Selamat datang, '.Auth::user()->name.'.');
    }

    public function formDaftar()
    {
        return view('auth.daftar');
    }

    public function daftar(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email'],
            'no_wa' => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s]{9,20}$/'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'no_wa.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
        ]);

        $user = User::create($data + ['role' => 'pelanggan']);
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->intended(route('menu.index'))->with('ok', 'Akun dibuat. Silakan pilih menu.');
    }

    public function keluar(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda');
    }
}
