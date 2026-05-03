<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@admin.admin',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'phone' => '0000000000',
            'address' => 'Admin Office',
            'birth_date' => '1990-01-01',
        ]);
    }
}