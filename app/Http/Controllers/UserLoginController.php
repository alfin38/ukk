<?php

namespace App\Http\Controllers;

use App\Models\UserLogin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserLoginController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('user-login.index', [
            'users' => UserLogin::query()->orderBy('userid')->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('user-login.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'userid' => ['required', 'string', 'max:30', 'unique:user_logins,userid'],
            'nama' => ['required', 'string', 'max:50'],
            'passw' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        UserLogin::query()->create([
            'userid' => $validated['userid'],
            'nama' => $validated['nama'],
            'passw' => Hash::make($validated['passw']),
        ]);

        return redirect()->route('user-login.index')->with('success', 'User login berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(UserLogin $user_login): View
    {
        return view('user-login.edit', ['user' => $user_login]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, UserLogin $user_login): RedirectResponse
    {
        $oldUserId = $user_login->userid;

        $validated = $request->validate([
            'userid' => [
                'required',
                'string',
                'max:30',
                Rule::unique('user_logins', 'userid')->ignore($oldUserId, 'userid'),
            ],
            'nama' => ['required', 'string', 'max:50'],
            'passw' => ['nullable', 'string', 'min:6', 'confirmed'],
        ]);

        $payload = [
            'userid' => $validated['userid'],
            'nama' => $validated['nama'],
        ];

        if (! empty($validated['passw'])) {
            $payload['passw'] = Hash::make($validated['passw']);
        }

        $user_login->update($payload);

        if ($request->session()->get('auth_userid') === $oldUserId) {
            $request->session()->put('auth_userid', $payload['userid']);
            $request->session()->put('auth_nama', $payload['nama']);
        }

        return redirect()->route('user-login.index')->with('success', 'User login berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, UserLogin $user_login): RedirectResponse
    {
        if ($request->session()->get('auth_userid') === $user_login->userid) {
            return back()->withErrors(['delete' => 'Akun yang sedang login tidak bisa dihapus.']);
        }

        if (UserLogin::query()->count() <= 1) {
            return back()->withErrors(['delete' => 'Minimal harus ada 1 user login.']);
        }

        $user_login->delete();

        return redirect()->route('user-login.index')->with('success', 'User login berhasil dihapus.');
    }
}
