<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Menu;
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
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);

        // Roles
        $admin = Role::create(['name' => 'Admin']);
        $staff = Role::create(['name' => 'Staff']);

        // User Admin
        $adminUser = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $admin->id,
        ]);

        // Menu Structure
        $dashboard = Menu::create([
            'title' => 'Dashboard',
            'icon' => 'bi bi-speedometer2',
            'route' => 'dashboard',
            'order' => 1,
        ]);

        $userMgmt = Menu::create([
            'title' => 'User Management',
            'icon' => 'fa-solid fa-users',
            'order' => 2,
        ]);

        $users = Menu::create([
            'title' => 'Users',
            'route' => 'users.index',
            'parent_id' => $userMgmt->id,
            'order' => 1,
        ]);

        $roles = Menu::create([
            'title' => 'Roles',
            'route' => 'roles.index',
            'parent_id' => $userMgmt->id,
            'order' => 2,
        ]);

        $menus = Menu::create([
            'title' => 'Menus',
            'route' => 'menus.index',
            'parent_id' => $userMgmt->id,
            'order' => 3,
        ]);

        // Assign menus ke Admin
        $admin->menus()->attach([$dashboard->id, $userMgmt->id, $users->id, $roles->id, $menus->id]);

        // Assign menu terbatas ke Staff
        $staff->menus()->attach([$dashboard->id]);
    }
}
