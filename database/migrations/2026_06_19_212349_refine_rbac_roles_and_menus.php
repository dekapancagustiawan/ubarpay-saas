<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use App\Models\Role;
use App\Models\Menu;
use App\Models\User;

return new class extends Migration {
    public function up(): void
    {
        $tenantAdmin = Role::where('name', 'Staff')->first();
        if ($tenantAdmin) {
            $tenantAdmin->name = 'Tenant Admin';
            $tenantAdmin->save();
        } else {
            $tenantAdmin = Role::create(['name' => 'Tenant Admin']);
        }

        $allowedRoutes = [
            'dashboard',
            'user.setting',
            'user.update.setting',
        ];
        
        $allowedPrefixes = [
            'obat', 
            'stok', 
            'supplier', 
            'transaksi', 
            'laporan', 
            'customers', 
            'kategori-obat',
            'transaksi-obat',
            'monitoring',
        ];

        $menusToSync = Menu::whereIn('route', $allowedRoutes)
            ->orWhere(function ($query) use ($allowedPrefixes) {
                foreach ($allowedPrefixes as $prefix) {
                    $query->orWhere('route', 'like', $prefix . '.%');
                }
            })
            ->get();
            
        $menuIds = $menusToSync->pluck('id')->toArray();
        $parentIds = $menusToSync->pluck('parent_id')->filter()->unique()->toArray();
        
        // Ensure root parents are also included (e.g. Sales, Service, Analytics)
        $rootParentIds = Menu::whereIn('id', $parentIds)->pluck('parent_id')->filter()->unique()->toArray();
        
        $allMenuIds = array_unique(array_merge($menuIds, $parentIds, $rootParentIds));
        
        $tenantAdmin->menus()->sync($allMenuIds);

        User::whereNull('role_id')->update(['role_id' => $tenantAdmin->id]);
    }

    public function down(): void
    {
        $tenantAdmin = Role::where('name', 'Tenant Admin')->first();
        if ($tenantAdmin) {
            $tenantAdmin->name = 'Staff';
            $tenantAdmin->save();
        }
    }
};
