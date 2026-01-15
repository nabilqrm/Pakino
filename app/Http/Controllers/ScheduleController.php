<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\Device;
use App\Services\FeedService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ScheduleController extends Controller
{
    public function index()
    {
        // 🔒 User hanya bisa lihat jadwal miliknya sendiri
        $query = Schedule::with('device')->orderBy('id', 'asc');

        if (Auth::user()->role !== 'admin') {
            $query->where('user_id', Auth::id());
        }

        $schedules = $query->get();

        return view('schedules.index', compact('schedules'));
    }

    public function create()
    {
        // 🔒 Tampilkan hanya device milik user login
        $devices = (Auth::user()->role === 'admin')
            ? Device::all()
            : Device::where('user_id', Auth::id())->get();

        return view('schedules.create', compact('devices'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'time' => 'required|date_format:H:i',
            'amount' => 'required|integer|min:1',
            'active_days' => 'nullable|array',
            'active_days.*' => 'integer|between:1,7',
        ]);

        $device = Device::findOrFail($validated['device_id']);

        // 🔒 Cegah user buat jadwal di perangkat bukan miliknya
        if ($device->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $days = $request->has('active_days')
            ? implode(',', $request->active_days)
            : null;

        Schedule::create([
            'device_id' => $device->id,
            'user_id' => $device->user_id,
            'time' => $validated['time'],
            'amount' => $validated['amount'],
            'days' => $days,
            'active' => $request->boolean('active'),
        ]);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal otomatis berhasil ditambahkan!');
    }

    public function edit(Schedule $schedule)
    {
        // 🔒 Cegah edit jadwal milik orang lain
        if ($schedule->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $devices = (Auth::user()->role === 'admin')
            ? Device::all()
            : Device::where('user_id', Auth::id())->get();

        return view('schedules.edit', compact('schedule', 'devices'));
    }

    public function update(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        // 🔒 Cegah update jadwal milik orang lain
        if ($schedule->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'device_id' => 'required|exists:devices,id',
            'time' => 'required|date_format:H:i',
            'amount' => 'required|integer|min:1',
            'active_days' => 'nullable|array',
            'active_days.*' => 'integer|between:1,7',
        ]);

        $device = Device::findOrFail($validated['device_id']);

        // 🔒 Pastikan perangkat juga milik user
        if ($device->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $days = $request->has('active_days')
            ? implode(',', $request->active_days)
            : null;

        $schedule->update([
            'device_id' => $device->id,
            'user_id' => $device->user_id,
            'time' => $validated['time'],
            'amount' => $validated['amount'],
            'days' => $days,
            'active' => $request->boolean('active'),
        ]);

        return redirect()->route('schedules.index')
            ->with('success', 'Jadwal berhasil diperbarui!');
    }

    public function destroy(Schedule $schedule)
    {
        // 🔒 Hanya pemilik atau admin yang boleh hapus
        if ($schedule->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $schedule->delete();

        return redirect()
            ->route('schedules.index')
            ->with('success', 'Jadwal berhasil dihapus!');
    }

    public function toggleStatus(Request $request, $id)
    {
        $schedule = Schedule::findOrFail($id);

        // 🔒 Batasi toggle hanya milik sendiri
        if ($schedule->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $schedule->active = $request->boolean('active');
        $schedule->save();

        return response()->json(['success' => true]);
    }

    /**
     * 🚀 Jalankan semua jadwal otomatis (buat cron/scheduler)
     */
    public function runScheduledFeeds()
    {
        $now = Carbon::now();

        // Ambil jadwal yang waktunya <= sekarang dan masih aktif
        $schedules = Schedule::where('active', true)
            ->whereTime('time', '<=', $now->format('H:i:s'))
            ->get();

        foreach ($schedules as $schedule) {
            try {
                $device = $schedule->device;

                if (!$device) {
                    Log::warning("❌ Device tidak ditemukan untuk schedule ID {$schedule->id}");
                    continue;
                }

                // Jalankan service pemberian pakan otomatis
                FeedService::run(
                    $device,
                    $schedule->amount,
                    'schedule'
                );

                // Update jadwal
                $schedule->update([
                    'last_run_at' => $now,
                ]);

                Log::info("✅ Jadwal ID {$schedule->id} berhasil dijalankan untuk device {$device->name}");
            } catch (\Throwable $e) {
                Log::error("⚠️ Gagal menjalankan jadwal ID {$schedule->id}: " . $e->getMessage());
            }
        }

        return response()->json(['message' => 'Semua jadwal otomatis telah dijalankan.']);
    }
}
