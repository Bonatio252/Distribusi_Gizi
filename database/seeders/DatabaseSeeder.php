<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->command->info('🌱 Starting database seeding...');

        // 1. Seed Users first (required for authentication)
        $this->call([
            UserSeeder::class,
        ]);

        // 2. Seed basic master data
        $this->call([
            SekolahSeeder::class,
            Data3BSampleSeeder::class,  // Existing seeder
            DaftarMenuSeeder::class,
        ]);

        // 3. Seed distribusi data (depends on sekolah and data3b)
        $this->call([
            DistribusiSeeder::class,  // Existing seeder
        ]);

        // 4. Seed penerima MBG (depends on distribusi)
        $this->call([
            PenerimaMBGSeeder::class,
        ]);

        $this->command->info('✅ Database seeding completed successfully!');
        $this->command->info('📊 Summary:');
        $this->command->info('   - Users: ' . \App\Models\User::count());
        $this->command->info('   - Sekolah: ' . \App\Models\Sekolah::count());
        $this->command->info('   - Data 3B: ' . \App\Models\Data3B::count());
        $this->command->info('   - Menu: ' . \App\Models\DaftarMenu::count());
        $this->command->info('   - Distribusi: ' . \App\Models\Distribusi::count());
        $this->command->info('   - Penerima MBG: ' . \App\Models\PenerimaMBG::count());
    }
}
