<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;

class AdminDeviceController extends Controller
{
    // Tampilkan semua device
    public function index()
    {
        $devices = Device::with('user')->get();
        return view('admin.devices.index', compact('devices'));
    }

    // Show detail device + jadwal
    public function show(Device $device)
    {
        $device->load('schedules'); // ambil semua jadwal device
        return view('admin.devices.show', compact('device'));
    }

    // Form edit device
    public function edit(Device $device)
    {
        return view('admin.devices.edit', compact('device'));
    }

    // Update device
    public function update(Request $request, Device $device)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'status' => 'required|in:online,offline',
        ]);

        $device->update([
            'name' => $request->name,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.devices.index')
            ->with('success', 'Perangkat berhasil diperbarui!');
    }

    // Hapus device
    public function destroy(Device $device)
    {
        $device->delete();
        return redirect()->route('admin.devices.index')->with('success', 'Perangkat berhasil dihapus!');
    }
}
