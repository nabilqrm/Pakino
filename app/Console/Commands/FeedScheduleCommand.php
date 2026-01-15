<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Schedule;
use Carbon\Carbon;

class FeedScheduleCommand extends Command
{
    // Nama command untuk artisan
    protected $signature = 'feed:check';
    protected $description = 'Cek jadwal pakan dan jalankan jika waktunya';

    public function handle()
    {
        $now = Carbon::now()->format('H:i'); // waktu sekarang jam:menit
        $today = Carbon::now()->dayOfWeekIso; // 1=Sen, 7=Min

        // Ambil jadwal aktif dan sesuai hari ini
        $schedules = Schedule::where('active', 1)
            ->where(function($q) use ($today) {
                $q->whereNull('days') // setiap hari
                  ->orWhereRaw("FIND_IN_SET(?, days)", [$today]);
            })
            ->where('time', $now)
            ->get();

        foreach ($schedules as $schedule) {
            // Jalankan perintah pakan
            $this->feedDevice($schedule);

            // Catat log atau notifikasi
            \DB::table('feed_logs')->insert([
                'device_id' => $schedule->device_id,
                'amount' => $schedule->amount,
                'type' => 'auto',
                'status' => 'success',
                'executed_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $this->info("Pakan diberikan untuk schedule #{$schedule->id}");
        }
    }

    private function feedDevice($schedule)
    {
        // Contoh: panggil API device
        $device = $schedule->device;
        if (!$device) return;

        if ($device->type === 'http') {
            // request HTTP
            try {
                \Http::post("http://{$device->ip}/feed", [
                    'amount' => $schedule->amount,
                    'api_token' => $device->api_token,
                ]);
            } catch (\Exception $e) {
                $this->error("Gagal mengirim ke perangkat {$device->name}");
            }
        }

        if ($device->type === 'mqtt') {
            // kirim MQTT (perlu setup MQTT client)
            // contoh: publish ke topik device
        }
    }
}
