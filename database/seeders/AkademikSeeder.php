<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\UserLogin;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkademikSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $namaJurusan = [
            'Teknik Informatika',
            'Sistem Informasi',
            'Teknik Elektro',
            'Teknik Mesin',
            'Akuntansi',
            'Manajemen',
            'Bisnis Digital',
            'Desain Komunikasi Visual',
            'Keperawatan',
            'Pariwisata',
        ];

        foreach ($namaJurusan as $jurusan) {
            Jurusan::query()->create(['nama_jurusan' => $jurusan]);
        }

        $jurusans = Jurusan::query()->orderBy('id_jurusan')->get();

        foreach ($jurusans as $index => $jurusan) {
            Prodi::query()->create([
                'nama_prodi' => 'Prodi ' . ($index + 1) . ' - ' . $jurusan->nama_jurusan,
                'id_jurusan' => $jurusan->id_jurusan,
            ]);
        }

        $prodiIds = Prodi::query()->orderBy('id_prodi')->pluck('id_prodi')->all();

        for ($i = 1; $i <= 10; $i++) {
            Mahasiswa::query()->create([
                'nim' => '23010' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'nama' => 'Mahasiswa ' . $i,
                'tgl_lahir' => Carbon::create(2004, 1, 1)->addDays($i * 33)->toDateString(),
                'alamat' => 'Jl. Contoh No. ' . $i . ', Kota Makassar',
                'agama' => ['Islam', 'Kristen', 'Hindu', 'Budha'][($i - 1) % 4],
                'kelamin' => $i % 2 === 0 ? 'P' : 'L',
                'no_hp' => '081234560' . str_pad((string) $i, 2, '0', STR_PAD_LEFT),
                'email' => 'mahasiswa' . $i . '@kampus.local',
                'id_prodi' => $prodiIds[($i - 1) % count($prodiIds)],
            ]);
        }

        UserLogin::query()->create([
            'userid' => 'admin',
            'nama' => 'Administrator',
            'passw' => Hash::make('admin123'),
        ]);

        UserLogin::query()->create([
            'userid' => 'operator',
            'nama' => 'Operator Akademik',
            'passw' => Hash::make('operator123'),
        ]);
    }
}
