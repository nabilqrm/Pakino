<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use App\Services\FeedService;
use Carbon\Carbon;

class RunFeedSchedules extends Command
{
    protected $signature = 'feeding:run';
    protected $description = 'Jalankan jadwal pakan otomatis (mode schedule)';

    public function handle()
    {
        $now = Carbon::now();
        $formatted = $now->format('H:i');

        // Ambil jadwal aktif sesuai waktu
        $schedules = Schedule::whereRaw("DATE_FORMAT(time, '%H:%i') = ?", [$formatted])
            ->where('active', true)
            ->get();

        if ($schedules->isEmpty()) {
            $this->info("⏰ Tidak ada jadwal yang cocok pada jam $formatted");
            return 0;
        }

        foreach ($schedules as $schedule) {
            $device = $schedule->device;

            if (!$device) {
                $this->warn("⚠️ Device tidak ditemukan untuk schedule ID {$schedule->id}");
                continue;
            }

            // 🔄 Jalankan pakan via service
            FeedService::run($device, $schedule->amount, 'schedule');

            $this->info("🕒 Jadwal ID {$schedule->id} dijalankan untuk device {$device->name} pada jam $formatted (status: pending)");
        }

        return 0;
    }
}
