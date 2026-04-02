@extends('layouts.app')

@section('title', 'Edit Jurusan')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Edit Jurusan</h1>

        <form action="{{ route('jurusan.update', $jurusan) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-12 col-md-8">
                <label class="form-label">Nama Jurusan</label>
                <input type="text" name="nama_jurusan" class="form-control" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Update</button>
                <a href="{{ route('jurusan.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
