<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FeedLog;
use Illuminate\Http\Request;

class FeedLogController extends Controller
{
    /**
     * 📡 Endpoint: update status feed log
     * 
     * Body JSON contoh:
     * {
     *   "log_id": 12,
     *   "status": "success"
     * }
     */
    public function updateStatus(Request $request)
    {
        $validated = $request->validate([
            'log_id' => 'required|integer|exists:feed_logs,id',
            'status' => 'required|string|in:pending,success,failed,error',
        ]);

        $log = FeedLog::find($validated['log_id']);

        if (!$log) {
            return response()->json(['success' => false, 'message' => 'Feed log tidak ditemukan'], 404);
        }

        $log->update([
            'status' => $validated['status'],
            'ran_at' => now(),
        ]);

        return response()->json([
            'success' => true,
            'message' => "Status log #{$log->id} berhasil diperbarui menjadi {$log->status}",
        ]);
    }
}
