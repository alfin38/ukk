@extends('layouts.app')

@section('title', 'Tambah Jurusan')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Tambah Jurusan</h1>

        <form action="{{ route('jurusan.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-12 col-md-8">
                <label class="form-label">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan') }}" required>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
