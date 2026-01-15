@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">📡 Pantau Perangkat</h3>
            <p class="text-muted mb-0">Lihat status dan aktivitas terakhir semua perangkat yang terhubung</p>
        </div>
        <span class="badge bg-primary-subtle text-primary border border-primary rounded-pill px-3 py-2">
            {{ $devices->count() }} perangkat
        </span>
    </div>

    {{-- Card Table --}}
    <div class="card border-0 shadow-lg rounded-4 overflow-hidden">
        <div class="card-header bg-gradient bg-primary text-white py-3 px-4">
            <div class="d-flex align-items-center">
                <i class="bi bi-hdd-network me-2"></i>
                <h5 class="mb-0 fw-semibold">Daftar Perangkat</h5>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table align-middle mb-0 table-hover">
                    <thead class="bg-light text-primary fw-semibold">
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Nama Perangkat</th>
                            <th>Pemilik</th>
                            <th>Status</th>
                            <th>Terakhir Aktif</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($devices as $index => $device)
                            <tr class="device-row">
                                <td class="ps-4 fw-semibold">{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="icon-box bg-primary-subtle text-primary rounded-circle p-2 me-2 shadow-sm">
                                            <i class="bi bi-cpu fs-6"></i>
                                        </div>
                                        <a href="{{ route('admin.devices.show', $device->id) }}" class="fw-medium text-decoration-none">
                                            {{ $device->name }}
                                        </a>
                                    </div>
                                </td>
                                <td>{{ $device->user->name ?? '-' }}</td>
                                <td>
                                    @if($device->status === 'online')
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-2 rounded-pill">
                                            <i class="bi bi-wifi me-1"></i> Online
                                        </span>
                                    @else
                                        <span class="badge bg-secondary-subtle text-secondary border border-secondary px-3 py-2 rounded-pill">
                                            <i class="bi bi-wifi-off me-1"></i> Offline
                                        </span>
                                    @endif
                                </td>
                                <td>
                                    {{ $device->last_active_at
                                        ? \Carbon\Carbon::parse($device->last_active_at)->diffForHumans()
                                        : 'Belum pernah aktif' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-exclamation-circle fs-4 me-2"></i>
                                    Belum ada perangkat terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

{{-- Sedikit gaya tambahan --}}
<style>
    .device-row {
        transition: all 0.2s ease;
    }

    .device-row:hover {
        background-color: rgba(13, 110, 253, 0.05);
        transform: scale(1.005);
    }

    .icon-box {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 38px;
        height: 38px;
    }
</style>
@endsection
