@extends('layouts.app')

@section('title', 'Edit User Login')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Edit User Login</h1>

        <form action="{{ route('user-login.update', $user) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-12 col-md-6">
                <label class="form-label">User ID</label>
                <input type="text" name="userid" class="form-control" value="{{ old('userid', $user->userid) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Nama</label>
                <input type="text" name="nama" class="form-control" value="{{ old('nama', $user->nama) }}" required>
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Password Baru (opsional)</label>
                <input type="password" name="passw" class="form-control">
            </div>
            <div class="col-12 col-md-6">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="passw_confirmation" class="form-control">
            </div>
            <div class="col-12">
                <button class="btn btn-primary" type="submit">Update</button>
                <a href="{{ route('user-login.index') }}" class="btn btn-secondary">Kembali</a>
            </div>
        </form>
    </div>
@endsection
