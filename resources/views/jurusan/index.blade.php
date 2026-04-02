@extends('layouts.app')

@section('title', 'Data Jurusan')

@section('content')
    <div class="content-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h1 class="h4 mb-0">Data Jurusan</h1>
            <a href="{{ route('jurusan.create') }}" class="btn btn-primary btn-sm">+ Tambah Jurusan</a>
        </div>

        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>ID Jurusan</th>
                    <th>Nama Jurusan</th>
                    <th>Total Prodi</th>
                    <th>Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($jurusans as $jurusan)
                    <tr>
                        <td>{{ $jurusans->firstItem() + $loop->index }}</td>
                        <td>{{ $jurusan->id_jurusan }}</td>
                        <td>{{ $jurusan->nama_jurusan }}</td>
                        <td>{{ $jurusan->prodis_count }}</td>
                        <td class="mobile-stack">
                            <a href="{{ route('jurusan.edit', $jurusan) }}" class="btn btn-warning btn-sm">Edit</a>
                            <form action="{{ route('jurusan.destroy', $jurusan) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger btn-sm" type="submit" onclick="return confirm('Hapus data ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Belum ada data jurusan.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{ $jurusans->links() }}
    </div>
@endsection
