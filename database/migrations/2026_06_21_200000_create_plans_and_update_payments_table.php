<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    public function up(): void
    {
        // 1. Create plans table
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('price', 12, 2);
            $table->integer('duration_days');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 2. Create settings table for global configurations
        Schema::create('settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->text('value')->nullable();
            $table->timestamps();
        });

        // 3. Modify payments table to match requirements
        Schema::table('payments', function (Blueprint $table) {
            $table->foreignId('plan_id')->nullable()->constrained('plans')->onDelete('set null');
            $table->string('invoice_number')->nullable()->unique();
            $table->timestamp('paid_requested_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users')->onDelete('set null');
            $table->text('notes')->nullable();
        });

        // 4. Seed initial subscription plans
        DB::table('plans')->insert([
            [
                'name' => 'Starter',
                'price' => 99000.00,
                'duration_days' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Growth',
                'price' => 199000.00,
                'duration_days' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pro',
                'price' => 299000.00,
                'duration_days' => 30,
                'is_active' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        // 5. Seed default settings (Instructions & QRIS image path)
        DB::table('settings')->insert([
            [
                'key' => 'qris_image_path',
                'value' => 'assets/img/qris.png', // Fallback to existing public asset image path
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'payment_instructions',
                'value' => "Petunjuk Transfer:\n1. Scan QRIS merchant UBARPAY di atas.\n2. Masukkan nominal pembayaran tepat sesuai dengan harga paket yang dipilih.\n3. Selesaikan transaksi di aplikasi e-wallet / banking Anda.\n4. Unggah bukti pembayaran pada form di bawah untuk konfirmasi.",
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 6. Create platform admin menus for SaaS management
        $parentMenuId = DB::table('menus')->insertGetId([
            'title' => 'SaaS Management',
            'icon' => 'credit-card',
            'route' => null,
            'parent_id' => null,
            'order' => 10,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $subMenu1Id = DB::table('menus')->insertGetId([
            'title' => 'Persetujuan Pembayaran',
            'icon' => null,
            'route' => 'admin.payments.index',
            'parent_id' => $parentMenuId,
            'order' => 1,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $subMenu2Id = DB::table('menus')->insertGetId([
            'title' => 'Paket & QRIS',
            'icon' => null,
            'route' => 'admin.plans.index',
            'parent_id' => $parentMenuId,
            'order' => 2,
            'is_active' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Assign these menus to the Admin role
        $adminRole = DB::table('roles')->where('name', 'Admin')->first();
        if ($adminRole) {
            DB::table('menu_roles')->insert([
                ['menu_id' => $parentMenuId, 'role_id' => $adminRole->id],
                ['menu_id' => $subMenu1Id, 'role_id' => $adminRole->id],
                ['menu_id' => $subMenu2Id, 'role_id' => $adminRole->id],
            ]);
        }
    }

    public function down(): void
    {
        // Remove menu roles association
        $menus = DB::table('menus')
            ->whereIn('route', ['admin.payments.index', 'admin.plans.index'])
            ->orWhere('title', 'SaaS Management')
            ->get();
        
        $menuIds = $menus->pluck('id')->toArray();
        if (!empty($menuIds)) {
            DB::table('menu_roles')->whereIn('menu_id', $menuIds)->delete();
            DB::table('menus')->whereIn('id', $menuIds)->delete();
        }

        // Drop tables and alter payments table back
        Schema::table('payments', function (Blueprint $table) {
            $table->dropForeign(['plan_id']);
            $table->dropForeign(['approved_by']);
            $table->dropColumn(['plan_id', 'invoice_number', 'paid_requested_at', 'approved_at', 'approved_by', 'notes']);
        });

        Schema::dropIfExists('settings');
        Schema::dropIfExists('plans');
    }
};
