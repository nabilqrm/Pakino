@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <div class="card shadow-lg border-0 p-4 rounded-4">

            {{-- Header --}}
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold text-primary mb-0">
                    <i class="bi bi-calendar-week-fill me-2"></i> Tambah Jadwal Pakan
                </h4>
            </div>

            <form action="{{ route('admin.schedules.store') }}" method="POST" class="mt-2">
                @csrf

                {{-- Jika device datang dari halaman show --}}
                @isset($device)
                    <div class="alert alert-primary border-0 rounded-4 d-flex align-items-center">
                        <i class="bi bi-hdd-network fs-5 me-2"></i>
                        <div>
                            Perangkat terpilih:
                            <strong>{{ $device->name }}</strong>
                        </div>
                    </div>

                    <input type="hidden" name="device_id" value="{{ $device->id }}">
                @else
                    {{-- Dropdown pilih device --}}
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Pilih Perangkat</label>
                        <select name="device_id" class="form-select rounded-3 shadow-sm-sm" required>
                            <option value="">— Pilih Perangkat —</option>
                            @foreach ($devices as $dev)
                                <option value="{{ $dev->id }}">{{ $dev->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @endisset


                {{-- Waktu Pakan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Waktu Pakan</label>
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white">
                            <i class="bi bi-clock"></i>
                        </span>
                        <input type="time" class="form-control rounded-end" name="time" required>
                    </div>
                </div>

                {{-- Jumlah Pakan --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">Jumlah Pakan (gram)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-primary text-white">
                            <i class="bi bi-cup-hot-fill"></i>
                        </span>
                        <input type="number" class="form-control rounded-end" name="amount" min="1" required>
                    </div>
                </div>

                {{-- Hari Aktif --}}
                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        <i class="bi bi-calendar-range-fill text-primary me-1"></i> Hari Aktif
                    </label>

                    <div class="row">
                        @php
                            $days = ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
                        @endphp

                        @foreach ($days as $day)
                            <div class="col-6 col-md-4 mb-2">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="days[]" value="{{ $day }}"
                                        id="day_{{ $day }}">
                                    <label class="form-check-label" for="day_{{ $day }}">
                                        {{ $day }}
                                    </label>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Status Jadwal --}}
                <div class="form-check form-switch mb-4">
                    <input type="checkbox" class="form-check-input" id="statusSwitch" name="status" value="active" checked>
                    <label class="form-check-label fw-semibold" for="statusSwitch">
                        Aktifkan Jadwal
                    </label>
                </div>

        </div>

        {{-- Tombol --}}
        <div class="d-flex justify-content-end mt-4">
            <a href="{{ url()->previous() }}" class="btn btn-outline-secondary rounded-3 px-4 me-2">
                <i class="bi bi-arrow-left me-1"></i> Kembali
            </a>

            <button class="btn btn-primary rounded-3 px-4">
                <i class="bi bi-check-circle me-1"></i> Simpan Jadwal
            </button>
        </div>

        </form>
    </div>
    </div>
@endsection