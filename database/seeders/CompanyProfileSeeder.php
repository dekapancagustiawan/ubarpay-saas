<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\CompanyProfile::create([
            'name' => 'Apotek Sehat Bahagia',
            'description' => 'Apotek Sehat Bahagia adalah mitra kesehatan terpercaya untuk Anda dan keluarga. Kami menyediakan berbagai macam obat-obatan berkualitas, suplemen, dan layanan konsultasi kesehatan dengan pelayanan yang cepat, ramah, dan profesional.',
            'address' => 'Jl. Kesehatan No. 123, Bandung, Jawa Barat',
            'phone' => '0812-3456-7890',
            'email' => 'halo@sehatbahagia.com',
        ]);
    }
}
