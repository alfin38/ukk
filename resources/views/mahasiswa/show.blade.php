@extends('layouts.app')

@section('title', 'Detail Mahasiswa')

@section('content')
    <div class="content-card p-4">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <h1 class="h4 mb-0">Detail Mahasiswa</h1>
            <div class="mobile-stack">
                <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary btn-sm">Kembali</a>
            </div>
        </div>

        <div class="table-responsive">
            <table class="table table-bordered">
                <tbody>
                <tr>
                    <th style="width: 220px;">NIM</th>
                    <td>{{ $mahasiswa->nim }}</td>
                </tr>
                <tr>
                    <th>Nama</th>
                    <td>{{ $mahasiswa->nama }}</td>
                </tr>
                <tr>
                    <th>Tanggal Lahir</th>
                    <td>{{ \Carbon\Carbon::parse($mahasiswa->tgl_lahir)->format('d-m-Y') }}</td>
                </tr>
                <tr>
                    <th>Alamat</th>
                    <td>{{ $mahasiswa->alamat }}</td>
                </tr>
                <tr>
                    <th>Agama</th>
                    <td>{{ $mahasiswa->agama }}</td>
                </tr>
                <tr>
                    <th>Jenis Kelamin</th>
                    <td>{{ $mahasiswa->kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
                </tr>
                <tr>
                    <th>No HP</th>
                    <td>{{ $mahasiswa->no_hp }}</td>
                </tr>
                <tr>
                    <th>Email</th>
                    <td>{{ $mahasiswa->email }}</td>
                </tr>
                <tr>
                    <th>Jurusan</th>
                    <td>{{ $mahasiswa->prodi?->jurusan?->nama_jurusan ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Prodi</th>
                    <td>{{ $mahasiswa->prodi?->nama_prodi ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Dibuat</th>
                    <td>{{ $mahasiswa->created_at?->format('d-m-Y H:i') }}</td>
                </tr>
                <tr>
                    <th>Terakhir Update</th>
                    <td>{{ $mahasiswa->updated_at?->format('d-m-Y H:i') }}</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
