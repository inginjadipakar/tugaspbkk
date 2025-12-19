<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MataKuliahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $matkul = [
            ['nama_matkul' => 'Pemrograman Berbasis Objek', 'sks' => 3, 'jam' => 6, 'semester' => 'Genap'],
            ['nama_matkul' => 'Pemrograman Web Lanjut', 'sks' => 3, 'jam' => 6, 'semester' => 'Genap'],
            ['nama_matkul' => 'Basis Data Lanjut', 'sks' => 3, 'jam' => 4, 'semester' => 'Genap'],
            ['nama_matkul' => 'Praktikum Basis Data Lanjut', 'sks' => 3, 'jam' => 6, 'semester' => 'Genap'],
        ];

        DB::table('mata_kuliahs')->insert($matkul);
    }
}
