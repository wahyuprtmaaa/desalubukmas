<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{

    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Desa',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('admin123'),
            'foto' => 'default_foto/02.gif',
            'alamat' => 'Jalan Desa No. 1',
            'telepon' => '081234567890',
            'status' => 1,
        ]);

        $admin->assignRole('admin');

        $kepalaDesa = User::create([
            'name' => 'Kepala Desa',
            'email' => 'kepaladesa@gmail.com',
            'password' => Hash::make('kades123'),
            'foto' => 'default_foto/01.gif',
            'alamat' => 'Jalan Desa No. 2',
            'telepon' => '081987654321',
            'status' => 1,
        ]);

        $kepalaDesa->assignRole('kepala desa');
    }
}
