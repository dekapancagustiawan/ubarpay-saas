<?php

namespace Tests\Feature;

use App\Models\Apotek;
use App\Models\License;
use App\Models\Payment;
use App\Models\InAppNotification;
use App\Models\User;
use App\Models\Role;
use App\Models\Menu;
use App\Services\ApotekContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class SaaSModuleTest extends TestCase
{
    use RefreshDatabase;

    protected User $tenantAdmin;
    protected User $superAdmin;
    protected Apotek $apotek;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Create/Retrieve Roles
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $tenantAdminRole = Role::firstOrCreate(['name' => 'Tenant Admin']);

        // 2. Create/Retrieve Menus
        $dashboardMenu = Menu::firstOrCreate(
            ['route' => 'dashboard'],
            [
                'title' => 'Dashboard',
                'icon' => 'home',
                'order' => 1,
                'is_active' => true
            ]
        );
        $tenantAdminRole->menus()->syncWithoutDetaching([$dashboardMenu->id]);

        $companyProfileMenu = Menu::firstOrCreate(
            ['route' => 'company-profile.edit'],
            [
                'title' => 'Company Profile',
                'icon' => 'file-text',
                'order' => 2,
                'is_active' => true
            ]
        );
        $tenantAdminRole->menus()->syncWithoutDetaching([$companyProfileMenu->id]);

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

        // 4. Create Apotek and link to Tenant Admin
        $this->apotek = Apotek::create([
            'name' => 'Test Apotek',
            'slug' => 'test-apotek',
        ]);
        $this->tenantAdmin->apoteks()->attach($this->apotek->id, ['role' => 'owner']);
        $this->superAdmin->apoteks()->attach($this->apotek->id, ['role' => 'staff']); // Link for active.apotek resolution
    }

    public function test_trial_automatically_created_if_missing()
    {
        session(['active_apotek_id' => $this->apotek->id]);

        $this->actingAs($this->tenantAdmin)->get('/dashboard');

        // Check if a trial license was created automatically
        $license = License::where('apotek_id', $this->apotek->id)->first();
        $this->assertNotNull($license);
        $this->assertEquals('trial', $license->status);
        $this->assertNotNull($license->trial_ends_at);
    }

    public function test_expired_license_blocks_operational_modules_but_allows_settings_and_billing()
    {
        session(['active_apotek_id' => $this->apotek->id]);

        // Create expired trial license
        License::create([
            'apotek_id' => $this->apotek->id,
            'status' => 'trial',
            'trial_started_at' => now()->subDays(40),
            'trial_ends_at' => now()->subDays(1),
        ]);

        // Accessing dashboard should be redirected to billing index
        $response = $this->actingAs($this->tenantAdmin)->get('/dashboard');
        $response->assertRedirect(route('billing.index'));

        // Accessing billing and company-profile should be allowed
        $responseBilling = $this->actingAs($this->tenantAdmin)->get(route('billing.index'));
        $responseBilling->assertStatus(200);

        $responseProfile = $this->actingAs($this->tenantAdmin)->get(route('company-profile.edit'));
        $responseProfile->assertStatus(200);
    }

    public function test_suspended_license_blocks_everything_except_billing()
    {
        session(['active_apotek_id' => $this->apotek->id]);

        // Create suspended license
        License::create([
            'apotek_id' => $this->apotek->id,
            'status' => 'suspended',
            'trial_started_at' => now()->subDays(10),
            'trial_ends_at' => now()->addDays(20),
        ]);

        // Accessing dashboard should be redirected to billing
        $response = $this->actingAs($this->tenantAdmin)->get('/dashboard');
        $response->assertRedirect(route('billing.index'));

        // Accessing company profile should be redirected to billing as well (blocked!)
        $responseProfile = $this->actingAs($this->tenantAdmin)->get(route('company-profile.edit'));
        $responseProfile->assertRedirect(route('billing.index'));

        // Accessing billing index is allowed
        $responseBilling = $this->actingAs($this->tenantAdmin)->get(route('billing.index'));
        $responseBilling->assertStatus(200);
    }

    public function test_qris_checkout_and_admin_approval_flow()
    {
        Storage::fake('public');
        session(['active_apotek_id' => $this->apotek->id]);

        // Create standard plan
        $plan = \App\Models\Plan::create([
            'name' => 'Standard Plan',
            'price' => 150000,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        // Create expired license
        $license = License::create([
            'apotek_id' => $this->apotek->id,
            'status' => 'trial',
            'trial_started_at' => now()->subDays(31),
            'trial_ends_at' => now()->subDays(1),
        ]);

        // 1. Select plan (creates draft invoice)
        $responseSelect = $this->actingAs($this->tenantAdmin)->post(route('billing.select-plan'), [
            'plan_id' => $plan->id,
        ]);
        $responseSelect->assertRedirect(route('billing.index'));

        // 2. Submit payment receipt (transitions to pending)
        $file = UploadedFile::fake()->image('receipt.jpg');
        $response = $this->actingAs($this->tenantAdmin)->post(route('billing.pay'), [
            'payment_receipt' => $file,
        ]);
        $response->assertRedirect(route('billing.index'));

        $payment = Payment::where('apotek_id', $this->apotek->id)->where('status', 'pending')->first();
        $this->assertNotNull($payment);
        $this->assertEquals('pending', $payment->status);
        $this->assertEquals('Standard Plan', $payment->plan_name);

        // 2.5 Admin views pending payments page (checks counters and owner name)
        $responseAdminView = $this->actingAs($this->superAdmin)->get(route('admin.payments.index'));
        $responseAdminView->assertStatus(200);
        $responseAdminView->assertSee('Pending Approval');
        $responseAdminView->assertSee('Approved Today');
        $responseAdminView->assertSee('Rejected Today');
        $responseAdminView->assertSee('Monthly Revenue');
        $responseAdminView->assertSee('Tenant Admin User');

        // 3. Admin approves payment
        $responseApprove = $this->actingAs($this->superAdmin)->post(route('admin.payments.approve', $payment->id));
        $responseApprove->assertRedirect(route('admin.payments.index'));

        // Verify payment is approved
        $payment->refresh();
        $this->assertEquals('approved', $payment->status);

        // Verify license is active
        $license->refresh();
        $this->assertEquals('active', $license->status);
        $this->assertEquals('Standard Plan', $license->plan_name);
        $this->assertNotNull($license->subscription_ends_at);

        // Verify notification generated
        $notification = InAppNotification::where('apotek_id', $this->apotek->id)
            ->where('title', 'Pembayaran Disetujui')
            ->first();
        $this->assertNotNull($notification);
        $this->assertEquals('Pembayaran Disetujui', $notification->title);
    }

    public function test_qris_checkout_and_admin_rejection_flow()
    {
        Storage::fake('public');
        session(['active_apotek_id' => $this->apotek->id]);

        // Create standard plan
        $plan = \App\Models\Plan::create([
            'name' => 'Standard Plan',
            'price' => 150000,
            'duration_days' => 30,
            'is_active' => true,
        ]);

        // Create expired license
        $license = License::create([
            'apotek_id' => $this->apotek->id,
            'status' => 'trial',
            'trial_started_at' => now()->subDays(31),
            'trial_ends_at' => now()->subDays(1),
        ]);

        // 1. Select plan (creates draft invoice)
        $this->actingAs($this->tenantAdmin)->post(route('billing.select-plan'), [
            'plan_id' => $plan->id,
        ]);

        // 2. Submit payment receipt (transitions to pending)
        $file = UploadedFile::fake()->image('receipt.jpg');
        $this->actingAs($this->tenantAdmin)->post(route('billing.pay'), [
            'payment_receipt' => $file,
        ]);

        $payment = Payment::where('apotek_id', $this->apotek->id)->where('status', 'pending')->first();
        $this->assertNotNull($payment);

        // 3. Admin rejects payment with notes
        $responseReject = $this->actingAs($this->superAdmin)->post(route('admin.payments.reject', $payment->id), [
            'notes' => 'Bukti transfer tidak valid atau kurang jelas.',
        ]);
        $responseReject->assertRedirect(route('admin.payments.index'));

        // Verify payment is rejected and notes are saved
        $payment->refresh();
        $this->assertEquals('rejected', $payment->status);
        $this->assertEquals('Bukti transfer tidak valid atau kurang jelas.', $payment->notes);

        // Verify license remains unchanged (expired / trial)
        $license->refresh();
        $this->assertEquals('trial', $license->status);

        // Verify notification generated
        $notification = InAppNotification::where('apotek_id', $this->apotek->id)
            ->where('title', 'Pembayaran Ditolak')
            ->first();
        $this->assertNotNull($notification);
        $this->assertStringContainsString('Bukti transfer tidak valid atau kurang jelas', $notification->message);
    }

    public function test_daily_scheduler_transitions_and_notifies()
    {
        // 1. Create a trial license expiring in 7 days
        $lic7 = License::create([
            'apotek_id' => $this->apotek->id,
            'status' => 'trial',
            'trial_started_at' => now()->subDays(23),
            'trial_ends_at' => now()->addDays(7),
        ]);

        // Run command
        $this->artisan('app:check-licenses')
            ->assertExitCode(0);

        // Check that 7-day notification was generated
        $notif = InAppNotification::where('apotek_id', $this->apotek->id)
            ->where('title', 'Lisensi Berakhir dalam 7 Hari')
            ->first();
        $this->assertNotNull($notif);

        // 2. Set ends_at to past (expired)
        $lic7->update([
            'trial_ends_at' => now()->subDays(1),
        ]);

        // Run command again
        $this->artisan('app:check-licenses')
            ->assertExitCode(0);

        // Verify license status changed to expired
        $lic7->refresh();
        $this->assertEquals('expired', $lic7->status);

        // Verify expiration notification was generated
        $notifExp = InAppNotification::where('apotek_id', $this->apotek->id)
            ->where('title', 'Lisensi Telah Berakhir')
            ->first();
        $this->assertNotNull($notifExp);
    }
}
