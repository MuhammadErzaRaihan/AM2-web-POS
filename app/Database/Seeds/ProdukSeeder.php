<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        // 1. Matikan Foreign Key Checks agar dapat membersihkan data lama tanpa error FK
        $this->db->query('SET FOREIGN_KEY_CHECKS=0;');
        $this->db->table('produk')->emptyTable();
        $this->db->query('SET FOREIGN_KEY_CHECKS=1;');

        $today = date('Y-m-d');

        $data = [
            // --- LIQUID FREEBASE (id_kategori = 1) ---
            [
                'kode_produk'   => 'CRK-FB3-STR',
                'nama_produk'   => 'Crackz Freebase 3mg - Strawberry Cheesecake',
                'id_kategori'   => 1,
                'id_supplier'   => 1,
                'harga'         => 140000,
                'stok'          => 20,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],
            [
                'kode_produk'   => 'CRK-FB6-BLU',
                'nama_produk'   => 'Crackz Freebase 6mg - Blueberry Jam',
                'id_kategori'   => 1,
                'id_supplier'   => 1,
                'harga'         => 140000,
                'stok'          => 15,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],
            [
                'kode_produk'   => 'OAT-FB3-BAN',
                'nama_produk'   => 'Oat Drips v1 3mg - Banana Oat',
                'id_kategori'   => 1,
                'id_supplier'   => 2,
                'harga'         => 145000,
                'stok'          => 30,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- LIQUID SALTNIC (id_kategori = 2) ---
            [
                'kode_produk'   => 'CRK-SALT30-MNG',
                'nama_produk'   => 'Crackz Saltnic 30mg - Mango Freeze',
                'id_kategori'   => 2,
                'id_supplier'   => 1,
                'harga'         => 120000,
                'stok'          => 25,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],
            [
                'kode_produk'   => 'FOM-SALT30-TEA',
                'nama_produk'   => 'Foom Saltnic 30mg - Ice Tea',
                'id_kategori'   => 2,
                'id_supplier'   => 3,
                'harga'         => 115000,
                'stok'          => 40,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- DEVICE - MOD (id_kategori = 3) ---
            [
                'kode_produk'   => 'MOD-HEX3-RED',
                'nama_produk'   => 'Mod Hexohm v3 - Anodized Red',
                'id_kategori'   => 3,
                'id_supplier'   => 1,
                'harga'         => 3100000,
                'stok'          => 3,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],
            [
                'kode_produk'   => 'MOD-THE200-BLK',
                'nama_produk'   => 'Mod Thelema Quest 200W - Black Clear',
                'id_kategori'   => 3,
                'id_supplier'   => 2,
                'harga'         => 550000,
                'stok'          => 8,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- DEVICE - POD SYSTEM (id_kategori = 4) ---
            [
                'kode_produk'   => 'POD-FOOMX-PNK',
                'nama_produk'   => 'Pod Foom X - Wild Pink',
                'id_kategori'   => 4,
                'id_supplier'   => 3,
                'harga'         => 220000,
                'stok'          => 15,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],
            [
                'kode_produk'   => 'POD-URSA-SIL',
                'nama_produk'   => 'Pod Lost Vape Ursa Nano - Silver Frost',
                'id_kategori'   => 4,
                'id_supplier'   => 2,
                'harga'         => 250000,
                'stok'          => 12,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- DEVICE - AIO (id_kategori = 5) ---
            [
                'kode_produk'   => 'AIO-DOTV2-SLV',
                'nama_produk'   => 'AIO DotMod DotAIO v2 - Silver',
                'id_kategori'   => 5,
                'id_supplier'   => 1,
                'harga'         => 1450000,
                'stok'          => 5,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- CARTRIDGE & COIL (id_kategori = 6) ---
            [
                'kode_produk'   => 'CTG-FOOMX-08',
                'nama_produk'   => 'Cartridge Foom X - 0.8 Ohm (Pack)',
                'id_kategori'   => 6,
                'id_supplier'   => 3,
                'harga'         => 35000,
                'stok'          => 100,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],
            [
                'kode_produk'   => 'CTG-FOOMX-06',
                'nama_produk'   => 'Cartridge Foom X - 0.6 Ohm (Pack)',
                'id_kategori'   => 6,
                'id_supplier'   => 3,
                'harga'         => 35000,
                'stok'          => 80,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- ATOMIZER (RDA/RTA) (id_kategori = 7) ---
            [
                'kode_produk'   => 'RDA-RELOAD-BLK',
                'nama_produk'   => 'RDA Reload S 24mm - Matte Black',
                'id_kategori'   => 7,
                'id_supplier'   => 2,
                'harga'         => 680000,
                'stok'          => 6,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- KAWAT & PREBUILT COIL (id_kategori = 8) ---
            [
                'kode_produk'   => 'KWT-ALIEN-TM3',
                'nama_produk'   => 'Prebuilt Coil Baby Alien TM - Dia 3.0mm',
                'id_kategori'   => 8,
                'id_supplier'   => 2,
                'harga'         => 50000,
                'stok'          => 50,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- BATERAI & CHARGER (id_kategori = 9) ---
            [
                'kode_produk'   => 'BAT-BLK-2000',
                'nama_produk'   => 'Baterai BlackCell 18650 - 2000mAh 40A',
                'id_kategori'   => 9,
                'id_supplier'   => 1,
                'harga'         => 95000,
                'stok'          => 30,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],

            // --- KAPAS & AKSESORIS (id_kategori = 10) ---
            [
                'kode_produk'   => 'KPS-HOLY-STD',
                'nama_produk'   => 'Kapas Holy Fiber Cotton - Standard Pack',
                'id_kategori'   => 10,
                'id_supplier'   => 3,
                'harga'         => 45000,
                'stok'          => 60,
                'tanggal_masuk' => $today,
                'gambar_produk' => 'default.jpg',
            ],
        ];

        $this->db->table('produk')->insertBatch($data);
    }
}