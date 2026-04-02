@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Tambah Mahasiswa</h1>

        <form action="{{ route('mahasiswa.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-12 col-md-4">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" value="{{ old('nim') }}" required>
            </div>
            <div class="col-12 col-md-8">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" value="{{ old('tgl_lahir') }}" required>
            </div>
            <div class="col-12 col-md-8">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ old('alamat') }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Agama</label>
                <input type="text" name="agama" class="form-control" value="{{ old('agama') }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Kelamin</label>
                <select name="kelamin" class="form-select" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" @selected(old('kelamin') === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('kelamin') === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Prodi</label>
                <select name="id_prodi" class="form-select" required>
                    <option value="">-- Pilih Prodi --</option>
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->id_prodi }}" @selected(old('id_prodi') == $prodi->id_prodi)>
                            {{ $prodi->nama_prodi }} ({{ $prodi->jurusan?->nama_jurusan }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
