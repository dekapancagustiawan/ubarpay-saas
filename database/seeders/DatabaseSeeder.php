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
        $admin = Role::updateOrCreate(['name' => 'Admin']);
        $staff = Role::updateOrCreate(['name' => 'Staff']);

        // User Admin
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                // 'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role_id' => $admin->id,
            ]);

        // Menu Structure
        $dashboard = Menu::updateOrCreate(
            ['route' => 'dashboard'],
            [
                'title' => 'Dashboard',
                'icon' => 'home',
                // 'route' => 'dashboard',
                'order' => 1,
            ]);

        $userMgmt = Menu::updateOrCreate(
            ['title' => 'User Management'],
            [
                // 'title' => 'User Management',
                'icon' => 'user',
                'order' => 2,
            ]);

        $data_master = Menu::updateOrCreate(
            ['title' => 'Data Master'],
            [
                // 'title' => 'Data Master',
                'icon' => 'database',
                'order' => 2,
            ]);

        $managementStok = Menu::updateOrCreate(
            ['title' => 'Management Obat & Stok'],
            [
                // 'title' => 'Management Obat & Stok',
                'icon' => 'monitor',
                'order' => 2,
            ]);

        $laporan = Menu::updateOrCreate(
            ['title' => 'Laporan'],
            [
                // 'title' => 'Laporan',
                'icon' => 'monitor',
                'order' => 5,
            ]);

        $users_index = Menu::updateOrCreate(
            ['route' => 'users.index'],
            [
                'title' => 'Users',
                'parent_id' => $userMgmt->id,
                'order' => 1,
            ]);

        $roles_index = Menu::updateOrCreate(
            ['route' => 'roles.index'],
            [
                'title' => 'Roles',
                'parent_id' => $userMgmt->id,
                'order' => 2,
            ]);

        $menus_index = Menu::updateOrCreate(
            ['route' => 'menus.index'],
            [
                'title' => 'Menus',
                'parent_id' => $userMgmt->id,
                'order' => 3,
            ]);

        $menus_store = Menu::updateOrCreate(
            ['route' => 'menus.store'],
            [
                'title' => 'Fungsi Tambah Menu',
                // 'route' => 'menus.store',
                'parent_id' => $userMgmt->id,
                'order' => 3,
                'is_active' => false
            ]);

        $menus_create = Menu::updateOrCreate(
            ['route' => 'menus.create'],
            [
                'title' => 'View Tambah Menu',
                // 'route' => 'menus.create',
                'parent_id' => $userMgmt->id,
                'order' => 3,
                'is_active' => false
            ]);

        $menus_update = Menu::updateOrCreate(
            ['route' => 'menus.update'],
            [
                'title' => 'Fungsi Update Menu',
                // 'route' => 'menus.update',
                'parent_id' => $userMgmt->id,
                'order' => 3,
                'is_active' => false
            ]);

        $menus_edit = Menu::updateOrCreate(
            ['route' => 'menus.edit'],
            [
                'title' => 'View Edit Menu',
                // 'route' => 'menus.edit',
                'parent_id' => $userMgmt->id,
                'order' => 3,
                'is_active' => false
            ]);

        $menus_destroy = Menu::updateOrCreate(['route' => 'menus.destroy'], [
            'title' => 'Fungsi Hapus Menu',
            // 'route' => 'menus.destroy',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        // user
        $users_store = Menu::updateOrCreate(['route' => 'users.store'], [
            'title' => 'Fungsi Tambah User',
            // 'route' => 'users.store',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $users_create = Menu::updateOrCreate(['route' => 'users.create'], [
            'title' => 'View Tambah User',
            // 'route' => 'users.create',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $users_update = Menu::updateOrCreate(['route' => 'users.update'], [
            'title' => 'Fungsi Update User',
            // 'route' => 'users.update',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $users_edit = Menu::updateOrCreate(['route' => 'users.edit'], [
            'title' => 'View Edit User',
            // 'route' => 'users.edit',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $users_destroy = Menu::updateOrCreate(['route' => 'users.destroy'], [
            'title' => 'Fungsi Hapus User',
            // 'route' => 'users.destroy',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        // ROLES
        $roles_store = Menu::updateOrCreate(['route' => 'roles.store'], [
            'title' => 'Fungsi Tambah Role',
            // 'route' => 'roles.store',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $roles_create = Menu::updateOrCreate(['route' => 'roles.create'], [
            'title' => 'View Tambah Role',
            // 'route' => 'roles.create',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $roles_update = Menu::updateOrCreate(['route' => 'roles.update'], [
            'title' => 'Fungsi Update Role',
            // 'route' => 'roles.update',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $roles_edit = Menu::updateOrCreate(['route' => 'roles.edit'], [
            'title' => 'View Edit Role',
            // 'route' => 'roles.edit',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        $roles_destroy = Menu::updateOrCreate(['route' => 'roles.destroy'], [
            'title' => 'Fungsi Hapus Role',
            // 'route' => 'roles.destroy',
            'parent_id' => $userMgmt->id,
            'order' => 3,
            'is_active' => false
        ]);

        
        // customer
        $customers_index = Menu::updateOrCreate(['route' => 'customers.index'], [
            'title' => 'Customer',
            // 'route' => 'customers.index',
            'parent_id' => $data_master->id,
            'order' => 1,
        ]);

        $customers_store = Menu::updateOrCreate(['route' => 'customers.store'], [
            'title' => 'Fungsi Tambah Customer',
            // 'route' => 'customers.store',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $customers_create = Menu::updateOrCreate(['route' => 'customers.create'], [
            'title' => 'View Tambah Customer',
            // 'route' => 'customers.create',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $customers_update = Menu::updateOrCreate(['route' => 'customers.update'], [
            'title' => 'Fungsi Update Customer',
            // 'route' => 'customers.update',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $customers_edit = Menu::updateOrCreate(['route' => 'customers.edit'], [
            'title' => 'View Edit Customer',
            // 'route' => 'customers.edit',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $customers_destroy = Menu::updateOrCreate( ['route' => 'customers.destroy'], [
            'title' => 'Fungsi Hapus Customer',
            // 'route' => 'customers.destroy',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        // Supplier
        $supplier_index = Menu::updateOrCreate(['route' => 'supplier.index'], [
            'title' => 'Supplier',
            // 'route' => 'supplier.index',
            'parent_id' => $data_master->id,
            'order' => 1,
        ]);

        $supplier_store = Menu::updateOrCreate(['route' => 'supplier.store'], [
            'title' => 'Fungsi Tambah Supplier',
            // 'route' => 'supplier.store',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $supplier_create = Menu::updateOrCreate(['route' => 'supplier.create'], [
            'title' => 'View Tambah Supplier',
            // 'route' => 'supplier.create',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $supplier_update = Menu::updateOrCreate(['route' => 'supplier.update'], [
            'title' => 'Fungsi Update Supplier',
            // 'route' => 'supplier.update',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $supplier_edit = Menu::updateOrCreate(['route' => 'supplier.edit'], [
            'title' => 'View Edit Supplier',
            // 'route' => 'supplier.edit',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $supplier_destroy = Menu::updateOrCreate(['route' => 'supplier.destroy'], [
            'title' => 'Fungsi Hapus Supplier',
            // 'route' => 'supplier.destroy',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        //Kategori
        $kategoriobat_index = Menu::updateOrCreate(['route' => 'kategori-obat.index'], [
            'title' => 'Kategori',
            // 'route' => 'kategori-obat.index',
            'parent_id' => $data_master->id,
            'order' => 1,
        ]);

        $kategoriobat_store = Menu::updateOrCreate(['route' => 'kategori-obat.store'], [
            'title' => 'Fungsi Tambah Kategori',
            // 'route' => 'kategori-obat.store',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $kategoriobat_create = Menu::updateOrCreate(['route' => 'kategori-obat.create'], [
            'title' => 'View Tambah Kategori',
            // 'route' => 'kategori-obat.create',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $kategoriobat_update = Menu::updateOrCreate(['route' => 'kategori-obat.update'], [
            'title' => 'Fungsi Update Kategori',
            // 'route' => 'kategori-obat.update',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $kategoriobat_edit = Menu::updateOrCreate(['route' => 'kategori-obat.edit'], [
            'title' => 'View Edit Kategori',
            // 'route' => 'kategori-obat.edit',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        $kategoriobat_destroy = Menu::updateOrCreate(['route' => 'kategori-obat.destroy'], [
            'title' => 'Fungsi Hapus Kategori',
            // 'route' => 'kategori-obat.destroy',
            'parent_id' => $data_master->id,
            'order' => 3,
            'is_active' => false
        ]);

        // monioring
        $monitoring_index = Menu::updateOrCreate(['route' => 'monitoring.index'], [
            'title' => 'Monitoring Stok & Kadaluarsa',
            // 'route' => 'monitoring.index',
            'parent_id' => $managementStok->id,
            'order' => 1,
        ]);

        // view
        $stok_index = Menu::updateOrCreate(['route' => 'stok.index'], [
            'title' => 'Stok',
            // 'route' => 'stok.index',
            'parent_id' => $managementStok->id,
            'order' => 3,
        ]);

        $stok_masuk = Menu::updateOrCreate(['route' => 'stok.masuk'], [
            'title' => 'View Masuk Stok',
            // 'route' => 'stok.masuk',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        $stok_keluar = Menu::updateOrCreate(['route' => 'stok.keluar'], [
            'title' => 'View Stok Keluar',
            'icon' => 'monitor',
            // 'route' => 'stok.keluar',
            'order' => 6,
            'is_active' => false
        ]);

        $aktivitas = Menu::updateOrCreate(['route' => 'aktivitas.index'], [
            'title' => 'Aktivitas',
            'icon' => 'user',
            // 'route' => 'aktivitas.index',
            'order' => 7,
        ]);

        // fungsi stok masuk
        $stok_masuk_store = Menu::updateOrCreate(['route' => 'stok.storeMasuk'], [
            'title' => 'Fungsi Masuk Stok',
            // 'route' => 'stok.storeMasuk',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        // fungsi stok keluar
        $stok_keluar_store = Menu::updateOrCreate(['route' => 'transaksi-obat.store'], [
            'title' => 'Fungsi Keluar Stok',
            // 'route' => 'transaksi-obat.store',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        // fungsi cetak
        $stok_cetak = Menu::updateOrCreate(['route' => 'transaksi-obat.cetak'], [
            'title' => 'Fungsi Cetak Stok',
            // 'route' => 'transaksi-obat.cetak',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        // produk CRUD
        $produk_index = Menu::updateOrCreate(['route' => 'obat.index'], [
            'title' => 'Produk',
            // 'route' => 'obat.index',
            'parent_id' => $managementStok->id,
            'order' => 1,
        ]);

        $produk_store = Menu::updateOrCreate(['route' => 'obat.store'], [
            'title' => 'Fungsi Tambah Produk',
            // 'route' => 'obat.store',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        $produk_create = Menu::updateOrCreate(['route' => 'obat.create'], [
            'title' => 'View Tambah Produk',
            // 'route' => 'obat.create',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        $produk_update = Menu::updateOrCreate(['route' => 'obat.update'], [
            'title' => 'Fungsi Update Produk',
            // 'route' => 'obat.update',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        $produk_edit = Menu::updateOrCreate(['route' => 'obat.edit'], [
            'title' => 'View Edit Produk',
            // 'route' => 'obat.edit',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        $produk_destroy = Menu::updateOrCreate(['route' => 'obat.destroy'], [
            'title' => 'Fungsi Hapus Produk',
            // 'route' => 'obat.destroy',
            'parent_id' => $managementStok->id,
            'order' => 3,
            'is_active' => false
        ]);

        $laporan_penjualan_index = Menu::updateOrCreate(['route' => 'laporan.penjualan'], [
            'title' => 'Laporan Penjualan',
            // 'route' => 'laporan.penjualan',
            'parent_id' => $laporan->id,
            'order' => 1,
        ]);

        $laporan_penjualan_pdf = Menu::updateOrCreate(['route' => 'laporan.penjualan.pdf'], [
            'title' => 'Fungsi Laporan Penjualan PDF',
            // 'route' => 'laporan.penjualan.pdf',
            'parent_id' => $laporan->id,
            'order' => 1,
            'is_active' => false
        ]);

        $laporan_penjualan_excel = Menu::updateOrCreate(['route' => 'laporan.penjualan.excel'], [
            'title' => 'Fungsi Laporan Penjualan Excel',
            // 'route' => 'laporan.penjualan.excel',
            'parent_id' => $laporan->id,
            'order' => 1,
            'is_active' => false
        ]);

        $laporan_pembelian_index = Menu::updateOrCreate(['route' => 'laporan.pembelian'], [
            'title' => 'Laporan Pembelian',
            // 'route' => 'laporan.pembelian',
            'parent_id' => $laporan->id,
            'order' => 1,
        ]);

        $laporan_pembelian_pdf = Menu::updateOrCreate(['route' => 'laporan.pembelian.pdf'], [
            'title' => 'Fungsi Laporan Pembelian PDF',
            // 'route' => 'laporan.pembelian.pdf',
            'parent_id' => $laporan->id,
            'order' => 1,
            'is_active' => false
        ]);

        $laporan_pembelian_excel = Menu::updateOrCreate(['route' => 'laporan.pembelian.excel'], [
            'title' => 'Fungsi Laporan Pembelian Excel',
            // 'route' => 'laporan.pembelian.excel',
            'parent_id' => $laporan->id,
            'order' => 1,
            'is_active' => false
        ]);

        $laporan_stok_index = Menu::updateOrCreate(['route' => 'laporan.stok'], [
            'title' => 'Laporan Stok',
            // 'route' => 'laporan.stok',
            'parent_id' => $laporan->id,
            'order' => 1,
        ]);

        $laporan_stok_pdf = Menu::updateOrCreate(['route' => 'laporan.stok.pdf'],[
            'title' => 'Fungsi Laporan Stok PDF',
            // 'route' => 'laporan.stok.pdf',
            'parent_id' => $laporan->id,
            'order' => 1,
            'is_active' => false
        ]);

        $laporan_stok_excel = Menu::updateOrCreate(['route' => 'laporan.stok.excel'], [
            'title' => 'Fungsi Laporan Stok Excel',
            // 'route' => 'laporan.stok.excel',
            'parent_id' => $laporan->id,
            'order' => 1,
            'is_active' => false
        ]);

        $laporan_laba_rugi_index = Menu::updateOrCreate(['route' => 'laporan.laba_rugi'], [
            'title' => 'Laporan laba rugi',
            // 'route' => 'laporan.laba_rugi',
            'parent_id' => $laporan->id,
            'order' => 1,
        ]);

        $laporan_laba_rugi_pdf = Menu::updateOrCreate(['route' => 'laporan.laba_rugi.pdf'], [
            'title' => 'Fungsi Laporan laba rugi PDF',
            // 'route' => 'laporan.laba_rugi.pdf',
            'parent_id' => $laporan->id,
            'order' => 1,
            'is_active' => false
        ]);

        $transaksi_index = Menu::updateOrCreate(['route' => 'transaksi.index'], [
            'title' => 'Transaksi',
            'icon' => 'monitor',
            // 'route' => 'transaksi.index',
            'order' => 6,
        ]);

        $transaksi_detail = Menu::updateOrCreate(['route' => 'transaksi.detail'], [
            'title' => 'View Transaksi Detail',
            'icon' => 'monitor',
            // 'route' => 'transaksi.detail',
            'order' => 6,
            'is_active' => false
        ]);

        $setting_index = Menu::updateOrCreate(['route' => 'user.setting'], [
            'title' => 'Pengaturan',
            'order' => 1,
            'is_active' => false
        ]);

        $setting_update = Menu::updateOrCreate(['route' => 'user.update.setting'], [
            'title' => 'Fungsi Update Setting',
            'parent_id' => $setting_index->id,
            'order' => 3,
            'is_active' => false
        ]);

        // Assign menus ke Admin
        $admin->menus()->syncWithoutDetaching([$dashboard->id, $setting_index->id, $userMgmt->id, $data_master->id, $managementStok->id, $laporan->id,
            $users_index->id, 
            $users_store->id,
            $users_create->id,
            $users_update->id,
            $users_edit->id,
            $users_destroy->id,

            $menus_index->id,
            $menus_store->id,
            $menus_create->id,
            $menus_update->id,
            $menus_edit->id,
            $menus_destroy->id,

            $roles_index->id,
            $roles_store->id,
            $roles_create->id,
            $roles_update->id,
            $roles_edit->id,
            $roles_destroy->id,

            $customers_index->id,
            $customers_store->id,
            $customers_create->id,
            $customers_update->id,
            $customers_edit->id,
            $customers_destroy->id,

            $supplier_index->id,
            $supplier_store->id,
            $supplier_create->id,
            $supplier_update->id,
            $supplier_edit->id,
            $supplier_destroy->id,

            $kategoriobat_index->id,
            $kategoriobat_store->id,
            $kategoriobat_create->id,
            $kategoriobat_update->id,
            $kategoriobat_edit->id,
            $kategoriobat_destroy->id,

            $monitoring_index->id,
            $stok_index->id,
            $stok_masuk->id,
            $stok_keluar->id,
            $stok_masuk_store->id,
            $stok_keluar_store->id,
            $stok_cetak->id,

            $produk_index->id,
            $produk_store->id,
            $produk_create->id,
            $produk_update->id,
            $produk_edit->id,
            $produk_destroy->id,

            $aktivitas->id,

            $laporan_penjualan_index->id,
            $laporan_penjualan_pdf->id,
            $laporan_penjualan_excel->id,

            $laporan_pembelian_index->id,
            $laporan_pembelian_pdf->id,
            $laporan_pembelian_excel->id,

            $laporan_stok_index->id,
            $laporan_stok_pdf->id,
            $laporan_stok_excel->id,

            $laporan_laba_rugi_index->id,
            $laporan_laba_rugi_pdf->id,

            $transaksi_index->id,
            $transaksi_detail->id,

            $setting_update->id
        ]);

        // Assign menu terbatas ke Staff
        $staff->menus()->syncWithoutDetaching([$dashboard->id, $setting_index->id, $setting_update->id]);
    }
}
