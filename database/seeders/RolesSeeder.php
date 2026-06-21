<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolesSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            [
                'id' => 1,
                'name' => 'Tenant Admin',
                'description' => null,
                'created_at' => '2026-06-21 20:36:41',
                'updated_at' => '2026-06-21 20:36:41',
            ],
            [
                'id' => 12,
                'name' => 'Admin',
                'description' => null,
                'created_at' => '2026-06-21 20:36:57',
                'updated_at' => '2026-06-21 20:36:57',
            ],
        ];

        foreach ($roles as $role) {
            DB::table('roles')->updateOrInsert(['id' => $role['id']], [
                'name' => $role['name'],
                'description' => $role['description'],
                'created_at' => $role['created_at'],
                'updated_at' => $role['updated_at'],
            ]);
        }
    }
}
