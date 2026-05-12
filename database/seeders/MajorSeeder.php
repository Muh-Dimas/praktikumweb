<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MajorsSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('majors')->insert([
            [
                'name' => 'S1 Teknik Informatika',
                'code' => '001',
                'description' => 'Prodi yang mempelajari ilmu tentang Teknik Informatika',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'S1 Sistem Informasi',
                'code' => '002',
                'description' => 'Prodi yang mempelajari ilmu tentang Sistem Informasi',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}