<?php

namespace App\Http\Controllers;

use App\Models\UserLogin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->has('auth_userid')) {
            return redirect()->route('dashboard');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'userid' => ['required', 'string', 'max:30'],
            'passw' => ['required', 'string', 'max:100'],
        ], [
            'userid.required' => 'User ID wajib diisi.',
            'passw.required' => 'Password wajib diisi.',
        ]);

        $user = UserLogin::query()->where('userid', $validated['userid'])->first();

        if (! $user || ! Hash::check($validated['passw'], $user->passw)) {
            return back()
                ->withErrors(['login' => 'User ID atau password salah.'])
                ->withInput($request->only('userid'));
        }

        $request->session()->regenerate();
        $request->session()->put('auth_userid', $user->userid);
        $request->session()->put('auth_nama', $user->nama);

        return redirect()->route('dashboard')->with('success', 'Login berhasil.');
    }

    public function showChangePassword(): View
    {
        return view('auth.change-password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'old_passw' => ['required', 'string'],
            'new_passw' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'old_passw.required' => 'Password lama wajib diisi.',
            'new_passw.required' => 'Password baru wajib diisi.',
            'new_passw.confirmed' => 'Konfirmasi password tidak sama.',
            'new_passw.min' => 'Password baru minimal 6 karakter.',
        ]);

        $user = UserLogin::query()->where('userid', $request->session()->get('auth_userid'))->first();

        if (! $user) {
            return redirect()->route('login')->withErrors(['login' => 'Sesi login tidak ditemukan.']);
        }

        if (! Hash::check($validated['old_passw'], $user->passw)) {
            return back()->withErrors(['old_passw' => 'Password lama tidak sesuai.']);
        }

        $user->update([
            'passw' => Hash::make($validated['new_passw']),
        ]);

        return back()->with('success', 'Password berhasil diubah.');
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'Anda berhasil logout.');
    }
}
