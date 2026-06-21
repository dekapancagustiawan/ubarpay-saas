<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'id' => 1,
                'name' => 'Starter',
                'price' => 50000.00,
                'duration_days' => 30,
                'is_active' => true,
                'created_at' => '2026-06-21 20:36:41',
                'updated_at' => '2026-06-21 20:36:41',
            ],
            [
                'id' => 2,
                'name' => 'Growth',
                'price' => 100000.00,
                'duration_days' => 30,
                'is_active' => false,
                'created_at' => '2026-06-21 20:36:41',
                'updated_at' => '2026-06-21 20:36:41',
            ],
            [
                'id' => 3,
                'name' => 'Pro',
                'price' => 200000.00,
                'duration_days' => 30,
                'is_active' => false,
                'created_at' => '2026-06-21 20:36:41',
                'updated_at' => '2026-06-21 20:36:41',
            ],
        ];

        foreach ($plans as $plan) {
            DB::table('plans')->updateOrInsert(['id' => $plan['id']], [
                'name' => $plan['name'],
                'price' => $plan['price'],
                'duration_days' => $plan['duration_days'],
                'is_active' => $plan['is_active'],
                'created_at' => $plan['created_at'],
                'updated_at' => $plan['updated_at'],
            ]);
        }

        $settings = [
            [
                'id' => 1,
                'key' => 'qris_image_path',
                'value' => 'assets/img/qris.png',
                'created_at' => '2026-06-21 20:36:41',
                'updated_at' => '2026-06-21 20:36:41',
            ],
            [
                'id' => 2,
                'key' => 'payment_instructions',
                'value' => 'Petunjuk Transfer:
1. Scan QRIS merchant UBARPAY di atas.
2. Masukkan nominal pembayaran tepat sesuai dengan harga paket yang dipilih.
3. Selesaikan transaksi di aplikasi e-wallet / banking Anda.
4. Unggah bukti pembayaran pada form di bawah untuk konfirmasi.',
                'created_at' => '2026-06-21 20:36:41',
                'updated_at' => '2026-06-21 20:36:41',
            ],
        ];

        foreach ($settings as $setting) {
            DB::table('settings')->updateOrInsert(['id' => $setting['id']], [
                'key' => $setting['key'],
                'value' => $setting['value'],
                'created_at' => $setting['created_at'],
                'updated_at' => $setting['updated_at'],
            ]);
        }
    }
}
