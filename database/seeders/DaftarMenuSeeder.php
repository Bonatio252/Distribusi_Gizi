<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\DaftarMenu;
use Faker\Factory as Faker;

class DaftarMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create('id_ID');

        // Data menu makanan bergizi sample (sesuai struktur tabel)
        $menuData = [
            [
                'nama' => 'Nasi Gudeg Ayam',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'nasi', 'gudeg', 'ayam kampung', 'telur', 'sambal krecek'
                ]),
                'foto' => 'menu/nasi-gudeg-ayam.jpg',
                'keterangan' => 'Nasi dengan gudeg khas Yogyakarta, dilengkapi ayam kampung, telur, dan sambal krecek. Karbohidrat: 65g, Protein: 28g, Lemak: 15g, Serat: 8g',
                'status' => 'active',
            ],
            [
                'nama' => 'Gado-Gado Betawi',
                'jenis' => 'siap_saji',
                'komposisi' => json_encode([
                    'sayuran segar', 'bumbu kacang', 'tahu', 'tempe', 'kerupuk'
                ]),
                'foto' => 'menu/gado-gado-betawi.jpg',
                'keterangan' => 'Sayuran segar dengan bumbu kacang khas Betawi, dilengkapi tahu, tempe, dan kerupuk. Karbohidrat: 45g, Protein: 18g, Lemak: 22g, Serat: 12g',
                'status' => 'active',
            ],
            [
                'nama' => 'Soto Ayam Lamongan',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'soto ayam', 'kuah bening', 'nasi', 'telur', 'kerupuk'
                ]),
                'foto' => 'menu/soto-ayam-lamongan.jpg',
                'keterangan' => 'Soto ayam dengan kuah bening, dilengkapi nasi, telur, dan kerupuk. Karbohidrat: 52g, Protein: 25g, Lemak: 12g, Serat: 6g',
                'status' => 'active',
            ],
            [
                'nama' => 'Pecel Lele Sambal Matah',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'lele goreng', 'sambal matah', 'nasi', 'lalapan segar'
                ]),
                'foto' => 'menu/pecel-lele-sambal-matah.jpg',
                'keterangan' => 'Lele goreng dengan sambal matah khas Bali, dilengkapi nasi dan lalapan segar. Karbohidrat: 48g, Protein: 32g, Lemak: 18g, Serat: 7g',
                'status' => 'active',
            ],
            [
                'nama' => 'Rendang Daging Sapi',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'rendang daging sapi', 'bumbu rempah', 'nasi putih'
                ]),
                'foto' => 'menu/rendang-daging-sapi.jpg',
                'keterangan' => 'Rendang daging sapi khas Minang dengan bumbu rempah lengkap dan nasi putih. Karbohidrat: 55g, Protein: 35g, Lemak: 25g, Serat: 5g',
                'status' => 'active',
            ],
            [
                'nama' => 'Sayur Asem Jakarta',
                'jenis' => 'siap_saji',
                'komposisi' => json_encode([
                    'sayur asem', 'jagung', 'kacang panjang', 'labu siam'
                ]),
                'foto' => 'menu/sayur-asem-jakarta.jpg',
                'keterangan' => 'Sayur asem khas Jakarta dengan jagung, kacang panjang, dan labu siam. Karbohidrat: 35g, Protein: 8g, Lemak: 5g, Serat: 15g',
                'status' => 'active',
            ],
            [
                'nama' => 'Ayam Bakar Taliwang',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'ayam bakar', 'bumbu taliwang', 'nasi', 'plecing kangkung'
                ]),
                'foto' => 'menu/ayam-bakar-taliwang.jpg',
                'keterangan' => 'Ayam bakar khas Lombok dengan bumbu pedas taliwang, dilengkapi nasi dan plecing kangkung. Karbohidrat: 50g, Protein: 38g, Lemak: 20g, Serat: 9g',
                'status' => 'active',
            ],
            [
                'nama' => 'Bubur Ayam Cirebon',
                'jenis' => 'siap_saji',
                'komposisi' => json_encode([
                    'bubur ayam', 'kuah kaldu', 'suwiran ayam', 'kerupuk', 'bawang goreng'
                ]),
                'foto' => 'menu/bubur-ayam-cirebon.jpg',
                'keterangan' => 'Bubur ayam dengan kuah kaldu, dilengkapi suwiran ayam, kerupuk, dan bawang goreng. Karbohidrat: 42g, Protein: 22g, Lemak: 10g, Serat: 4g',
                'status' => 'active',
            ],
            [
                'nama' => 'Ikan Gurame Asam Manis',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'ikan gurame', 'saus asam manis', 'nasi', 'tumis kangkung'
                ]),
                'foto' => 'menu/ikan-gurame-asam-manis.jpg',
                'keterangan' => 'Ikan gurame dengan saus asam manis, dilengkapi nasi dan tumis kangkung. Karbohidrat: 48g, Protein: 30g, Lemak: 15g, Serat: 8g',
                'status' => 'active',
            ],
            [
                'nama' => 'Nasi Liwet Solo',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'nasi liwet', 'opor ayam', 'gudangan', 'sambal goreng teri'
                ]),
                'foto' => 'menu/nasi-liwet-solo.jpg',
                'keterangan' => 'Nasi liwet khas Solo dengan opor ayam, gudangan, dan sambal goreng teri. Karbohidrat: 58g, Protein: 26g, Lemak: 18g, Serat: 7g',
                'status' => 'active',
            ],
            [
                'nama' => 'Capcay Kuah Seafood',
                'jenis' => 'siap_saji',
                'komposisi' => json_encode([
                    'capcay', 'sayuran segar', 'seafood', 'kuah bening'
                ]),
                'foto' => 'menu/capcay-kuah-seafood.jpg',
                'keterangan' => 'Capcay dengan aneka sayuran segar dan seafood dalam kuah bening. Karbohidrat: 32g, Protein: 20g, Lemak: 8g, Serat: 18g',
                'status' => 'active',
            ],
            [
                'nama' => 'Sop Buntut Betawi',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'sop buntut', 'kuah bening', 'kentang', 'wortel'
                ]),
                'foto' => 'menu/sop-buntut-betawi.jpg',
                'keterangan' => 'Sop buntut khas Betawi dengan kuah bening, dilengkapi kentang dan wortel. Karbohidrat: 38g, Protein: 28g, Lemak: 16g, Serat: 6g',
                'status' => 'active',
            ],
            [
                'nama' => 'Nasi Padang Komplit',
                'jenis' => 'nasi_lauk',
                'komposisi' => json_encode([
                    'nasi padang', 'rendang', 'gulai ayam', 'sambal balado', 'sayur nangka'
                ]),
                'foto' => 'menu/nasi-padang-komplit.jpg',
                'keterangan' => 'Nasi padang dengan rendang, gulai ayam, sambal balado, dan sayur nangka. Karbohidrat: 72g, Protein: 35g, Lemak: 28g, Serat: 10g',
                'status' => 'active',
            ],
            [
                'nama' => 'Pepes Ikan Mas',
                'jenis' => 'siap_saji',
                'komposisi' => json_encode([
                    'ikan mas', 'bumbu rempah', 'daun pisang'
                ]),
                'foto' => 'menu/pepes-ikan-mas.jpg',
                'keterangan' => 'Ikan mas yang dikukus dengan bumbu rempah dalam bungkus daun pisang. Karbohidrat: 25g, Protein: 32g, Lemak: 12g, Serat: 5g',
                'status' => 'active',
            ],
            [
                'nama' => 'Urap Sayuran',
                'jenis' => 'siap_saji',
                'komposisi' => json_encode([
                    'sayuran rebus', 'urapan kelapa parut', 'bumbu tradisional'
                ]),
                'foto' => 'menu/urap-sayuran.jpg',
                'keterangan' => 'Aneka sayuran rebus dengan urapan kelapa parut dan bumbu tradisional. Karbohidrat: 28g, Protein: 12g, Lemak: 15g, Serat: 20g',
                'status' => 'active',
            ],
        ];

        foreach ($menuData as $data) {
            DaftarMenu::create($data);
        }

        // Generate additional random menu items
        $jenisMenu = ['siap_saji', 'nasi_lauk'];
        $namaMenu = [
            'Nasi Goreng', 'Mie Ayam', 'Bakso', 'Rawon', 'Sate Kambing',
            'Tumis Kangkung', 'Sup Ayam', 'Ikan Bakar', 'Tahu Gejrot',
            'Tempe Mendoan', 'Nasi Kuning', 'Lontong Opor', 'Ketupat Sayur'
        ];

        for ($i = 0; $i < 10; $i++) {
            $jenis = $faker->randomElement($jenisMenu);
            $komposisiItems = $jenis === 'nasi_lauk' 
                ? ['nasi', $faker->randomElement(['ayam', 'ikan', 'daging', 'tahu', 'tempe']), 'sayuran', 'sambal']
                : [$faker->randomElement(['sup', 'tumis', 'bakar', 'goreng']), 'bumbu rempah', 'sayuran segar'];
            
            DaftarMenu::create([
                'nama' => $faker->randomElement($namaMenu) . ' ' . $faker->city,
                'jenis' => $jenis,
                'komposisi' => json_encode($komposisiItems),
                'keterangan' => 'Menu makanan bergizi dengan cita rasa khas ' . $faker->city . '. Karbohidrat: ' . $faker->numberBetween(30, 70) . 'g, Protein: ' . $faker->numberBetween(15, 40) . 'g, Lemak: ' . $faker->numberBetween(5, 30) . 'g, Serat: ' . $faker->numberBetween(3, 20) . 'g',
                'foto' => 'menu/default-menu-' . $faker->numberBetween(1, 5) . '.jpg',
                'status' => 'active',
            ]);
        }

        $this->command->info('✅ DaftarMenuSeeder completed: ' . DaftarMenu::count() . ' menu items created.');
    }
}