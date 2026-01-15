<?php

namespace App\Http\Controllers;

use App\Models\FeedLog;
use Illuminate\Support\Facades\Auth;

class NotificationController extends Controller
{
    public function index()
    {
        $logs = FeedLog::query()
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhereHas('device', function ($deviceQuery) {
                      $deviceQuery->where('user_id', auth()->id());
                  });
            })
            ->whereIn('status', ['success', 'failed', 'error', 'pending'])
            ->with('device')
            ->orderByDesc('ran_at')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('notifications.index', compact('logs'));
    }

    public function refresh()
    {
        $logs = FeedLog::query()
            ->where(function ($q) {
                $q->where('user_id', auth()->id())
                  ->orWhereHas('device', function ($deviceQuery) {
                      $deviceQuery->where('user_id', auth()->id());
                  });
            })
            ->whereIn('status', ['success', 'failed', 'error', 'pending'])
            ->with('device')
            ->orderByDesc('ran_at')
            ->orderByDesc('created_at')
            ->take(20)
            ->get();

        return view('notifications.partials.table', compact('logs'));
    }
}
