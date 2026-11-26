<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class NoonaSalonSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin & Pelanggan
        DB::table('users')->insert([
            [
                'name' => 'Dinda Prameswari (Admin)',
                'email' => 'admin@noonasalon.id',
                'no_hp' => '081234567890',
                'password' => Hash::make('noona123'),
                'role' => 'admin',
                'created_at' => now(),
            ],
            [
                'name' => 'Blair Waldorf',
                'email' => 'blair@gmail.com',
                'no_hp' => '081288881234',
                'password' => Hash::make('blair123'),
                'role' => 'pelanggan',
                'created_at' => now(),
            ]
        ]);

        // 2. Kategori & 6 Katalog Layanan Utama
        DB::table('kategori_layanan')->insert([
            ['id_kategori' => 1, 'nama_kategori' => 'Rambut'],
            ['id_kategori' => 2, 'nama_kategori' => 'Kuku'],
            ['id_kategori' => 3, 'nama_kategori' => 'Rias'],
        ]);

        DB::table('layanan')->insert([
            ['id_kategori' => 1, 'nama_layanan' => 'Potong & Tata Rambut', 'deskripsi' => 'Potongan personal, keramas, dan penataan.', 'harga' => 150000, 'durasi' => 60, 'status' => 'Aktif'],
            ['id_kategori' => 1, 'nama_layanan' => 'Perawatan Rambut (Hair Spa)', 'deskripsi' => 'Nutrisi intensif untuk rambut lembut dan berkilau.', 'harga' => 250000, 'durasi' => 90, 'status' => 'Aktif'],
            ['id_kategori' => 1, 'nama_layanan' => 'Warna Rambut', 'deskripsi' => 'Warna menyatu dengan karakter kulitmu.', 'harga' => 450000, 'durasi' => 150, 'status' => 'Aktif'],
            ['id_kategori' => 2, 'nama_layanan' => 'Manikur Gel', 'deskripsi' => 'Kuku rapi dengan warna gel cantik tahan lama.', 'harga' => 175000, 'durasi' => 60, 'status' => 'Aktif'],
            ['id_kategori' => 2, 'nama_layanan' => 'Pedikur Relaksasi', 'deskripsi' => 'Perawatan kaki dengan pijat ringan.', 'harga' => 160000, 'durasi' => 60, 'status' => 'Aktif'],
            ['id_kategori' => 3, 'nama_layanan' => 'Make Up Natural', 'deskripsi' => 'Riasan segar untuk momen spesialmu.', 'harga' => 350000, 'durasi' => 90, 'status' => 'Aktif'],
        ]);

        // 3. Stylist
        DB::table('stylist')->insert([
            ['nama_stylist' => 'Karina', 'spesialisasi' => 'Potong & Tata Rambut', 'no_hp' => '081211112222', 'status_kerja' => 'Tersedia'],
            ['nama_stylist' => 'Wonhee', 'spesialisasi' => 'Pewarnaan & Perawatan', 'no_hp' => '081211113333', 'status_kerja' => 'Tersedia'],
            ['nama_stylist' => 'Ian', 'spesialisasi' => 'Manikur & Pedikur Kuku', 'no_hp' => '081211114444', 'status_kerja' => 'Tersedia'],
            ['nama_stylist' => 'Ella', 'spesialisasi' => 'Make Up Artist', 'no_hp' => '081211115555', 'status_kerja' => 'Tersedia'],
        ]);
    }
}
