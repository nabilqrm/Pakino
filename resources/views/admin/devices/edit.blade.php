@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">✏️ Edit Perangkat</h3>
            <p class="text-muted mb-0">Perbarui informasi perangkat di bawah ini</p>
        </div>
        <a href="{{ route('admin.devices.index') }}" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <div class="card border-0 shadow-lg rounded-4 p-4">
        <form method="POST" action="{{ route('admin.devices.update', $device->id) }}">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="name" class="form-label fw-semibold">Nama Perangkat</label>
                <input type="text" name="name" id="name" class="form-control form-control-lg rounded-3"
                       value="{{ old('name', $device->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label fw-semibold">Status</label>
                <select name="status" id="status" class="form-select form-select-lg rounded-3" required>
                    <option value="online" {{ $device->status === 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ $device->status === 'offline' ? 'selected' : '' }}>Offline</option>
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
@endsection
