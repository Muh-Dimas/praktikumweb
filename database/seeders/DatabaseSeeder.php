<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create(attributes: [
            'name' => 'Muh Dimas',
            'email' => 'muhdimas@example.com',
            'password'=> 'dimas54321',
            'role' => 'admin',
        ]);
    }
}
