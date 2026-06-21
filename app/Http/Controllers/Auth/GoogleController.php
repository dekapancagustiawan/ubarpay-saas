<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Apotek;
use App\Models\License;
use App\Models\Role;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Laravel\Socialite\Facades\Socialite;
use Carbon\Carbon;

class GoogleController extends Controller
{
    public function redirect()
    {
        return Socialite::driver('google')->redirect();
    }

    public function callback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            DB::beginTransaction();

            // Find existing user by email
            $user = User::where('email', $googleUser->getEmail())->first();

            if (!$user) {
                // Determine owner role ID for new users if applicable
                $ownerRole = Role::where('name', 'Tenant Admin')->first();

                // Create user
                $user = User::create([
                    'name' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'password' => Hash::make(Str::random(24)),
                    'role_id' => $ownerRole ? $ownerRole->id : null,
                ]);
            } elseif (!$user->google_id) {
                // Link Google ID if user already exists
                $user->update(['google_id' => $googleUser->getId()]);
            }

            // Check if user has an apotek
            $apotek = $user->apoteks()->first();

            if (!$apotek) {
                // Create first apotek
                $apotekName = "{$user->name} Apotek";
                $apotekSlug = Str::slug($apotekName) . '-' . Str::random(6);
                
                $apotek = Apotek::create([
                    'name' => $apotekName,
                    'slug' => $apotekSlug,
                ]);

                // Create apotek_users relationship
                DB::table('apotek_users')->insert([
                    'user_id' => $user->id,
                    'apotek_id' => $apotek->id,
                    'role' => 'owner',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                // Check if relationship has the owner role explicitly, if not update it (optional logic based on needs)
                DB::table('apotek_users')
                    ->where('user_id', $user->id)
                    ->where('apotek_id', $apotek->id)
                    ->whereNull('role')
                    ->update(['role' => 'owner']);
            }

            // Check License
            $license = License::where('apotek_id', $apotek->id)->first();
            
            if (!$license) {
                License::create([
                    'apotek_id' => $apotek->id,
                    'status' => 'trial',
                    'trial_started_at' => now(),
                    'trial_ends_at' => now()->addDays(30),
                ]);
            }

            $user->last_login_at = now();
            $user->save();

            DB::commit();

            Auth::login($user);

            return redirect()->route('dashboard');

        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->route('login')->with('error', 'Google authentication failed: ' . $e->getMessage());
        }
    }
}
