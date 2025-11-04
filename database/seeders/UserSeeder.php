<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'SLamet Herjunadi, AM.Kep.,',
            'nip' => '123456789',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Staff',
            'nip' => '123456789',
            'email' => 'staff@gmail.com',
            'password' => Hash::make('staff123'),
            'role' => 'staff',
        ]);
                User::create([
            'name' => 'Suhendra SKM',
            'nip' => '123456789',
            'email' => 'kepala@gmail.com',
            'password' => Hash::make('kepala123'),
            'role' => 'kepala',
        ]);
    }
}
