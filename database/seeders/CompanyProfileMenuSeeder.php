<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CompanyProfileMenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $menu = \App\Models\Menu::create([
            'title' => 'Profil Apotek',
            'icon' => 'file-text',
            'route' => 'company-profile.edit',
            'is_active' => true,
            'order' => 99,
        ]);

        $role = \App\Models\Role::where('name', 'Superadmin')->first() ?? \App\Models\Role::first();
        if ($role) {
            $role->menus()->syncWithoutDetaching([$menu->id]);
        }
    }
}
