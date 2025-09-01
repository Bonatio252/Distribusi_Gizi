<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin user
        DB::table('users')->insert([
            'name' => 'Administrator',
            'username' => 'admin',
            'role' => 'admin',
            'password' => Hash::make('password123'),
            'remember_token' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Kurir users
        $kurirData = [
            [
                'name' => 'Budi Santoso',
                'username' => 'kurir01',
                'role' => 'kurir',
                'password' => Hash::make('kurir123'),
            ],
            [
                'name' => 'Sari Wulandari', 
                'username' => 'kurir02',
                'role' => 'kurir',
                'password' => Hash::make('kurir123'),
            ],
            [
                'name' => 'Ahmad Rizki',
                'username' => 'kurir03', 
                'role' => 'kurir',
                'password' => Hash::make('kurir123'),
            ],
        ];

        foreach ($kurirData as $kurir) {
            DB::table('users')->insert([
                'name' => $kurir['name'],
                'username' => $kurir['username'],
                'role' => $kurir['role'],
                'password' => $kurir['password'],
                'remember_token' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
