<?php

namespace Database\Seeders;

use App\Models\KategoriObat;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class KategoriObatSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $data = [
            'Obat Bebas (OTC)',
            'Obat Resep Dokter (Rx)',
            'Obat Herbal / Tradisional',
            'Vitamin & Suplemen',
            'Alat Kesehatan (Alkes)',
            'Perawatan Tubuh / Personal Care',
            'Produk Bayi & Anak',
            'Kosmetika & Kecantikan',
            'Produk Kebersihan',
            'Lain-lain / Umum'
        ];

        foreach ($data as $nama) {
            KategoriObat::firstOrCreate(['nama' => $nama]);
        }
    }
}
