<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProdiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(): View
    {
        return view('prodi.index', [
            'prodis' => Prodi::query()
                ->with(['jurusan'])
                ->withCount('mahasiswas')
                ->orderBy('id_prodi')
                ->paginate(10),
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('prodi.create', [
            'jurusans' => Jurusan::query()->orderBy('nama_jurusan')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_prodi' => ['required', 'string', 'max:100', 'unique:prodis,nama_prodi'],
            'id_jurusan' => ['required', 'exists:jurusans,id_jurusan'],
        ]);

        Prodi::query()->create($validated);

        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil ditambahkan.');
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
    public function edit(Prodi $prodi): View
    {
        return view('prodi.edit', [
            'prodi' => $prodi,
            'jurusans' => Jurusan::query()->orderBy('nama_jurusan')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Prodi $prodi): RedirectResponse
    {
        $validated = $request->validate([
            'nama_prodi' => [
                'required',
                'string',
                'max:100',
                Rule::unique('prodis', 'nama_prodi')->ignore($prodi->id_prodi, 'id_prodi'),
            ],
            'id_jurusan' => ['required', 'exists:jurusans,id_jurusan'],
        ]);

        $prodi->update($validated);

        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Prodi $prodi): RedirectResponse
    {
        if ($prodi->mahasiswas()->exists()) {
            return back()->withErrors([
                'delete' => 'Prodi tidak bisa dihapus karena masih dipakai data mahasiswa.',
            ]);
        }

        $prodi->delete();

        return redirect()->route('prodi.index')->with('success', 'Data prodi berhasil dihapus.');
    }
}
