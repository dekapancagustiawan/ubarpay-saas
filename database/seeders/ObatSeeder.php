<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Obat;

class ObatSeeder extends Seeder
{
    public function run(): void
    {
        Obat::create(['kode' => 'OBT001', 'nama' => 'Paracetamol', 'jenis' => 'Tablet', 'dosis' => '500mg', 'harga' => 2500]);
        Obat::create(['kode' => 'OBT002', 'nama' => 'Amoxicillin', 'jenis' => 'Kapsul', 'dosis' => '500mg', 'harga' => 3000]);
    }
}
