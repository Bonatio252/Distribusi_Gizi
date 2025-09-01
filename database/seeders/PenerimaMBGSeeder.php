<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\PenerimaMBG;
use App\Models\Distribusi;
use Faker\Factory as Faker;
use Carbon\Carbon;

class PenerimaMBGSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Pastikan ada data distribusi terlebih dahulu
        if (Distribusi::count() == 0) {
            $this->command->info('⚠️ No Distribusi data found. Please seed Distribusi first.');
            return;
        }

        $distribusiKodes = Distribusi::pluck('kode_distribusi')->toArray();
        $statusVerifikasi = ['pending', 'terverifikasi', 'ditolak'];

        // Data penerima MBG sample  
        $penerimaData = [
            [
                'kode_penerimaan' => 'MBG-001-' . date('Y'),
                'nama_penerima' => 'Siti Aminah',
                'jabatan_penerima' => 'Kader Posyandu',
                'petugas_distribusi' => 'Ahmad Rizki',
                'tanggal_penerimaan' => Carbon::now()->subDays(5)->toDateString(),
                'waktu_penerimaan' => Carbon::now()->subDays(5)->setTime(8, 30),
                'lokasi_penerimaan' => 'Posyandu Melati 1, Jl. Merdeka No. 123, RT 01/RW 02, Bandung, Jawa Barat',
                'catatan_penerima' => 'Makanan diterima dalam kondisi baik dan masih hangat',
                'status_verifikasi' => 'terverifikasi',
                'verified_at' => Carbon::now()->subDays(4),
            ],
            [
                'kode_penerimaan' => 'MBG-002-' . date('Y'),
                'nama_penerima' => 'Budi Santoso',
                'jabatan_penerima' => 'Kepala Sekolah',
                'petugas_distribusi' => 'Sari Wulandari',
                'tanggal_penerimaan' => Carbon::now()->subDays(3)->toDateString(),
                'waktu_penerimaan' => Carbon::now()->subDays(3)->setTime(10, 15),
                'lokasi_penerimaan' => 'SD Negeri 01 Jakarta, Jl. Sudirman No. 45, Jakarta Selatan, DKI Jakarta',
                'catatan_penerima' => 'Anak-anak sangat antusias menerima makanan bergizi',
                'status_verifikasi' => 'terverifikasi',
                'verified_at' => Carbon::now()->subDays(2),
            ],
            [
                'kode_penerimaan' => 'MBG-003-' . date('Y'),
                'nama_penerima' => 'Dewi Kusuma',
                'jabatan_penerima' => 'Perawat Gizi',
                'petugas_distribusi' => 'Bagus Pramono',
                'tanggal_penerimaan' => Carbon::now()->subDays(2)->toDateString(),
                'waktu_penerimaan' => Carbon::now()->subDays(2)->setTime(9, 45),
                'lokasi_penerimaan' => 'Puskesmas Surabaya Timur, Jl. Ahmad Yani No. 67, Surabaya, Jawa Timur',
                'catatan_penerima' => 'Menu sesuai dengan kebutuhan gizi balita',
                'status_verifikasi' => 'pending',
            ],
            [
                'kode_penerimaan' => 'MBG-004-' . date('Y'),
                'nama_penerima' => 'Ahmad Fauzi',
                'jabatan_penerima' => 'Guru TK',
                'petugas_distribusi' => 'Rani Permatasari',
                'tanggal_penerimaan' => Carbon::now()->subDays(1)->toDateString(),
                'waktu_penerimaan' => Carbon::now()->subDays(1)->setTime(11, 20),
                'lokasi_penerimaan' => 'TK Islam Al-Ikhlas, Jl. Malioboro No. 89, Yogyakarta, DI Yogyakarta',
                'catatan_penerima' => 'Porsi sesuai dengan jumlah anak yang hadir',
                'status_verifikasi' => 'terverifikasi',
                'verified_at' => Carbon::now(),
            ],
            [
                'kode_penerimaan' => 'MBG-005-' . date('Y'),
                'nama_penerima' => 'Rina Marlina',
                'jabatan_penerima' => 'Koordinator Posyandu',
                'petugas_distribusi' => 'Dedi Setiawan',
                'tanggal_penerimaan' => Carbon::now()->toDateString(),
                'waktu_penerimaan' => Carbon::now()->setTime(8, 0),
                'lokasi_penerimaan' => 'Posyandu Mawar Putih, Jl. Gatot Subroto No. 156, Medan, Sumatera Utara',
                'catatan_penerima' => 'Kualitas makanan sangat baik dan bergizi',
                'status_verifikasi' => 'pending',
            ],
        ];

        foreach ($penerimaData as $data) {
            // Pilih distribusi secara acak
            $data['kode_distribusi'] = $faker->randomElement($distribusiKodes);
            PenerimaMBG::create($data);
        }

        // Generate additional random penerima data
        for ($i = 0; $i < 20; $i++) {
            $tanggalPenerimaan = $faker->dateTimeBetween('-30 days', 'now');
            $status = $faker->randomElement($statusVerifikasi);
            
            $data = [
                'kode_distribusi' => $faker->randomElement($distribusiKodes),
                'kode_penerimaan' => 'MBG-' . str_pad($i + 6, 3, '0', STR_PAD_LEFT) . '-' . date('Y'),
                'nama_penerima' => $faker->name,
                'jabatan_penerima' => $faker->randomElement([
                    'Kader Posyandu', 'Kepala Sekolah', 'Guru', 'Perawat', 'Koordinator', 'Pengurus'
                ]),
                'petugas_distribusi' => $faker->name,
                'tanggal_penerimaan' => $tanggalPenerimaan->format('Y-m-d'),
                'waktu_penerimaan' => $tanggalPenerimaan->setTime($faker->numberBetween(7, 17), $faker->numberBetween(0, 59)),
                'lokasi_penerimaan' => $faker->randomElement([
                    'Posyandu', 'SD Negeri', 'TK', 'PAUD', 'Puskesmas', 'SD Islam', 'TK Katolik'
                ]) . ' ' . $faker->company . ', ' . $faker->streetAddress . ', ' . $faker->city . ', ' . $faker->state,
                'catatan_penerima' => $faker->randomElement([
                    'Makanan diterima dalam kondisi baik',
                    'Kualitas makanan sesuai standar',
                    'Anak-anak menyukai menu yang disediakan',
                    'Porsi sesuai dengan jumlah penerima manfaat',
                    'Menu bergizi dan bervariasi',
                    null, null // beberapa tidak ada catatan
                ]),
                'status_verifikasi' => $status,
            ];

            // Jika terverifikasi atau ditolak, tambahkan data verifikasi
            if ($status === 'terverifikasi') {
                $data['verified_at'] = Carbon::parse($tanggalPenerimaan)->addHours($faker->numberBetween(1, 48));
                $data['keterangan_verifikasi'] = 'Data telah diverifikasi dan sesuai';
            } elseif ($status === 'ditolak') {
                $data['verified_at'] = Carbon::parse($tanggalPenerimaan)->addHours($faker->numberBetween(1, 24));
                $data['keterangan_verifikasi'] = $faker->randomElement([
                    'Foto bukti penerimaan tidak jelas',
                    'Data penerima tidak lengkap',
                    'Jumlah porsi tidak sesuai dengan laporan',
                    'Dokumentasi tidak memadai'
                ]);
            }

            PenerimaMBG::create($data);
        }

        $this->command->info('✅ PenerimaMBGSeeder completed: ' . PenerimaMBG::count() . ' penerima MBG created.');
    }
}