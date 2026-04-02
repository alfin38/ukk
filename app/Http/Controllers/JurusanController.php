<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class JurusanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('jurusan.index', [
            'jurusans' => Jurusan::query()
                ->withCount('prodis')
                ->orderBy('id_jurusan')
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('jurusan.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jurusan' => ['required', 'string', 'max:100', 'unique:jurusans,nama_jurusan'],
        ]);

        Jurusan::query()->create($validated);

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil ditambahkan.');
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
    public function edit(Jurusan $jurusan): View
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jurusan $jurusan): RedirectResponse
    {
        $validated = $request->validate([
            'nama_jurusan' => [
                'required',
                'string',
                'max:100',
                Rule::unique('jurusans', 'nama_jurusan')->ignore($jurusan->id_jurusan, 'id_jurusan'),
            ],
        ]);

        $jurusan->update($validated);

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Jurusan $jurusan): RedirectResponse
    {
        if ($jurusan->prodis()->exists()) {
            return back()->withErrors([
                'delete' => 'Jurusan tidak bisa dihapus karena masih dipakai data prodi.',
            ]);
        }

        $jurusan->delete();

        return redirect()->route('jurusan.index')->with('success', 'Data jurusan berhasil dihapus.');
    }
}
