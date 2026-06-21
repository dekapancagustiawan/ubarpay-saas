<?php

namespace Database\Seeders;

use App\Models\Role;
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
        // 1. Run core configuration seeders
        $this->call([
            RolesSeeder::class,
            MenusSeeder::class,
            MenuRolesSeeder::class,
            MasterDataSeeder::class,
        ]);

        // 2. Retrieve Admin role to link default Admin user
        $adminRole = Role::where('name', 'Admin')->first();

        if ($adminRole) {
            User::updateOrCreate(
                ['email' => 'admin@example.com'],
                [
                    'name' => 'Admin',
                    'password' => Hash::make('password'),
                    'role_id' => $adminRole->id,
                ]
            );
        }
    }
}
