@extends('layouts.app')

@section('title', 'Tambah User Login')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Tambah User Login</h1>

        <form action="{{ route('user-login.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-12 col-md-6">
                <label class="form-label">User ID</label>
                <input type="text" name="userid" class="form-control" value="{{ old('userid') }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama') }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Password</label>
                <input type="password" name="passw" class="form-control" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="passw_confirmation" class="form-control" required>
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Simpan</button>
                <a href="{{ route('user-login.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
