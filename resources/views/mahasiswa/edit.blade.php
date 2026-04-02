@extends('layouts.app')

@section('title', 'Edit Mahasiswa')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Edit Mahasiswa</h1>

        <form action="{{ route('mahasiswa.update', $mahasiswa) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')
            <div class="col-12 col-md-4">
                <label class="form-label">NIM</label>
                <input type="text" name="nim" class="form-control" value="{{ old('nim', $mahasiswa->nim) }}" required>
            </div>
            <div class="col-12 col-md-8">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $mahasiswa->nama) }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Tanggal Lahir</label>
                <input type="date" name="tgl_lahir" class="form-control" value="{{ old('tgl_lahir', $mahasiswa->tgl_lahir) }}" required>
            </div>
            <div class="col-12 col-md-8">
                <label class="form-label">Alamat</label>
                <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $mahasiswa->alamat) }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Agama</label>
                <input type="text" name="agama" class="form-control" value="{{ old('agama', $mahasiswa->agama) }}" required>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">Kelamin</label>
                <select name="kelamin" class="form-select" required>
                    <option value="L" @selected(old('kelamin', $mahasiswa->kelamin) === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('kelamin', $mahasiswa->kelamin) === 'P')>Perempuan</option>
                </select>
            </div>
            <div class="col-12 col-md-4">
                <label class="form-label">No HP</label>
                <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $mahasiswa->no_hp) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', $mahasiswa->email) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Prodi</label>
                <select name="id_prodi" class="form-select" required>
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->id_prodi }}" @selected(old('id_prodi', $mahasiswa->id_prodi) == $prodi->id_prodi)>
                            {{ $prodi->nama_prodi }} ({{ $prodi->jurusan?->nama_jurusan }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Update</button>
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
