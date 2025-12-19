<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mahasiswa;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\MahasiswaDetail;

class MahasiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ensure we have some Kelas and MataKuliah data
        $kelas = Kelas::where('nama_kelas', 'TI 2A')->first();
        if (!$kelas) {
             $kelas = Kelas::create(['nama_kelas' => 'TI 2A']);
        }
        $matkuls = MataKuliah::all();
        
        $mhs1 = Mahasiswa::create([
            'nim' => '2341760001',
            'nama' => 'Aditya Eka Pradana',
            'jurusan' => 'Teknologi Informasi',
            'tahun_angkatan' => '2023',
            'kelas_id' => $kelas->id,
        ]);

        // One to One
        MahasiswaDetail::create([
            'mahasiswa_id' => $mhs1->id,
            'alamat' => 'Jl. Kembang Turi No. 12',
            'no_hp' => '081234567890',
        ]);

        // Many to Many
        if($matkuls->count() > 0){
             $mhs1->mataKuliahs()->attach($matkuls->random(2)->pluck('id'), ['nilai' => 85]);
        }


        $mhs2 = Mahasiswa::create([
            'nim' => '2341760002',
            'nama' => 'Budi Santoso',
            'jurusan' => 'Teknologi Informasi',
            'tahun_angkatan' => '2023',
             'kelas_id' => $kelas->id,
        ]);
        
        MahasiswaDetail::create([
            'mahasiswa_id' => $mhs2->id,
            'alamat' => 'Jl. Semanggi Barat No. 5',
            'no_hp' => '081987654321',
        ]);
        
        if($matkuls->count() > 0){
             $mhs2->mataKuliahs()->attach($matkuls->random(2)->pluck('id'), ['nilai' => 90]);
        }
    }
}
