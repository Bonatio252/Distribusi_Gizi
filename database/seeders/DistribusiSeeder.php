<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distribusi;
use Carbon\Carbon;

class DistribusiSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisMenu = ['Menu Ayam Goreng', 'Menu Nasi Gudeg', 'Menu Soto Ayam', 'Menu Gado-gado', 'Menu Rendang'];
        $jenisSasaran = ['anak_sekolah', '3b'];
        $status = ['rencana', 'dalam_perjalanan', 'selesai'];
        
        // Buat data untuk 12 bulan terakhir
        for ($month = 11; $month >= 0; $month--) {
            $targetDate = Carbon::now()->subMonths($month);
            
            // Buat 3-8 distribusi per bulan secara random
            $jumlahDistribusi = rand(3, 8);
            
            for ($i = 1; $i <= $jumlahDistribusi; $i++) {
                $tanggalDistribusi = $targetDate->copy()->setDay(rand(1, $targetDate->daysInMonth));
                
                Distribusi::create([
                    'kode_distribusi' => 'DIST-' . $tanggalDistribusi->format('Ymd') . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'tanggal_distribusi' => $tanggalDistribusi,
                    'jenis_sasaran' => $jenisSasaran[array_rand($jenisSasaran)],
                    'nama_sekolah_lembaga' => 'SDN ' . rand(1, 50) . ' Jakarta',
                    'alamat_tujuan' => 'Jl. Pendidikan No. ' . rand(1, 100) . ', Jakarta',
                    'jenis_menu' => $jenisMenu[array_rand($jenisMenu)],
                    'jumlah_porsi_rencana' => rand(50, 300),
                    'jumlah_porsi_aktual' => rand(45, 300),
                    'petugas_distribusi' => 'Petugas ' . chr(65 + rand(0, 25)),
                    'status' => $status[array_rand($status)],
                    'catatan' => 'Distribusi bulan ' . $targetDate->format('F Y'),
                    'created_at' => $tanggalDistribusi,
                    'updated_at' => $tanggalDistribusi,
                ]);
            }
        }
        
        // Buat beberapa distribusi hari ini untuk testing
        $today = Carbon::today();
        for ($i = 1; $i <= 5; $i++) {
            Distribusi::create([
                'kode_distribusi' => 'DIST-' . $today->format('Ymd') . '-' . str_pad($i + 100, 3, '0', STR_PAD_LEFT),
                'tanggal_distribusi' => $today,
                'jenis_sasaran' => $jenisSasaran[array_rand($jenisSasaran)],
                'nama_sekolah_lembaga' => 'SDN Test ' . $i . ' Jakarta',
                'alamat_tujuan' => 'Jl. Test No. ' . $i . ', Jakarta',
                'jenis_menu' => $jenisMenu[array_rand($jenisMenu)],
                'jumlah_porsi_rencana' => rand(100, 200),
                'jumlah_porsi_aktual' => $i <= 2 ? rand(95, 200) : null, // 2 sudah selesai
                'petugas_distribusi' => 'Petugas Test ' . $i,
                'status' => $i <= 2 ? 'selesai' : ($i == 3 ? 'dalam_perjalanan' : 'rencana'),
                'catatan' => 'Distribusi testing hari ini',
                'created_at' => $today,
                'updated_at' => $today,
            ]);
        }
    }
}