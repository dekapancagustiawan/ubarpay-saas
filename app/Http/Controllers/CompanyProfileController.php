<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\CompanyProfile;
use App\Models\CompanyGallery;
use App\Models\CompanyTestimony;
use Illuminate\Support\Facades\Storage;

class CompanyProfileController extends Controller
{
    public function edit()
    {
        $profile = CompanyProfile::first();
        if (!$profile) {
            $profile = new CompanyProfile();
        }
        $galleries = CompanyGallery::all();
        $testimonies = CompanyTestimony::all();
        return view('company_profile.edit', compact('profile', 'galleries', 'testimonies'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:255',
            'email' => 'nullable|email|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'hero_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'map_embed' => 'nullable|string',
        ]);

        $profile = CompanyProfile::first();
        if (!$profile) {
            $profile = new CompanyProfile();
        }

        $profile->name = $request->name;
        $profile->description = $request->description;
        $profile->address = $request->address;
        $profile->phone = $request->phone;
        $profile->email = $request->email;
        $profile->map_embed = $request->map_embed;

        if ($request->hasFile('logo')) {
            if ($profile->logo) {
                Storage::disk('public')->delete('images/' . $profile->logo);
            }
            $logoName = time() . '_logo.' . $request->logo->extension();
            $request->logo->storeAs('images', $logoName, 'public');
            $profile->logo = $logoName;
        }

        if ($request->hasFile('hero_image')) {
            if ($profile->hero_image) {
                Storage::disk('public')->delete('images/' . $profile->hero_image);
            }
            $heroName = time() . '_hero.' . $request->hero_image->extension();
            $request->hero_image->storeAs('images', $heroName, 'public');
            $profile->hero_image = $heroName;
        }

        $profile->save();

        return redirect()->back()->with('success', 'Company profile updated successfully.');
    }

    public function storeGallery(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'caption' => 'nullable|string|max:255',
        ]);

        $imageName = time() . '_gallery.' . $request->image->extension();
        $request->image->storeAs('images/gallery', $imageName, 'public');

        CompanyGallery::create([
            'image' => $imageName,
            'caption' => $request->caption,
        ]);

        return redirect()->back()->with('success', 'Gallery image added successfully.');
    }

    public function destroyGallery($id)
    {
        $gallery = CompanyGallery::findOrFail($id);
        Storage::disk('public')->delete('images/gallery/' . $gallery->image);
        $gallery->delete();

        return redirect()->back()->with('success', 'Gallery image deleted successfully.');
    }

    public function storeTestimony(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'content' => 'required|string',
            'avatar' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $avatarName = null;
        if ($request->hasFile('avatar')) {
            $avatarName = time() . '_avatar.' . $request->avatar->extension();
            $request->avatar->storeAs('images/avatar', $avatarName, 'public');
        }

        CompanyTestimony::create([
            'name' => $request->name,
            'content' => $request->content,
            'avatar' => $avatarName,
        ]);

        return redirect()->back()->with('success', 'Testimony added successfully.');
    }

    public function destroyTestimony($id)
    {
        $testimony = CompanyTestimony::findOrFail($id);
        if ($testimony->avatar) {
            Storage::disk('public')->delete('images/avatar/' . $testimony->avatar);
        }
        $testimony->delete();

        return redirect()->back()->with('success', 'Testimony deleted successfully.');
    }
}
