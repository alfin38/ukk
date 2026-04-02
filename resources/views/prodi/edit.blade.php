@extends('layouts.app')

@section('title', 'Edit Prodi')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Edit Prodi</h1>

        <form action="{{ route('prodi.update', $prodi) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-12 col-md-8">
                <label class="form-label">Nama Prodi</label>
                <input type="text" name="nama_prodi" class="form-control" value="{{ old('nama_prodi', $prodi->nama_prodi) }}" required>
            </div>
            <div class="col-12 col-md-8">
                <label class="form-label">Jurusan</label>
                <select name="id_jurusan" class="form-select" required>
                    <option value="">-- Pilih Jurusan --</option>
                    @foreach($jurusans as $jurusan)
                        <option value="{{ $jurusan->id_jurusan }}" @selected(old('id_jurusan', $prodi->id_jurusan) == $jurusan->id_jurusan)>
                            {{ $jurusan->nama_jurusan }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Update</button>
                <a href="{{ route('prodi.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
