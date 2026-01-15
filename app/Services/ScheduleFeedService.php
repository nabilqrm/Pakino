<?php

namespace App\Services;

use App\Models\Schedule;
use App\Models\Device;
use Illuminate\Support\Facades\Log;

class ScheduleFeedService
{
    
    public static function run()
    {
        $now = now(); // waktu lokal server
        $currentDay = $now->dayOfWeekIso; // Senin=1, Minggu=7
        $currentTime = $now->format('H:i');

        $schedules = Schedule::where('active', true)->get();

        foreach ($schedules as $schedule) {
            if ($schedule->days && !in_array($currentDay, explode(',', $schedule->days))) {
                continue;
            }

            if (abs(strtotime($schedule->time) - strtotime($currentTime)) > 60) {
                continue;
            }

            $device = Device::with('user')->find($schedule->device_id);
            if (!$device) {
                Log::warning("ScheduleFeedService: Device ID {$schedule->device_id} tidak ditemukan.");
                continue;
            }

            // Jalankan feeding otomatis
            FeedService::run($device, $schedule->amount, 'schedule');

            Log::info("Feed otomatis dijalankan untuk device {$device->name} (User ID: {$device->user_id})");
        }
    }
}
