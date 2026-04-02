@extends('layouts.app')

@section('title', 'Data Mahasiswa')

@section('content')
    <div class="content-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h1 class="h4 mb-0">Data Mahasiswa</h1>
            <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">+ Tambah Mahasiswa</a>
        </div>

        <form method="GET" action="{{ route('mahasiswa.index') }}" class="row g-2 mb-3">
            <div class="col-12 col-md-6">
                <input type="text" name="q" class="form-control" value="{{ $keyword }}" placeholder="Cari NIM, nama, atau email...">
            </div>
            <div class="col-auto">
                <button class="btn btn-outline-primary" type="submit">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Kelamin</th>
                    <th>Jurusan / Prodi</th>
                    <th>No HP</th>
                    <th>Email</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($mahasiswas as $mahasiswa)
                    <tr>
                        <td>{{ $mahasiswas->firstItem() + $loop->index }}</td>
                        <td>{{ $mahasiswa->nim }}</td>
                        <td>{{ $mahasiswa->nama }}</td>
                        <td>{{ $mahasiswa->kelamin }}</td>
                        <td>
                            {{ $mahasiswa->prodi?->jurusan?->nama_jurusan }}<br>
                            <small class="text-secondary">{{ $mahasiswa->prodi?->nama_prodi }}</small>
                        </td>
                        <td>{{ $mahasiswa->no_hp }}</td>
                        <td>{{ $mahasiswa->email }}</td>
                        <td class="mobile-stack">
                            <a href="{{ route('mahasiswa.show', $mahasiswa) }}" class="btn btn-info btn-sm text-white">Detail</a>
                            <a href="{{ route('mahasiswa.edit', $mahasiswa) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('mahasiswa.destroy', $mahasiswa) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center">Belum ada data mahasiswa.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $mahasiswas->links() }}
    </div>
@endsection
