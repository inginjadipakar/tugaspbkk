<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $kelas = [
            ['nama_kelas' => 'TI 2A'],
            ['nama_kelas' => 'TI 2B'],
            ['nama_kelas' => 'TI 2C'],
            ['nama_kelas' => 'TI 2D'],
        ];

        DB::table('kelas')->insert($kelas);
    }
}
