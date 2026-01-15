@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="m-0 fw-bold text-primary">
            <i class="bi bi-clock-history me-2"></i> Edit Jadwal Otomatis
        </h4>
        <a href="{{ route('schedules.index') }}" class="btn btn-light border rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-3">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('schedules.update', $schedule->id) }}" method="POST" class="mt-3">
        @csrf
        @method('PUT')

        {{-- Perangkat --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Perangkat</label>
            <select name="device_id" class="form-select rounded-3 shadow-sm" required>
                @foreach($devices as $device)
                    <option value="{{ $device->id }}" {{ $schedule->device_id == $device->id ? 'selected' : '' }}>
                        {{ $device->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Waktu Pakan --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Waktu Pakan</label>
            <input type="time" name="time" class="form-control rounded-3 shadow-sm"
                value="{{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }}" required>
        </div>

        {{-- Jumlah Pakan --}}
        <div class="mb-3">
            <label class="form-label fw-semibold">Jumlah Pakan (gram)</label>
            <input type="number" name="amount" class="form-control rounded-3 shadow-sm"
                value="{{ $schedule->amount }}" min="1" required>
        </div>

        {{-- Hari Aktif --}}
        <div class="mb-3">
            <label class="form-label fw-semibold d-block mb-2">Hari Aktif</label>
            <div class="d-flex flex-wrap gap-2">
                @php
                    $days = [
                        1 => 'Senin',
                        2 => 'Selasa',
                        3 => 'Rabu',
                        4 => 'Kamis',
                        5 => 'Jumat',
                        6 => 'Sabtu',
                        7 => 'Minggu',
                    ];
                    $activeDays = $schedule->active_days ? json_decode($schedule->active_days, true) : [];
                @endphp

                @foreach($days as $num => $day)
                    <input type="checkbox" class="btn-check" name="active_days[]" value="{{ $num }}" id="day{{ $num }}"
                        {{ in_array($num, $activeDays ?? []) ? 'checked' : '' }}>
                    <label class="btn btn-outline-primary rounded-pill px-3 py-2" for="day{{ $num }}">
                        {{ $day }}
                    </label>
                @endforeach
            </div>
            <small class="text-muted d-block mt-1">Kosongkan jika ingin setiap hari.</small>
        </div>

        {{-- Status aktif --}}
        <div class="form-check form-switch mb-4">
            <input type="checkbox" name="active" class="form-check-input" id="activeSwitch"
                {{ $schedule->active ? 'checked' : '' }}>
            <label class="form-check-label fw-semibold" for="activeSwitch">Aktifkan jadwal</label>
        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-end gap-2">
            <button class="btn btn-primary px-4 rounded-pill">
                <i class="bi bi-save me-1"></i> Simpan Perubahan
            </button>
            <a href="{{ route('schedules.index') }}" class="btn btn-outline-secondary px-4 rounded-pill">
                <i class="bi bi-x-circle me-1"></i> Batal
            </a>
        </div>
    </form>
</div>
@endsection
