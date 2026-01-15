@extends('layouts.app')

@section('content')
<div class="card border-0 shadow-sm p-4 rounded-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-primary mb-0">
            <i class="bi bi-calendar-check me-2 text-primary"></i> Daftar Jadwal Otomatis
        </h4>
        <a href="{{ route('schedules.create') }}" class="btn btn-primary px-3 py-2 rounded-3 fw-semibold shadow-sm hover-scale">
            <i class="bi bi-plus-circle me-1"></i> Tambah Jadwal
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm" role="alert">
            <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="table-responsive">
        <table class="table align-middle">
            <thead class="table-primary text-center">
                <tr>
                    <th>📟 Perangkat</th>
                    <th>🕒 Waktu</th>
                    <th>⚖️ Jumlah</th>
                    <th>📅 Hari Aktif</th>
                    <th>Status</th>
                    <th>🛠️ Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $schedule)
                    <tr class="text-center fade-in">
                        <td class="fw-semibold text-dark">{{ $schedule->device->name ?? '-' }}</td>
                        <td>{{ \Carbon\Carbon::parse($schedule->time)->format('H:i') }}</td>
                        <td>
                            <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">
                                ⚖️ {{ $schedule->amount }} g
                            </span>
                        </td>
                        <td>
                            @if($schedule->days)
                                @php
                                    $dayNames = [1 => 'Sen', 2 => 'Sel', 3 => 'Rab', 4 => 'Kam', 5 => 'Jum', 6 => 'Sab', 7 => 'Min'];
                                @endphp
                                @foreach(explode(',', $schedule->days) as $d)
                                    <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">{{ $dayNames[$d] ?? '' }}</span>
                                @endforeach
                            @else
                                <span class="badge rounded-pill bg-primary-subtle text-primary-emphasis px-3 py-2">Setiap Hari</span>
                            @endif
                        </td>
                        <td>
                            <div class="form-check form-switch d-inline-flex justify-content-center">
                                <input type="checkbox" class="form-check-input toggle-status" data-id="{{ $schedule->id }}"
                                    {{ $schedule->active ? 'checked' : '' }}>
                            </div>
                        </td>
                        <td>
                            <a href="{{ route('schedules.edit', $schedule) }}" 
                               class="btn btn-sm btn-outline-warning rounded-pill me-1 hover-scale" title="Edit">
                                ✏️
                            </a>
                            <form action="{{ route('schedules.destroy', $schedule) }}" method="POST" class="d-inline"
                                  onsubmit="return confirm('Hapus jadwal ini?')">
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
                        <td colspan="6" class="text-center text-muted py-4">
                            <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                            Belum ada jadwal otomatis.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- 🔔 Toast Notifikasi --}}
<div id="statusToast"
    class="position-fixed top-50 start-50 translate-middle rounded-3 px-4 py-3 shadow-lg text-white fw-semibold text-center"
    style="display:none; z-index:2000; min-width:260px; opacity:0; transition:opacity 0.4s ease;">
    <i class="bi me-2" id="toastIcon"></i>
    <span id="toastMessage"></span>
</div>

<style>
/* Badge & efek animasi sama seperti tema log */
.badge {
    transition: all 0.3s ease;
}
.badge:hover {
    transform: scale(1.05);
}

/* Fade-in tiap baris tabel */
.fade-in {
    animation: fadeIn 0.6s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

/* Hover efek pada tombol */
.hover-scale {
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}
.hover-scale:hover {
    transform: scale(1.1);
    box-shadow: 0 4px 10px rgba(0,0,0,0.15);
}
</style>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const switches = document.querySelectorAll('.toggle-status');
        const toast = document.getElementById('statusToast');
        const toastMsg = document.getElementById('toastMessage');
        const toastIcon = document.getElementById('toastIcon');

        function showToast(message, color, icon) {
            toast.style.backgroundColor = color;
            toastIcon.className = `bi ${icon} me-2`;
            toastMsg.textContent = message;

            toast.style.display = 'block';
            setTimeout(() => toast.style.opacity = 1, 10);

            setTimeout(() => {
                toast.style.opacity = 0;
                setTimeout(() => toast.style.display = 'none', 400);
            }, 2000);
        }

        switches.forEach(sw => {
            sw.addEventListener('change', async function () {
                const scheduleId = this.dataset.id;
                const isActive = this.checked ? 1 : 0;

                try {
                    const response = await fetch(`/schedules/${scheduleId}/toggle`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json'
                        },
                        body: JSON.stringify({ active: isActive })
                    });

                    const result = await response.json();
                    if (result.success) {
                        showToast(
                            isActive ? 'Jadwal diaktifkan' : 'Jadwal dinonaktifkan',
                            isActive ? '#198754' : '#dc3545',
                            isActive ? 'bi-check-circle-fill' : 'bi-x-circle-fill'
                        );
                    } else {
                        showToast('Gagal mengubah status jadwal.', '#dc3545', 'bi-exclamation-triangle-fill');
                        this.checked = !isActive;
                    }
                } catch (err) {
                    console.error(err);
                    showToast('Terjadi kesalahan koneksi.', '#dc3545', 'bi-exclamation-triangle-fill');
                    this.checked = !isActive;
                }
            });
        });
    });
</script>
@endsection
