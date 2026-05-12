<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(['username' => 'admin'], [
            'first_name' => 'System',
            'last_name' => 'Admin',
            'email' => 'admin@hinunangan.local',
            'role' => 'admin',
            'password' => Hash::make('admin12345'),
        ]);

        User::factory(8)->create();
    }
}
