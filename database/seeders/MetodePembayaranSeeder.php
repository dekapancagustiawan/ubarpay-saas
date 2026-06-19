<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MetodePembayaranSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $apotekId = \Illuminate\Support\Facades\DB::table('apoteks')->first()?->id ?? 1;
        DB::table('metode_pembayaran')->insert([
            ['nama' => 'Cash', 'apotek_id' => $apotekId],
            ['nama' => 'Debit', 'apotek_id' => $apotekId],
            ['nama' => 'Transfer', 'apotek_id' => $apotekId],
        ]);
    }
}
