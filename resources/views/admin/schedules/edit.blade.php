@extends('layouts.app')

@section('content')
<div class="container py-5">
    {{-- Header --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">✏️ Edit Jadwal Pakan</h3>
            <p class="text-muted mb-0">Perbarui jadwal pemberian pakan untuk perangkat: <strong>{{ $schedule->device->name }}</strong></p>
        </div>
        <a href="{{ route('admin.devices.show', $schedule->device->id) }}" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Form Edit Jadwal --}}
    <div class="card border-0 shadow-lg rounded-4 p-4">
        <form method="POST" action="{{ route('admin.schedules.update', $schedule->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="time" class="form-label fw-semibold">Waktu</label>
                <input type="time" name="time" id="time" class="form-control form-control-lg rounded-3"
                       value="{{ old('time', $schedule->time) }}" required>
            </div>

            <div class="mb-3">
                <label for="amount" class="form-label fw-semibold">Jumlah Pakan (gram)</label>
                <input type="number" name="amount" id="amount" class="form-control form-control-lg rounded-3"
                       value="{{ old('amount', $schedule->amount) }}" min="1" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label fw-semibold">Status</label>
                <select name="status" id="status" class="form-select form-select-lg rounded-3" required>
                    <option value="pending" {{ $schedule->status === 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="success" {{ $schedule->status === 'success' ? 'selected' : '' }}>Sukses</option>
                    <option value="failed" {{ $schedule->status === 'failed' ? 'selected' : '' }}>Gagal</option>
                </select>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-semibold btn-animate">
                    <i class="bi bi-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Animasi tombol & card --}}
<style>
    .card {
        background: #fff;
        transition: all 0.3s ease;
    }
    .card:hover {
        transform: scale(1.01);
    }

    .btn-animate {
        transition: all 0.25s ease;
        box-shadow: 0 4px 10px rgba(0, 123, 255, 0.25);
    }
    .btn-animate:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 14px rgba(0, 123, 255, 0.4);
    }
    .btn-animate:active {
        transform: scale(0.96);
    }
</style>
@endsection
