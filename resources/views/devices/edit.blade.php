@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm rounded-4 p-4 mt-3">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-semibold text-dark m-0">
            <i class="bi bi-cpu text-primary me-2"></i> Edit Perangkat
        </h4>
        <a href="{{ route('devices.index') }}" class="btn btn-outline-secondary hover-scale">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('devices.update', $device->id) }}" method="POST" class="needs-validation" novalidate>
        @csrf
        @method('PUT')

        {{-- Nama perangkat --}}
        <div class="mb-3">
            <label for="name" class="form-label fw-medium">Nama Perangkat</label>
            <div class="input-group">
                <span class="input-group-text bg-light">
                    <i class="bi bi-cpu text-primary"></i>
                </span>
                <input type="text" name="name" id="name" class="form-control"
                    placeholder="Contoh: ESP32 Kolam Utama" required
                    value="{{ old('name', $device->name) }}">
            </div>
            @error('name')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tipe perangkat --}}
        <div class="mb-3">
            <label for="type" class="form-label fw-medium">Tipe Perangkat</label>
            <div class="input-group">
                <span class="input-group-text bg-light">
                    <i class="bi bi-diagram-3 text-primary"></i>
                </span>
                <select name="type" id="type" class="form-select" required>
                    <option value="http" {{ old('type', $device->type) == 'http' ? 'selected' : '' }}>HTTP</option>
                    <option value="mqtt" {{ old('type', $device->type) == 'mqtt' ? 'selected' : '' }}>MQTT</option>
                </select>
            </div>
            @error('type')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Alamat IP --}}
        <div class="mb-3">
            <label for="ip" class="form-label fw-medium">Alamat IP</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-wifi text-success"></i></span>
                <input type="text" name="ip" id="ip" class="form-control"
                    placeholder="Contoh: 192.168.0.10" value="{{ old('ip', $device->ip) }}">
            </div>
            @error('ip')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- API Token --}}
        <div class="mb-3">
            <label for="api_token" class="form-label fw-medium">API Token</label>
            <div class="input-group">
                <span class="input-group-text bg-light"><i class="bi bi-key text-warning"></i></span>
                <input type="text" name="api_token" id="api_token" class="form-control"
                    placeholder="Opsional" value="{{ old('api_token', $device->api_token) }}">
            </div>
            @error('api_token')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Metadata --}}
        <div class="mb-4">
            <label for="meta" class="form-label fw-medium">Metadata (Opsional)</label>
            <textarea name="meta" id="meta" rows="3" class="form-control"
                placeholder='Contoh: {"description": "Kolam utama"}'>{{ old('meta', $device->meta) }}</textarea>
            @error('meta')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-end gap-2">
            <button type="submit" class="btn btn-success px-4 hover-scale" id="saveBtn">
                <i class="bi bi-check-circle"></i> Simpan Perubahan
            </button>
            <a href="{{ route('devices.index') }}" class="btn btn-outline-secondary px-4 hover-scale">
                <i class="bi bi-x-circle"></i> Batal
            </a>
        </div>
    </form>
</div>

<style>
/* Hover efek tombol */
.hover-scale {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-scale:hover {
    transform: scale(1.05);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}

/* Animasi tombol simpan tambahan */
#saveBtn {
    transition: all 0.25s ease-in-out;
}
#saveBtn:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(25, 135, 84, 0.3);
}
#saveBtn:active {
    transform: translateY(0);
    box-shadow: none;
}

/* Responsif */
@media (max-width: 768px) {
    .card { padding: 1.25rem; border-radius: 0; box-shadow: none; }
    .input-group-text { display: none; }
    .btn { width: 100%; }
    .d-flex.justify-content-end { flex-direction: column; }
}
</style>

<script>
(function() {
    'use strict';
    const forms = document.querySelectorAll('.needs-validation');
    Array.from(forms).forEach(form => {
        form.addEventListener('submit', event => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        }, false);
    });
})();
</script>
@endsection
