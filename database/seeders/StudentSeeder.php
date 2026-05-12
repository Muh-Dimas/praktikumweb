<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('students')->insert([
            [
                'name' => 'Rut Naomi',
                'student_id_number' => 'F55123057',
                'email' => 'rut.naomi@example.com',
                'phone_number' => '081234567890',
                'birth_date' => '2004-12-22',
                'gender' => 'Female',
                'status' => 'Active',
                'major_id' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'John Doe',
                'student_id_number' => 'F55123058',
                'email' => 'john.doe@example.com',
                'phone_number' => '082345678901',
                'birth_date' => '2005-01-15',
                'gender' => 'Male',
                'status' => 'Active',
                'major_id' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}