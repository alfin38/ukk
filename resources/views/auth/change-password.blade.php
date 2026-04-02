@extends('layouts.app')

@section('title', 'Ubah Password')

@section('content')
    <div class="content-card p-4">
        <h1 class="h4 mb-3">Ubah Password</h1>
        <form action="{{ route('password.update') }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-12 col-md-6">
                <label class="form-label">Password Lama</label>
                <input type="password" name="old_passw" class="form-control" required>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Password Baru</label>
                <input type="password" name="new_passw" class="form-control" required>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Konfirmasi Password Baru</label>
                <input type="password" name="new_passw_confirmation" class="form-control" required>
            </div>

            <div class="col-12">
                <button class="btn btn-primary" type="submit">Simpan Password Baru</button>
            </div>
        </form>
    </div>
@endsection
