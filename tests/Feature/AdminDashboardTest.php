<?php

namespace Tests\Feature;

use App\Models\Apotek;
use App\Models\License;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\User;
use App\Models\Role;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected User $tenantAdmin;
    protected User $superAdmin;
    protected Apotek $apotek;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $tenantAdminRole = Role::firstOrCreate(['name' => 'Tenant Admin']);

        // 2. Create Menus
        $dashboardMenu = Menu::firstOrCreate(
            ['route' => 'dashboard'],
            ['title' => 'Dashboard', 'icon' => 'home', 'order' => 1, 'is_active' => true]
        );
        $adminDashboardMenu = Menu::firstOrCreate(
            ['route' => 'admin.dashboard'],
            ['title' => 'Admin Dashboard', 'icon' => 'home', 'order' => 1, 'is_active' => true]
        );

        $adminRole->menus()->sync([$dashboardMenu->id, $adminDashboardMenu->id]);
        $tenantAdminRole->menus()->sync([$dashboardMenu->id]);

        // 3. Create Users
        $this->tenantAdmin = User::create([
            'name' => 'Tenant Admin User',
            'email' => 'tenant@example.com',
            'password' => Hash::make('password'),
            'role_id' => $tenantAdminRole->id,
        ]);

        $this->superAdmin = User::create([
            'name' => 'Super Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role_id' => $adminRole->id,
        ]);

        // 4. Create Apotek and link
        $this->apotek = Apotek::create([
            'name' => 'Test Apotek',
            'slug' => 'test-apotek',
        ]);
        $this->tenantAdmin->apoteks()->attach($this->apotek->id, ['role' => 'owner']);
        $this->superAdmin->apoteks()->attach($this->apotek->id, ['role' => 'staff']);
    }

    public function test_dashboard_redirects_platform_admin_to_admin_dashboard()
    {
        session(['active_apotek_id' => $this->apotek->id]);

        // Log in as Super Admin and hit /dashboard
        $response = $this->actingAs($this->superAdmin)->get('/dashboard');

        // Should redirect to /admin/dashboard
        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_platform_admin_can_access_admin_dashboard()
    {
        session(['active_apotek_id' => $this->apotek->id]);

        // Access admin dashboard as Super Admin
        $response = $this->actingAs($this->superAdmin)->get(route('admin.dashboard'));
        $response->assertStatus(200);
        $response->assertSee('Monitoring Platform UbarPay');
        $response->assertSee('Total Terdaftar');
    }

    public function test_tenant_admin_cannot_access_admin_dashboard()
    {
        session(['active_apotek_id' => $this->apotek->id]);

        // Access admin dashboard as Tenant Admin
        $response = $this->actingAs($this->tenantAdmin)->get(route('admin.dashboard'));
        
        // Should get access denied (403)
        $response->assertStatus(403);
    }

    public function test_platform_admin_can_toggle_suspend_status()
    {
        session(['active_apotek_id' => $this->apotek->id]);

        // Create an active license
        $license = License::create([
            'apotek_id' => $this->apotek->id,
            'status' => 'active',
            'subscription_started_at' => now(),
            'subscription_ends_at' => now()->addDays(30),
        ]);

        // 1. Suspend it
        $response = $this->actingAs($this->superAdmin)->post(route('admin.apoteks.toggle-status', $this->apotek->id));
        $response->assertRedirect();
        
        $license->refresh();
        $this->assertEquals('suspended', $license->status);

        // 2. Unsuspend it
        $response2 = $this->actingAs($this->superAdmin)->post(route('admin.apoteks.toggle-status', $this->apotek->id));
        $response2->assertRedirect();
        
        $license->refresh();
        $this->assertEquals('active', $license->status);
    }
}
