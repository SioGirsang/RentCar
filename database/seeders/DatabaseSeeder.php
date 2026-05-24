<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@rentcar.com'],
            [
                'name' => 'Admin Rental',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'nohp' => '081234567890',
                'alamat' => 'Jl. Admin No. 1',
                'no_identitas' => '3201010101010001',
            ]
        );

        User::updateOrCreate(
            ['email' => 'customer@rentcar.com'],
            [
                'name' => 'Sio',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'nohp' => '081298765432',
                'alamat' => 'Jl. Customer No. 2',
                'no_identitas' => '3201010101010002',
            ]
        );
    }
}
