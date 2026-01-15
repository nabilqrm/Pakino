<?php

namespace App\Http\Controllers;

use App\Models\Device;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\FeedService;

class DeviceController extends Controller
{
    public function index()
    {
        // 🔒 Hanya tampilkan perangkat milik user login
        $devices = Device::where('user_id', Auth::id())
            ->orderByDesc('created_at')
            ->get();

        return view('devices.index', compact('devices'));
    }

    public function create()
    {
        return view('devices.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'ip' => 'nullable|string|max:255',
            'api_token' => 'nullable|string|max:255',
            'type' => 'required|string|max:50',
        ]);


        $validated['user_id'] = Auth::id();

        Device::create($validated);

        return redirect()
            ->route('devices.index')
            ->with('success', 'Perangkat berhasil ditambahkan!');
    }

    public function edit(Device $device)
    {
        // 🔒 Cegah user lain mengedit perangkat bukan miliknya
        if ($device->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        return view('devices.edit', compact('device'));
    }

    public function update(Request $request, Device $device)
    {
        // 🔒 Cegah edit jika bukan pemilik/admin
        if ($device->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'ip' => 'nullable|string|max:255',
            'api_token' => 'nullable|string|max:255',
            'type' => 'required|string|max:50',
        ]);

        $device->update($validated);

        return redirect()
            ->route('devices.index')
            ->with('success', 'Perangkat berhasil diperbarui!');
    }

    public function destroy(Device $device)
    {
        // 🔒 Cegah hapus kalau bukan pemilik/admin
        if ($device->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            abort(403, 'Akses ditolak.');
        }

        $device->delete();

        return redirect()
            ->route('devices.index')
            ->with('success', 'Perangkat berhasil dihapus!');
    }

    // 👑 Khusus admin: bisa lihat semua perangkat beserta user-nya
    public function adminIndex()
    {
        $devices = Device::with('user')
            ->orderByDesc('created_at')
            ->get();

        return view('admin.devices.index', compact('devices'));
    }

    public function feed(Request $request, Device $device)
    {
        // 🔒 Pastikan hanya pemilik atau admin yang bisa menjalankan
        if ($device->user_id !== Auth::id() && Auth::user()->role !== 'admin') {
            return response()->json(['success' => false, 'message' => 'Akses ditolak.'], 403);
        }

        $amount = $request->input('amount', 1);

        $result = FeedService::run($device, $amount, 'manual');

        return response()->json(['success' => $result]);
    }
}
