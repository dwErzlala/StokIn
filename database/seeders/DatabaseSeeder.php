<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Item;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@inventaris.test'],
            [
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@inventaris.test'],
            [
                'name' => 'Staff Gudang',
                'password' => Hash::make('password'),
                'role' => 'user',
            ]
        );

        $categoriesData = [
            ['name' => 'Elektronik', 'description' => 'Perangkat elektronik kantor dan laboratorium'],
            ['name' => 'Furnitur', 'description' => 'Meja, kursi, lemari, dan perlengkapan ruang'],
            ['name' => 'Alat Tulis Kantor', 'description' => 'Kebutuhan ATK dan perlengkapan administrasi'],
            ['name' => 'Perlengkapan Jaringan', 'description' => 'Router, switch, kabel LAN, dan access point'],
            ['name' => 'Peralatan Laboratorium', 'description' => 'Alat ukur, proyektor, dan perangkat praktikum'],
        ];

        $categories = [];
        foreach ($categoriesData as $cat) {
            $categories[$cat['name']] = Category::updateOrCreate(
                ['name' => $cat['name']],
                ['description' => $cat['description']]
            );
        }

        $itemsData = [
            ['BRG-001', 'Laptop ASUS VivoBook 14', 'Elektronik', 12, 'Unit', 8500000, 'Baik', 'Lab Komputer 1'],
            ['BRG-002', 'Monitor LG 24 Inch IPS', 'Elektronik', 18, 'Unit', 2100000, 'Baik', 'Lab Komputer 1'],
            ['BRG-003', 'Printer Epson L3210', 'Elektronik', 4, 'Unit', 2450000, 'Baik', 'Ruang Tata Usaha'],
            ['BRG-004', 'Proyektor BenQ MS560', 'Peralatan Laboratorium', 6, 'Unit', 5300000, 'Baik', 'Gudang Utama'],
            ['BRG-005', 'Meja Kerja Kayu Jati', 'Furnitur', 20, 'Unit', 1250000, 'Baik', 'Ruang Dosen'],
            ['BRG-006', 'Kursi Ergonomis Kantor', 'Furnitur', 25, 'Unit', 950000, 'Baik', 'Lab Komputer 2'],
            ['BRG-007', 'Lemari Arsip Besi 2 Pintu', 'Furnitur', 5, 'Unit', 1850000, 'Rusak Ringan', 'Ruang Arsip'],
            ['BRG-008', 'Router MikroTik RB750Gr3', 'Perlengkapan Jaringan', 8, 'Unit', 980000, 'Baik', 'Ruang Server'],
            ['BRG-009', 'Switch TP-Link 24 Port Gigabit', 'Perlengkapan Jaringan', 3, 'Unit', 1450000, 'Baik', 'Ruang Server'],
            ['BRG-010', 'Kabel UTP Cat6 Belden (Box)', 'Perlengkapan Jaringan', 4, 'Box', 1650000, 'Baik', 'Gudang Jaringan'],
            ['BRG-011', 'Kertas A4 Sinar Dunia 80gr', 'Alat Tulis Kantor', 45, 'Rim', 55000, 'Baik', 'Gudang ATK'],
            ['BRG-012', 'Spidol Boardmarker Snowman', 'Alat Tulis Kantor', 60, 'Pcs', 9500, 'Baik', 'Gudang ATK'],
            ['BRG-013', 'UPS APC 1100VA', 'Elektronik', 2, 'Unit', 1750000, 'Rusak Ringan', 'Ruang Server'],
            ['BRG-014', 'Oscilloscope Digital Rigol', 'Peralatan Laboratorium', 3, 'Unit', 6200000, 'Baik', 'Lab Elektronika'],
            ['BRG-015', 'Scanner Dokumen Canon', 'Elektronik', 1, 'Unit', 1900000, 'Rusak Berat', 'Gudang Utama'],
        ];

        foreach ($itemsData as $item) {
            Item::updateOrCreate(
                ['kode_barang' => $item[0]],
                [
                    'nama_barang' => $item[1],
                    'category_id' => $categories[$item[2]]->id,
                    'stok' => $item[3],
                    'satuan' => $item[4],
                    'harga' => $item[5],
                    'kondisi' => $item[6],
                    'lokasi' => $item[7],
                    'deskripsi' => 'Inventaris resmi: ' . $item[1],
                    'user_id' => $admin->id,
                ]
            );
        }
    }
}
