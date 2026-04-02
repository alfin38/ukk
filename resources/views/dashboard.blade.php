@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <style>
        .stat-card {
            border: 0;
            color: #27485c;
            border-radius: 16px;
            box-shadow: 0 10px 18px rgba(10, 44, 70, 0.1);
            transition: transform .2s ease, box-shadow .2s ease;
        }

        .stat-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 14px 24px rgba(10, 44, 70, 0.14);
        }

        .stat-jurusan {
            background: linear-gradient(135deg, #b9e6f1, #8fd2e3);
        }

        .stat-prodi {
            background: linear-gradient(135deg, #bfeedd, #90ddb7);
        }

        .stat-mahasiswa {
            background: linear-gradient(135deg, #ffe7c4, #ffd392);
        }

        .stat-user {
            background: linear-gradient(135deg, #e3d0fb, #c8a9f4);
        }

        .stat-label {
            color: rgba(39, 72, 92, 0.85);
            font-size: .85rem;
            margin-bottom: 6px;
        }
    </style>

    <div class="content-card p-4 mb-4">
        <h1 class="h4 mb-2">Dashboard Akademik</h1>
        <p class="text-secondary mb-0">
            Selamat datang, <strong>{{ $userNama }}</strong>
        </p>
    </div>

    <div class="row g-3">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card stat-jurusan p-3">
                <div class="stat-label">Total Jurusan</div>
                <div class="fs-3 fw-bold">{{ $totalJurusan }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card stat-prodi p-3">
                <div class="stat-label">Total Prodi</div>
                <div class="fs-3 fw-bold">{{ $totalProdi }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card stat-mahasiswa p-3">
                <div class="stat-label">Total Mahasiswa</div>
                <div class="fs-3 fw-bold">{{ $totalMahasiswa }}</div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="stat-card stat-user p-3">
                <div class="stat-label">Total User Login</div>
                <div class="fs-3 fw-bold">{{ $totalUserLogin }}</div>
            </div>
        </div>
    </div>
@endsection
