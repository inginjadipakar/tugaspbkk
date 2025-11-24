<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mahasiswa::create([
            'nim' => '1234567890',
            'nama' => 'Budi Santoso',
            'jurusan' => 'Teknik Informatika',
            'tahun_angkatan' => '2023',
        ]);

        Mahasiswa::create([
            'nim' => '0987654321',
            'nama' => 'Siti Aminah',
            'jurusan' => 'Sistem Informasi',
            'tahun_angkatan' => '2022',
        ]);
    }
}
