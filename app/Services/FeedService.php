<?php

namespace App\Services;

use App\Models\FeedLog;
use Illuminate\Support\Facades\Auth;

class FeedService
{
    public static function run($device, $amount, $mode = 'manual')
    {
        // Jika mode = schedule, status awal pending
        $status = $mode === 'schedule' ? 'pending' : 'success';

        // Tentukan user ID
        $userId = Auth::id() ?? $device->user_id;

        // Buat log awal
        $log = FeedLog::create([
            'device_id' => $device->id,
            'user_id'   => $userId,
            'amount'    => $amount,
            'mode'      => $mode,
            'type'      => $mode,
            'status'    => $status,
            'ran_at'    => now(),
        ]);

        // Simulasi proses komunikasi ke perangkat
        try {
            // Manual langsung sukses, schedule nunggu hardware update
            if ($mode !== 'schedule') {
                // Contoh simulasi komunikasi perangkat
                $success = true; 

                $log->update([
                    'status' => $success ? 'success' : 'failed',
                    'ran_at' => now(),
                ]);
            }
        } catch (\Throwable $e) {
            $log->update([
                'status' => 'error',
                'ran_at' => now(),
            ]);
        }

        return true;
    }
}
