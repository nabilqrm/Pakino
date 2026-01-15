<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Device;
use App\Models\Schedule;
use App\Models\FeedLog;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            // Dashboard admin
            $totalUsers = User::where('role', '!=', 'admin')->count();
            $totalDevices = Device::count();
            $totalSchedules = Schedule::count();
            $totalFeedLogs = FeedLog::count();

            $latestUsers = User::with('devices')
                ->where('role', '!=', 'admin')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $latestDevices = Device::with('user')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            $latestFeeds = FeedLog::with('device')
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get();

            // View admin, tanpa variabel yang undefined
            return view('admin.dashboard', compact(
                'totalUsers',
                'totalDevices',
                'totalSchedules',
                'totalFeedLogs',
                'latestUsers',
                'latestDevices',
                'latestFeeds'
            ));
        }

        // Dashboard user biasa
        $deviceIds = Device::where('user_id', $user->id)->pluck('id');

        $deviceCount = $deviceIds->count();
        $scheduleCount = Schedule::whereIn('device_id', $deviceIds)->count();
        $feedCount = FeedLog::whereIn('device_id', $deviceIds)->count();

        $devices = Device::where('user_id', $user->id)->get();

        $recentFeeds = FeedLog::with('device')
            ->whereIn('device_id', $deviceIds)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'deviceCount',
            'scheduleCount',
            'feedCount',
            'recentFeeds',
            'devices'
        ));
    }
}
