<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\UserLogin;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        return view('dashboard', [
            'totalJurusan' => Jurusan::query()->count(),
            'totalProdi' => Prodi::query()->count(),
            'totalMahasiswa' => Mahasiswa::query()->count(),
            'totalUserLogin' => UserLogin::query()->count(),
            'userNama' => $request->session()->get('auth_nama'),
        ]);
    }
}
