<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\{Role, Permission, Menu, User};

class RbacSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // ===== Roles =====
        $admin = Role::create(['name' => 'admin', 'description' => 'Full access']);
        $staff = Role::create(['name' => 'staff', 'description' => 'Limited access']);

        // ===== Permissions =====
        $permissions = [
            'user.view', 'user.create', 'user.edit', 'user.delete',
            'menu.view', 'menu.create', 'menu.edit', 'menu.delete',
        ];
        foreach ($permissions as $p) {
            Permission::create(['name' => $p]);
        }

        // Hubungkan semua permission ke admin
        $admin->permissions()->sync(Permission::all()->pluck('id')->toArray());

        // ===== Menus =====
        $dashboard = Menu::create([
            'title' => 'Dashboard',
            'icon' => 'bi bi-speedometer2',
            'route' => 'dashboard',
            'order' => 1,
        ]);

        $userMenu = Menu::create([
            'title' => 'User Management',
            'icon' => 'bi bi-person',
            'order' => 2,
        ]);

        Menu::create([
            'title' => 'Users',
            'icon' => 'bi bi-person',
            'route' => 'users.index',
            'parent_id' => $userMenu->id,
            'order' => 1,
        ]);

        Menu::create([
            'title' => 'Tambah User',
            'route' => 'users.create',
            'parent_id' => $userMenu->id,
            'order' => 2,
        ]);

        // Role akses menu
        $admin->menus()->sync(Menu::all()->pluck('id')->toArray());

        // ===== Create default admin user =====
        $user = User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role_id' => $admin->id,
        ]);
    }
}
