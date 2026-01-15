<?php

namespace App\Http\Controllers;

use App\Models\Schedule;
use App\Models\FeedLog;
use App\Models\Device;
use Illuminate\Http\Request;

class AdminScheduleController extends Controller
{
    // Tampilkan semua jadwal (opsional)
    public function index()
    {
        $schedules = Schedule::with('device')->get();
        return view('admin.schedules.index', compact('schedules'));
    }

    // Form tambah jadwal untuk device tertentu
    public function create(Request $request)
{
    // Jika admin pilih device_id (misalnya dari tombol "Tambah Jadwal" di halaman device)
    if ($request->device_id) {
        $device = Device::findOrFail($request->device_id);
        return view('admin.schedules.create', compact('device'));
    }

    // Jika admin langsung akses /admin/schedules/create → tampilkan dropdown
    $devices = Device::all();
    return view('admin.schedules.create', compact('devices'));
}


    // Simpan jadwal baru
    public function store(Request $request)
    {
        $request->validate([
            'device_id' => 'required|exists:devices,id',
            'time' => 'required',
            'amount' => 'required|numeric|min:1',
        ]);

        $schedule = Schedule::create([
            'device_id' => $request->device_id,
            'time' => $request->time,
            'amount' => $request->amount,
            'status' => 'active', // default aktif
        ]);

        return redirect()->route('admin.devices.show', $schedule->device_id)
                 ->with('success', 'Jadwal berhasil ditambahkan!');

    }

    // Edit jadwal
    public function edit(Schedule $schedule)
    {
        return view('admin.schedules.edit', compact('schedule'));
    }

    // Update jadwal
    public function update(Request $request, Schedule $schedule)
    {
        $request->validate([
            'time' => 'required',
            'amount' => 'required|numeric|min:1',
        ]);

        $schedule->update([
            'time' => $request->time,
            'amount' => $request->amount,
        ]);

        return redirect()->route('admin.devices.show', ['device' => $schedule->device_id])
                 ->with('success', 'Jadwal berhasil ditambahkan!');

    }

    // Jalankan jadwal manual (buat feed log)
    public function run(Schedule $schedule)
{
    FeedLog::create([
        'user_id'   => $schedule->device->user_id,
        'device_id' => $schedule->device->id,
        'amount'    => $schedule->amount,
        'status'    => 'success',
        'mode'      => 'schedule',         
        'type'      => 'auto',             
        'ran_at'    => now(),
        'message'   => 'Dijalankan dari panel admin',
    ]);

    return redirect()->back()->with('success', 'Jadwal berhasil dijalankan!');
}

    // Hapus jadwal
    public function destroy(Schedule $schedule)
    {
        $schedule->delete();
        return redirect()->back()->with('success', 'Jadwal berhasil dihapus!');
    }
}
