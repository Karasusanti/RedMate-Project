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
    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'min:4', 'max:100', 'alpha_dash', 'unique:ms_users,username'],
            'email' => ['required', 'email', 'max:150', 'unique:ms_users,email'],
            'grade_class' => ['nullable', 'string', 'max:50'],
            'password' => ['required', 'string', 'min:8', 'max:32', 'confirmed'],
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => 'murid',
            'grade_class' => $validated['grade_class'] ?? null,
            'is_active' => true,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard')->with('success', 'Pendaftaran berhasil. Selamat bergabung di RedMate.');
    }

    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $identifier = trim($validated['email']);
        $field = filter_var($identifier, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $user = User::where($field, $identifier)->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()->withErrors([
                'email' => 'Email/username atau kata sandi tidak cocok.',
            ])->onlyInput('email');
        }

        if (! $user->is_active) {
            return back()->withErrors([
                'email' => 'Akun Anda sedang dinonaktifkan. Hubungi pelatih PMR.',
            ])->onlyInput('email');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        return match ($user->role) {
            'pelatih' => redirect()->route('coach.dashboard')->with('success', 'Berhasil masuk sebagai Pelatih.'),
            'murid' => redirect()->route('student.dashboard')->with('success', 'Berhasil masuk sebagai Anggota PMR.'),
            default => redirect()->route('materials.index')->with('success', 'Berhasil masuk sebagai Tamu (mode baca).'),
        };
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda telah keluar dari RedMate.');
    }
}
