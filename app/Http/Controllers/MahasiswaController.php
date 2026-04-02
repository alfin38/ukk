<?php

namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Prodi;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MahasiswaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->query('q', ''));

        $mahasiswas = Mahasiswa::query()
            ->with(['prodi.jurusan'])
            ->when($keyword !== '', function ($query) use ($keyword) {
                $query->where(function ($subQuery) use ($keyword) {
                    $subQuery->where('nim', 'like', "%{$keyword}%")
                        ->orWhere('nama', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->orderBy('nim')
            ->paginate(10)
            ->withQueryString();

        return view('mahasiswa.index', compact('mahasiswas', 'keyword'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('mahasiswa.create', [
            'prodis' => Prodi::query()->with('jurusan')->orderBy('nama_prodi')->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:12', 'unique:mahasiswas,nim'],
            'nama' => ['required', 'string', 'max:100'],
            'tgl_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:150'],
            'agama' => ['required', 'string', 'max:20'],
            'kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp' => ['required', 'string', 'max:15'],
            'email' => ['required', 'email', 'max:100', 'unique:mahasiswas,email'],
            'id_prodi' => ['required', 'exists:prodis,id_prodi'],
        ]);

        Mahasiswa::query()->create($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Mahasiswa $mahasiswa): View
    {
        $mahasiswa->load(['prodi.jurusan']);

        return view('mahasiswa.show', compact('mahasiswa'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Mahasiswa $mahasiswa): View
    {
        return view('mahasiswa.edit', [
            'mahasiswa' => $mahasiswa,
            'prodis' => Prodi::query()->with('jurusan')->orderBy('nama_prodi')->get(),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Mahasiswa $mahasiswa): RedirectResponse
    {
        $validated = $request->validate([
            'nim' => [
                'required',
                'string',
                'max:12',
                Rule::unique('mahasiswas', 'nim')->ignore($mahasiswa->nim, 'nim'),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'tgl_lahir' => ['required', 'date'],
            'alamat' => ['required', 'string', 'max:150'],
            'agama' => ['required', 'string', 'max:20'],
            'kelamin' => ['required', Rule::in(['L', 'P'])],
            'no_hp' => ['required', 'string', 'max:15'],
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('mahasiswas', 'email')->ignore($mahasiswa->nim, 'nim'),
            ],
            'id_prodi' => ['required', 'exists:prodis,id_prodi'],
        ]);

        $mahasiswa->update($validated);

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Mahasiswa $mahasiswa): RedirectResponse
    {
        $mahasiswa->delete();

        return redirect()->route('mahasiswa.index')->with('success', 'Data mahasiswa berhasil dihapus.');
    }
}
