@extends('layouts.app')

@section('title', 'Data Prodi')

@section('content')
    <div class="content-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h1 class="h4 mb-0">Data Prodi</h1>
            <a href="{{ route('prodi.create') }}" class="btn btn-primary btn-sm">+ Tambah Prodi</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>ID Prodi</th>
                    <th>Nama Prodi</th>
                    <th>Jurusan</th>
                    <th>Total Mahasiswa</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($prodis as $prodi)
                    <tr>
                        <td>{{ $prodis->firstItem() + $loop->index }}</td>
                        <td>{{ $prodi->id_prodi }}</td>
                        <td>{{ $prodi->nama_prodi }}</td>
                        <td>{{ $prodi->jurusan?->nama_jurusan }}</td>
                        <td>{{ $prodi->mahasiswas_count }}</td>
                        <td class="mobile-stack">
                            <a href="{{ route('prodi.edit', $prodi) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('prodi.destroy', $prodi) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Belum ada data prodi.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $prodis->links() }}
    </div>
@endsection
