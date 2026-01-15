@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card shadow-lg border-0 p-4 rounded-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h4 class="fw-bold text-primary mb-0">
                <i class="bi bi-journal-text me-2"></i> History
            </h4>
            <div class="d-flex gap-2">
                <button id="refreshBtn" class="btn btn-outline-primary btn-sm">
                    <i class="bi bi-arrow-repeat"></i> Refresh
                </button>
                <span class="badge bg-light text-primary border border-primary px-3 py-2">
                    Total: <span id="totalLogs">{{ count($logs) }}</span> Log
                </span>
            </div>
        </div>

        <div id="logTable" class="table-responsive">
            @include('notifications.partials.table', ['logs' => $logs])
        </div>
    </div>
</div>

{{-- ✨ Animasi + AJAX logic --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
    const refreshBtn = document.getElementById('refreshBtn');
    const logTable = document.getElementById('logTable');
    const totalLogs = document.getElementById('totalLogs');

    refreshBtn.addEventListener('click', async () => {
        refreshBtn.disabled = true;
        refreshBtn.innerHTML = '<i class="bi bi-hourglass-split"></i> Memuat...';

        try {
            const response = await fetch("{{ route('notifications.refresh') }}");
            const data = await response.text();

            logTable.innerHTML = data;

            // Update total
            const newCount = document.querySelectorAll('#logTable tbody tr').length;
            totalLogs.textContent = newCount;

            // Efek animasi halus
            logTable.style.opacity = 0;
            setTimeout(() => {
                logTable.style.opacity = 1;
                logTable.style.transition = 'opacity 0.4s ease-in-out';
            }, 100);

        } catch (error) {
            alert("Gagal memuat notifikasi ulang.");
        } finally {
            refreshBtn.disabled = false;
            refreshBtn.innerHTML = '<i class="bi bi-arrow-repeat"></i> Refresh';
        }
    });
});
</script>

<style>
.table thead {
    background: linear-gradient(90deg, #4facfe 0%, #00f2fe 100%);
    color: #fff;
    font-weight: 600;
}
.table tbody tr {
    transition: all 0.3s ease;
}
.table tbody tr:hover {
    background-color: #f8fbff;
    transform: scale(1.01);
}
.card {
    background: #ffffffcc;
    backdrop-filter: blur(6px);
}
.text-primary {
    color: #007bff !important;
}
</style>
@endsection
