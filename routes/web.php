<?php

use App\Http\Controllers\AktivitasController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriObatController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\StokController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('landing.index');
})->name('landing');

Route::middleware('throttle:login')->group(function () {
    // Auth manual
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('masuk.aplikasi');
    Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

    // Registration CTA alias — redirects to login (Google OAuth is the registration flow)
    Route::get('/register', [AuthController::class, 'showLogin'])->name('register');

    // Google Auth
    Route::get('/auth/google', [\App\Http\Controllers\Auth\GoogleController::class, 'redirect'])->name('google.login');
    Route::get('/auth/google/callback', [\App\Http\Controllers\Auth\GoogleController::class, 'callback']);
});

Route::middleware('auth', 'active.apotek', 'check.role', 'check.license', 'activity')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/company-profile', [App\Http\Controllers\CompanyProfileController::class, 'edit'])->name('company-profile.edit');
    Route::put('/company-profile', [App\Http\Controllers\CompanyProfileController::class, 'update'])->name('company-profile.update');
    Route::post('/company-profile/gallery', [App\Http\Controllers\CompanyProfileController::class, 'storeGallery'])->name('company-profile.gallery.store');
    Route::delete('/company-profile/gallery/{id}', [App\Http\Controllers\CompanyProfileController::class, 'destroyGallery'])->name('company-profile.gallery.destroy');
    Route::post('/company-profile/testimony', [App\Http\Controllers\CompanyProfileController::class, 'storeTestimony'])->name('company-profile.testimony.store');
    Route::delete('/company-profile/testimony/{id}', [App\Http\Controllers\CompanyProfileController::class, 'destroyTestimony'])->name('company-profile.testimony.destroy');
    Route::resource('roles', RoleController::class);
    Route::resource('menus', MenuController::class);
    Route::resource('users', UserController::class);
    Route::resource('obat', ObatController::class);
    Route::resource('supplier', SupplierController::class);
    Route::resource('kategori-obat', KategoriObatController::class);
    Route::resource('customers', CustomerController::class);
    Route::get('setting', [UserController::class, 'setting'])->name('user.setting');
    Route::post('setting/update/{id}', [UserController::class, 'updatesetting'])->name('user.update.setting');

    Route::get('/stok', [StokController::class, 'index'])->name('stok.index');
    Route::get('/stok/masuk', [StokController::class, 'createMasuk'])->name('stok.masuk');
    Route::get('/stok/keluar', [StokController::class, 'createKeluar'])->name('stok.keluar');
    Route::post('/masuk', [StokController::class, 'storeMasuk'])->name('stok.storeMasuk');

    Route::post('transaksi-obat/keluar', [StokController::class, 'storeKeluar'])->name('transaksi-obat.store');
    Route::get('transaksi-obat/cetak', [StokController::class, 'cetak'])->name('transaksi-obat.cetak');
    Route::get('transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
    Route::get('transaksi/{id_transaksi}', [TransaksiController::class, 'detail'])->name('transaksi.detail');

    Route::get('monitoring', [MonitoringController::class, 'index'])->name('monitoring.index');

    Route::get('/laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('/laporan/penjualan/export-pdf', [LaporanController::class, 'exportPdf'])->name('laporan.penjualan.pdf');
    Route::get('/laporan/penjualan/export-excel', [LaporanController::class, 'exportExcel'])->name('laporan.penjualan.excel');

    Route::get('/laporan/pembelian', [LaporanController::class, 'pembelian'])->name('laporan.pembelian');
    Route::get('/laporan/pembelian/export-pdf', [LaporanController::class, 'exportPembelianPdf'])->name('laporan.pembelian.pdf');
    Route::get('/laporan/pembelian/export-excel', [LaporanController::class, 'exportPembelianExcel'])->name('laporan.pembelian.excel');

    Route::get('/laporan/stok', [LaporanController::class, 'stok'])->name('laporan.stok');
    Route::get('/laporan/stok/export-pdf', [LaporanController::class, 'exportStokPdf'])->name('laporan.stok.pdf');
    Route::get('/laporan/stok/export-excel', [LaporanController::class, 'exportStokExcel'])->name('laporan.stok.excel');

    Route::get('/laporan/laba-rugi', [LaporanController::class, 'laporanLabaRugi'])->name('laporan.laba_rugi');
    Route::get('/laporan/laba-rugi/pdf', [LaporanController::class, 'exportLabaRugiPDF'])->name('laporan.laba_rugi.pdf');

    Route::get('/aktivitas', [AktivitasController::class, 'index'])->name('aktivitas.index');

    // Billing & SaaS License Module Routes
    Route::get('/billing', [\App\Http\Controllers\BillingController::class, 'index'])->name('billing.index');
    Route::post('/billing/select-plan', [\App\Http\Controllers\BillingController::class, 'selectPlan'])->name('billing.select-plan');
    Route::post('/billing/cancel-invoice/{id}', [\App\Http\Controllers\BillingController::class, 'cancelInvoice'])->name('billing.cancel-invoice');
    Route::post('/billing/pay', [\App\Http\Controllers\BillingController::class, 'pay'])->name('billing.pay');

    // Platform Admin Dashboard Routes
    Route::get('/admin/dashboard', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('admin.dashboard');
    Route::post('/admin/apoteks/{id}/toggle-status', [\App\Http\Controllers\AdminDashboardController::class, 'toggleStatus'])->name('admin.apoteks.toggle-status');

    // Platform Admin Payments Approval Routes
    Route::get('/admin/payments', [\App\Http\Controllers\AdminPaymentController::class, 'index'])->name('admin.payments.index');
    Route::post('/admin/payments/{id}/approve', [\App\Http\Controllers\AdminPaymentController::class, 'approve'])->name('admin.payments.approve');
    Route::post('/admin/payments/{id}/reject', [\App\Http\Controllers\AdminPaymentController::class, 'reject'])->name('admin.payments.reject');

    // Platform Admin Subscription Plan & Settings Management Routes
    Route::get('/admin/plans', [\App\Http\Controllers\AdminPlanController::class, 'index'])->name('admin.plans.index');
    Route::post('/admin/plans', [\App\Http\Controllers\AdminPlanController::class, 'store'])->name('admin.plans.store');
    Route::put('/admin/plans/{id}', [\App\Http\Controllers\AdminPlanController::class, 'update'])->name('admin.plans.update');
    Route::delete('/admin/plans/{id}', [\App\Http\Controllers\AdminPlanController::class, 'destroy'])->name('admin.plans.destroy');
    Route::post('/admin/settings/qris', [\App\Http\Controllers\AdminPlanController::class, 'updateSettings'])->name('admin.settings.qris');

    // Notification Routes
    Route::get('/notifications/{id}/read', [\App\Http\Controllers\NotificationController::class, 'read'])->name('notifications.read');
    Route::post('/notifications/read-all', [\App\Http\Controllers\NotificationController::class, 'readAll'])->name('notifications.read-all');
});

// Public Apotek Landing Page
Route::get('/{slug}', [App\Http\Controllers\CompanyProfileController::class, 'showLanding'])->name('apotek.landing');
