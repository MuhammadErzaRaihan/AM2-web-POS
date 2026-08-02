<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class KategoriSeeder extends Seeder
{
    public function run()
    {
        // Kosongkan tabel atau jalankan truncate jika ingin mereset kategori lama
        $this->db->table('kategori')->emptyTable();

        $data = [
            ['nama_kategori' => 'Liquid - Freebase'],       // id_kategori = 1
            ['nama_kategori' => 'Liquid - Saltnic'],        // 2
            ['nama_kategori' => 'Device - Mod'],            // 3
            ['nama_kategori' => 'Device - Pod System'],     // 4
            ['nama_kategori' => 'Device - AIO'],            // 5
            ['nama_kategori' => 'Cartridge & Coil'],        // 6
            ['nama_kategori' => 'Atomizer (RDA / RTA / RBA)'], // 7
            ['nama_kategori' => 'Kawat & Prebuilt Coil'],   // 8
            ['nama_kategori' => 'Baterai & Charger'],       // 9
            ['nama_kategori' => 'Kapas & Aksesoris'],       // 10
        ];

        $this->db->table('kategori')->insertBatch($data);
    }
}