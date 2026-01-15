<table class="table align-middle">
    <thead class="table-primary text-center">
        <tr>
            <th>🕒 Waktu</th>
            <th>📟 Perangkat</th>
            <th>⚖️ Jumlah</th>
            <th>⚙️ Jenis</th>
            <th>✅ Status</th>
        </tr>
    </thead>
    <tbody>
        @forelse($logs as $log)
            <tr class="text-center fade-in">
                <td class="fw-medium">{{ \Carbon\Carbon::parse($log->ran_at)->format('d M Y H:i') }}</td>
                <td>{{ $log->device->name ?? '-' }}</td>
                <td>{{ $log->amount }} g</td>
                <td>
                    @if($log->type == 'manual')
                        <span class="badge rounded-pill bg-info-subtle text-info-emphasis px-3 py-2">
                            <i class="bi bi-hand-index-thumb"></i> Manual
                        </span>
                    @else
                        <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                            <i class="bi bi-clock-history"></i> Otomatis
                        </span>
                    @endif
                </td>
                <td>
                    @switch($log->status)
                        @case('success')
                            <span class="badge rounded-pill bg-success-subtle text-success-emphasis px-3 py-2">
                                <i class="bi bi-check-circle"></i> Berhasil
                            </span>
                            @break

                        @case('pending')
                            <span class="badge rounded-pill bg-warning-subtle text-warning-emphasis px-3 py-2">
                                <i class="bi bi-hourglass-split"></i> Pending
                            </span>
                            @break

                        @case('failed')
                            <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis px-3 py-2">
                                <i class="bi bi-x-circle"></i> Gagal
                            </span>
                            @break

                        @case('error')
                            <span class="badge rounded-pill bg-danger-subtle text-danger-emphasis px-3 py-2">
                                <i class="bi bi-exclamation-octagon"></i> Error
                            </span>
                            @break

                        @default
                            <span class="badge rounded-pill bg-secondary-subtle text-secondary-emphasis px-3 py-2">
                                <i class="bi bi-question-circle"></i> Tidak Diketahui
                            </span>
                    @endswitch
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="5" class="text-center text-muted py-4">
                    <i class="bi bi-bell-slash fs-3 d-block mb-2"></i>
                    Belum ada notifikasi pemberian pakan.
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<style>
.badge {
    transition: all 0.3s ease;
}
.badge:hover {
    transform: scale(1.05);
}

.fade-in {
    animation: fadeIn 0.6s ease-in-out;
}
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}
</style>
