<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersSeeder extends Seeder
{
    public function run()
    {
        // Admin developer
        User::create([
            'nama' => 'Super Admin Developer',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Admin penanggung jawab lab (Dr. Ponco Walipranoto)
        User::create([
            'nama' => 'Dr. Dra. Umi Rochayati, M.T.',
            'email' => 'umi@uny.ac.id',
            'password' => Hash::make('umi123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);
    }
}