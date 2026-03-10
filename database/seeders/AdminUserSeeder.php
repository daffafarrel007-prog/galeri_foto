<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        if (!User::where('email','admin@local')->exists()) {
            User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@local',
                'password' => Hash::make('password'),
                'nama_lengkap' => 'Admin Lokal',
                'alamat' => 'Lokasi Admin',
                'is_admin' => true,
            ]);
        }
    }
}
