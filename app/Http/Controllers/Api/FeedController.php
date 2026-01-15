<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Device;
use App\Services\FeedService;
use Illuminate\Http\Request;
use App\Models\FeedLog;
use App\Notifications\FeedResultNotification;

class FeedController extends Controller
{
    public function manualFeed(Request $request, Device $device, FeedService $feedService)
    {
        $request->validate(['amount' => 'required|integer|min:1']);
        $user = $request->user();

        $success = $feedService::run($device, $request->amount, 'manual');

        // Simpan hasil log
        return response()->json([
            'status' => $success ? 'success' : 'failed',
            'message' => $success ? 'Pakan berhasil diberikan!' : 'Gagal memberi pakan.'
        ]);
    }
    public function logs()
    {
        $recentFeeds = FeedLog::with('device')
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('partials.feed_log_table', compact('recentFeeds'))->render();
    }
}
