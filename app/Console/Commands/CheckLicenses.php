<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\License;
use App\Models\InAppNotification;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class CheckLicenses extends Command
{
    protected $signature = 'app:check-licenses';
    protected $description = 'Check expired trials/subscriptions and generate notifications';

    public function handle()
    {
        $this->info('Starting license check...');
        Log::info('Artisan Command app:check-licenses started.');

        // Disable global scope for tenant-aware querying
        $licenses = License::withoutGlobalScope('apotek')->get();

        foreach ($licenses as $license) {
            $status = $license->status;
            $endsAt = null;

            if ($status === 'trial') {
                $endsAt = $license->trial_ends_at;
            } elseif ($status === 'active') {
                $endsAt = $license->subscription_ends_at;
            }

            if (!$endsAt) {
                continue;
            }

            $endsAt = Carbon::parse($endsAt);
            $today = now()->startOfDay();
            $target = $endsAt->copy()->startOfDay();
            $diffInDays = $today->diffInDays($target, false); // false keeps the sign: positive means future, negative means past

            // 1. Expiration update checks
            if ($diffInDays < 0 && in_array($status, ['trial', 'active'])) {
                $license->status = 'expired';
                $license->save();
                $this->info("License #{$license->id} for Apotek #{$license->apotek_id} has expired.");
                Log::info("License #{$license->id} for Apotek #{$license->apotek_id} status updated to expired.");
                
                // Expiration day notification
                $this->createNotification($license, 0);
                continue;
            }

            // 2. Notification Milestones (7, 3, 1, or 0 days)
            if (in_array($status, ['trial', 'active'])) {
                if (in_array($diffInDays, [7, 3, 1, 0])) {
                    $this->createNotification($license, $diffInDays);
                }
            }
        }

        $this->info('License check completed.');
        Log::info('Artisan Command app:check-licenses completed.');
        return Command::SUCCESS;
    }

    protected function createNotification($license, $daysRemaining)
    {
        $endsAt = $license->status === 'trial' ? $license->trial_ends_at : $license->subscription_ends_at;
        $dateStr = Carbon::parse($endsAt)->format('d M Y');
        
        $title = '';
        $message = '';

        if ($daysRemaining == 7) {
            $title = 'Lisensi Berakhir dalam 7 Hari';
            $message = "Masa trial/langganan apotek Anda akan berakhir dalam 7 hari pada tanggal {$dateStr}. Silakan lakukan pembayaran untuk memperpanjang layanan.";
        } elseif ($daysRemaining == 3) {
            $title = 'Lisensi Berakhir dalam 3 Hari';
            $message = "Masa trial/langganan apotek Anda akan berakhir dalam 3 hari pada tanggal {$dateStr}. Silakan lakukan pembayaran segera agar operasional tidak terganggu.";
        } elseif ($daysRemaining == 1) {
            $title = 'Lisensi Berakhir Besok';
            $message = "Masa trial/langganan apotek Anda akan berakhir besok pada tanggal {$dateStr}. Segera lakukan pembayaran untuk menghindari pemblokiran modul operasional.";
        } elseif ($daysRemaining == 0) {
            if ($license->status === 'expired') {
                $title = 'Lisensi Telah Berakhir';
                $message = "Masa trial/langganan apotek Anda telah berakhir. Akses ke modul operasional seperti POS dan laporan telah dibatasi. Silakan lakukan pembayaran di menu Billing.";
            } else {
                $title = 'Lisensi Berakhir Hari Ini';
                $message = "Masa trial/langganan apotek Anda berakhir hari ini pada tanggal {$dateStr}. Silakan lakukan pembayaran hari ini untuk menghindari pemblokiran.";
            }
        }

        // Avoid duplicate notifications for the same title/license
        $exists = InAppNotification::withoutGlobalScope('apotek')
            ->where('apotek_id', $license->apotek_id)
            ->where('title', $title)
            ->exists();

        if (!$exists) {
            InAppNotification::create([
                'apotek_id' => $license->apotek_id,
                'title' => $title,
                'message' => $message,
            ]);

            $this->info("Generated in-app notification '{$title}' for Apotek #{$license->apotek_id}");
            Log::info("Generated in-app notification '{$title}' for Apotek #{$license->apotek_id}");

            // Email and WhatsApp (Future integrations)
            Log::info("Notification Channel [Email] (Future): Notification '{$title}' queued for Apotek #{$license->apotek_id}");
            Log::info("Notification Channel [WhatsApp] (Future): Notification '{$title}' queued for Apotek #{$license->apotek_id}");
        }
    }
}
