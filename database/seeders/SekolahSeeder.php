<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Sekolah;
use Faker\Factory as Faker;

class SekolahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Data sekolah sample (sesuai dengan struktur tabel)
        $sekolahData = [
            [
                'sasaran' => 'Anak Sekolah SD Negeri 01 Bandung',
                'kabupaten_kota' => 'Kota Bandung',
                'alamat_sekolah' => 'Jl. Merdeka No. 123, Bandung, Jawa Barat 40111',
                'jumlah_distribusi' => 250,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Negeri 05 Jakarta Selatan',
                'kabupaten_kota' => 'Jakarta Selatan',
                'alamat_sekolah' => 'Jl. Sudirman No. 45, Jakarta Selatan, DKI Jakarta 12190',
                'jumlah_distribusi' => 180,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Muhammadiyah 3 Surabaya',
                'kabupaten_kota' => 'Kota Surabaya',
                'alamat_sekolah' => 'Jl. Ahmad Yani No. 67, Surabaya, Jawa Timur 60234',
                'jumlah_distribusi' => 320,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Negeri 12 Yogyakarta',
                'kabupaten_kota' => 'Kota Yogyakarta',
                'alamat_sekolah' => 'Jl. Malioboro No. 89, Yogyakarta, DI Yogyakarta 55213',
                'jumlah_distribusi' => 195,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Islam Al-Azhar Medan',
                'kabupaten_kota' => 'Kota Medan',
                'alamat_sekolah' => 'Jl. Gatot Subroto No. 156, Medan, Sumatera Utara 20113',
                'jumlah_distribusi' => 275,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Negeri 08 Denpasar',
                'kabupaten_kota' => 'Kota Denpasar',
                'alamat_sekolah' => 'Jl. Imam Bonjol No. 234, Denpasar, Bali 80114',
                'jumlah_distribusi' => 150,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Katolik Santo Yusup Makassar',
                'kabupaten_kota' => 'Kota Makassar',
                'alamat_sekolah' => 'Jl. Veteran No. 78, Makassar, Sulawesi Selatan 90111',
                'jumlah_distribusi' => 210,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Negeri 15 Palembang',
                'kabupaten_kota' => 'Kota Palembang',
                'alamat_sekolah' => 'Jl. Sudirman No. 91, Palembang, Sumatera Selatan 30126',
                'jumlah_distribusi' => 165,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Plus Ar-Rahman Batam',
                'kabupaten_kota' => 'Kota Batam',
                'alamat_sekolah' => 'Jl. Ahmad Yani No. 123, Batam, Kepulauan Riau 29444',
                'jumlah_distribusi' => 190,
            ],
            [
                'sasaran' => 'Anak Sekolah SD Negeri 03 Semarang',
                'kabupaten_kota' => 'Kota Semarang',
                'alamat_sekolah' => 'Jl. Pahlawan No. 56, Semarang, Jawa Tengah 50241',
                'jumlah_distribusi' => 225,
            ],
        ];

        foreach ($sekolahData as $data) {
            Sekolah::create($data);
        }

        // Generate additional random schools
        for ($i = 0; $i < 15; $i++) {
            $namaSekolah = 'SD ' . $faker->randomElement(['Negeri', 'Swasta', 'Muhammadiyah', 'Katolik', 'Kristen']) . ' ' . $faker->numberBetween(1, 50) . ' ' . $faker->city;
            Sekolah::create([
                'sasaran' => 'Anak Sekolah ' . $namaSekolah,
                'kabupaten_kota' => $faker->city,
                'alamat_sekolah' => $faker->streetAddress . ', ' . $faker->city . ', ' . $faker->state . ' ' . $faker->postcode,
                'jumlah_distribusi' => $faker->numberBetween(100, 400),
            ]);
        }

        $this->command->info('✅ SekolahSeeder completed: ' . Sekolah::count() . ' schools created.');
    }
}