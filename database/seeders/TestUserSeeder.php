<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user if not exists
        if (!\App\Models\User::where('username', 'admin')->exists()) {
            \App\Models\User::create([
                'username' => 'admin',
                'password' => \Illuminate\Support\Facades\Hash::make('admin123')
            ]);
            
            $this->command->info('User admin berhasil dibuat dengan password: admin123');
        } else {
            $this->command->info('User admin sudah ada');
        }
    }
}
