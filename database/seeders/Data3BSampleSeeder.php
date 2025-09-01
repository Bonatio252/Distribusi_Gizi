<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Data3BSampleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $sampleData = [
            [
                'sasaran' => 'Balita (0-2 tahun)',
                'kabupaten_kota' => 'Kota Bandung',
                'alamat_3b' => 'Jl. Soekarno Hatta No. 123, Kecamatan Batununggal, Kota Bandung',
                'jumlah_distribusi' => 150,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'sasaran' => 'Busui (Ibu Menyusui)',
                'kabupaten_kota' => 'Kabupaten Bandung',
                'alamat_3b' => 'Jl. Raya Cileunyi No. 456, Kecamatan Cileunyi, Kabupaten Bandung',
                'jumlah_distribusi' => 200,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'sasaran' => 'Bumil (Ibu Hamil)',
                'kabupaten_kota' => 'Kota Cimahi',
                'alamat_3b' => 'Jl. Baros Utara No. 789, Kecamatan Baros, Kota Cimahi',
                'jumlah_distribusi' => 100,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'sasaran' => 'Balita (2-5 tahun)',
                'kabupaten_kota' => 'Kabupaten Bandung Barat',
                'alamat_3b' => 'Jl. Padalarang Raya No. 321, Kecamatan Padalarang, Kabupaten Bandung Barat',
                'jumlah_distribusi' => 180,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ];

        foreach ($sampleData as $data) {
            \App\Models\Data3B::create($data);
        }

        $this->command->info('Sample data 3B berhasil ditambahkan: ' . count($sampleData) . ' record');
    }
}
