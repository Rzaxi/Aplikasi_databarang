<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'administrator@example.com',
            'password' => Hash::make('123'),
            'role' => 'administrator',
        ]);

        User::create([
            'name' => 'Admin Gudang',
            'email' => 'admingudang@example.com',
            'password' => Hash::make('123'),
            'role' => 'admin_gudang',
        ]);

        User::create([
            'name' => 'Kepala Gudang',
            'email' => 'kepalagudang@example.com',
            'password' => Hash::make('123'),
            'role' => 'kepala_gudang',
        ]);
    }
}
