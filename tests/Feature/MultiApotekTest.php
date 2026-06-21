<?php

namespace Tests\Feature;

use App\Models\Apotek;
use App\Models\KategoriObat;
use App\Models\Obat;
use App\Models\User;
use App\Models\Role;
use App\Models\Menu;
use App\Services\ApotekContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MultiApotekTest extends TestCase
{
    use RefreshDatabase;

    public function test_apotek_context_scoping()
    {
        // 1. Create two apoteks
        $apotekA = Apotek::create(['name' => 'Apotek A', 'slug' => 'apotek-a']);
        $apotekB = Apotek::create(['name' => 'Apotek B', 'slug' => 'apotek-b']);

        // 2. Create categories and medicines for Apotek A
        app(ApotekContext::class)->setApotek($apotekA);
        $kategoriA = KategoriObat::create(['nama' => 'Tablet', 'deskripsi' => 'Tablet Apotek A']);
        $obatA = Obat::create([
            'kode' => 'OB-001',
            'nama' => 'Paracetamol A',
            'kategori_id' => $kategoriA->id,
            'harga' => 5000,
        ]);

        // 3. Create categories and medicines for Apotek B
        app(ApotekContext::class)->setApotek($apotekB);
        // Note: Composite unique constraint allows same name/code in different apoteks!
        $kategoriB = KategoriObat::create(['nama' => 'Tablet', 'deskripsi' => 'Tablet Apotek B']);
        $obatB = Obat::create([
            'kode' => 'OB-001',
            'nama' => 'Paracetamol B',
            'kategori_id' => $kategoriB->id,
            'harga' => 6000,
        ]);

        // 4. Verify auto-population of apotek_id
        $this->assertEquals($apotekA->id, $obatA->apotek_id);
        $this->assertEquals($apotekB->id, $obatB->apotek_id);

        // 5. Test scoping for Apotek A
        app(ApotekContext::class)->setApotek($apotekA);
        $this->assertCount(1, Obat::all());
        $this->assertEquals('Paracetamol A', Obat::first()->nama);

        // 6. Test scoping for Apotek B
        app(ApotekContext::class)->setApotek($apotekB);
        $this->assertCount(1, Obat::all());
        $this->assertEquals('Paracetamol B', Obat::first()->nama);
    }

    public function test_active_apotek_middleware_resolution()
    {
        // 1. Set up Role, Menu, and permissions for CheckRolePermission middleware
        $role = Role::firstOrCreate(['name' => 'Tenant Admin']);
        $menu = Menu::create([
            'title' => 'Dashboard',
            'icon' => 'home',
            'route' => 'dashboard',
            'order' => 1,
            'is_active' => true
        ]);
        $role->menus()->attach($menu->id);

        // 2. Create user, apoteks and link them
        $user = User::create([
            'name' => 'Test Owner',
            'email' => 'owner@example.com',
            'password' => Hash::make('password'),
            'role_id' => $role->id,
        ]);

        $apotekA = Apotek::create(['name' => 'Apotek A', 'slug' => 'apotek-a']);
        $apotekB = Apotek::create(['name' => 'Apotek B', 'slug' => 'apotek-b']);

        $user->apoteks()->attach([$apotekA->id, $apotekB->id]);

        // 3. Access dashboard without session active_apotek_id
        // It should resolve and fallback to first apotek (Apotek A)
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $this->assertEquals($apotekA->id, session('active_apotek_id'));

        // 4. Switch apotek by putting it in session, then access dashboard
        session(['active_apotek_id' => $apotekB->id]);
        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $this->assertEquals($apotekB->id, session('active_apotek_id'));
    }
}
