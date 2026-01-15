@extends('layouts.app')

@section('content')
    <div class="container py-5">
        {{-- Header --}}
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1">📡 Detail Perangkat: {{ $device->name }}</h3>
                <p class="text-muted mb-0">Informasi lengkap perangkat dan jadwal pemberian pakan</p>
            </div>
            <a href="{{ route('admin.devices.index') }}" class="btn btn-outline-primary rounded-pill px-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        {{-- Info Device --}}
        <div class="card mb-4 p-4 shadow-sm rounded-4">
            <p><strong>Pemilik:</strong> {{ $device->user->name ?? '-' }}</p>
            <p><strong>Status:</strong>
                @if($device->status === 'online')
                    <span class="badge bg-success">Online</span>
                @else
                    <span class="badge bg-secondary">Offline</span>
                @endif
            </p>
            <p><strong>Terakhir Aktif:</strong>
                {{ $device->last_active_at ? \Carbon\Carbon::parse($device->last_active_at)->diffForHumans() : 'Belum pernah aktif' }}
            </p>
            <div class="mt-3">
                <a href="{{ route('admin.devices.edit', $device->id) }}" class="btn btn-primary rounded-pill">
                    <i class="bi bi-pencil-fill me-1"></i> Edit Perangkat
                </a>
                <form action="{{ route('admin.devices.destroy', $device->id) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin ingin menghapus perangkat ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill">
                        <i class="bi bi-trash-fill me-1"></i> Hapus Perangkat
                    </button>
                </form>
            </div>
        </div>

        {{-- Jadwal Perangkat --}}
        <div class="card shadow-sm rounded-4 p-4">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="fw-semibold mb-0">📅 Jadwal Pakan</h5>
                <a href="{{ route('admin.schedules.create', $device->id) }}" class="btn btn-primary">
                    + Tambah Jadwal
                </a>

            </div>

            <table class="table table-hover align-middle">
                <thead class="bg-light text-primary fw-semibold">
                    <tr>
                        <th>#</th>
                        <th>Waktu</th>
                        <th>Jumlah Pakan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($device->schedules as $index => $schedule)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $schedule->time }}</td>
                            <td>{{ $schedule->amount }} gr</td>
                            <td>
                                <span
                                    class="badge {{ $schedule->status === 'success' ? 'bg-success' : ($schedule->status === 'failed' ? 'bg-danger' : 'bg-secondary') }}">
                                    {{ ucfirst($schedule->status) }}
                                </span>
                            </td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="{{ route('admin.schedules.edit', $schedule->id) }}"
                                        class="btn btn-sm btn-outline-primary rounded-pill">
                                        <i class="bi bi-pencil-fill me-1"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.schedules.run', $schedule->id) }}" method="POST"
                                        class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill">
                                            <i class="bi bi-play-fill me-1"></i> Jalankan
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4 text-muted">
                                <i class="bi bi-exclamation-circle fs-4 me-2"></i>
                                Belum ada jadwal pakan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    {{-- Gaya tambahan --}}
    <style>
        .card {
            transition: all 0.25s ease;
        }

        .card:hover {
            transform: scale(1.005);
        }

        .btn-sm {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }

        .btn-sm:hover {
            transform: translateY(-1px);
        }
    </style>

    @if(session('success'))
        <div class="position-fixed bottom-0 end-0 p-3" style="z-index: 1055">
            <div id="liveToast" class="toast align-items-center text-white bg-success border-0 show" role="alert"
                aria-live="assertive" aria-atomic="true">
                <div class="d-flex">
                    <div class="toast-body">
                        {{ session('success') }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
                        aria-label="Close"></button>
                </div>
            </div>
        </div>
    @endif

@endsection