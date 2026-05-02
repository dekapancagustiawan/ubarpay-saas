<?php
$role = App\Models\Role::where('name', 'Superadmin')->first() ?? App\Models\Role::first();
$editMenu = App\Models\Menu::where('route', 'company-profile.edit')->first();
if ($role && $editMenu) {
    $m1 = App\Models\Menu::firstOrCreate(['route' => 'company-profile.gallery.store'], ['title' => 'Add Gallery', 'is_active' => false, 'parent_id' => $editMenu->id]);
    $m2 = App\Models\Menu::firstOrCreate(['route' => 'company-profile.gallery.destroy'], ['title' => 'Delete Gallery', 'is_active' => false, 'parent_id' => $editMenu->id]);
    $m3 = App\Models\Menu::firstOrCreate(['route' => 'company-profile.testimony.store'], ['title' => 'Add Testimony', 'is_active' => false, 'parent_id' => $editMenu->id]);
    $m4 = App\Models\Menu::firstOrCreate(['route' => 'company-profile.testimony.destroy'], ['title' => 'Delete Testimony', 'is_active' => false, 'parent_id' => $editMenu->id]);
    $role->menus()->syncWithoutDetaching([$m1->id, $m2->id, $m3->id, $m4->id]);
    echo "Permissions added successfully.\n";
}
