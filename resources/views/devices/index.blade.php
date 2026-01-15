@extends('layouts.app')

@section('content')
    <div class="card border-0 shadow-sm p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold text-primary mb-0"> <i class="bi bi-cpu-fill text-primary"></i> Daftar Perangkat
            </h4>
            <a href="{{ route('devices.create') }}"
                class="btn btn-primary px-3 py-2 rounded-3 fw-semibold shadow-sm hover-scale">
                <i class="bi bi-plus-circle me-1"></i> Tambah Perangkat
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
                <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="table-responsive">
            <table class="table align-middle">
                <thead class="table-primary text-center">
                    <tr>
                        <th>ID</th>
                        <th>📟 Nama Perangkat</th>
                        <th>🌐 Alamat IP</th>
                        <th>🛠️ Tipe</th>
                        <th>⚡ Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($devices as $index => $device)
                        <tr class="text-center fade-in">
                            <td class="fw-semibold text-dark">{{ $index + 1 }}</td>
                            <td class="fw-medium text-dark">{{ $device->name }}
                            </td>
                            <td>
                                <i class="bi bi-wifi text-success me-1"></i>{{ $device->ip }}
                            </td>
                            <td>
                                @if($device->type == 'esp32')
                                    <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">ESP32</span>
                                @elseif($device->type == 'esp8266')
                                    <span
                                        class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">ESP8266</span>
                                @else
                                    <span
                                        class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">{{ ucfirst($device->type ?? '-') }}</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('devices.edit', $device->id) }}"
                                    class="btn btn-sm btn-outline-warning rounded-pill me-1 hover-scale" title="Edit">
                                    ✏️
                                </a>
                                <form action="{{ route('devices.destroy', $device->id) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Hapus perangkat ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger rounded-pill hover-scale" title="Hapus">
                                        🗑️
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-5">
                                <i class="bi bi-robot fs-3 d-block mb-2"></i>
                                Belum ada perangkat terdaftar.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <style>
        /* Fade-in tiap baris tabel */
        .fade-in {
            animation: fadeIn 0.6s ease-in-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Hover efek pada tombol */
        .hover-scale {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .hover-scale:hover {
            transform: scale(1.1);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* Badge hover effect */
        .badge {
            transition: all 0.3s ease;
        }

        .badge:hover {
            transform: scale(1.05);
        }
    </style>
@endsection