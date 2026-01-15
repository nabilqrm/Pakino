@extends('layouts.app')

@section('content')
    <div class="container py-4">

        <div class="text-center mb-4">
            <h3 class="fw-bold mb-1"
            style="text-color=#141421">
                Sistem Pemberian Pakan Ikan Otomatis
            </h3>
            <p class="text-muted">Kelola dan pantau perangkat pakan ikanmu dengan mudah dan efisien.</p>
        </div>

        <div class="row g-4">
            <!-- MANUAL FEED -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 p-4 bg-light">
                    <h5 class="fw-semibold text-dark mb-3">
                        <i class="bi bi-hand-index-thumb text-primary"></i> Pemberian Pakan Manual
                    </h5>

                    <form id="manualFeedForm">
                        <div class="mb-3">
                            <label for="device" class="form-label fw-medium">Pilih Perangkat</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="bi bi-cpu"></i>
                                </span>
                                <select id="device" class="form-select" required>
                                    @foreach ($devices as $device)
                                        <option value="{{ $device->id }}">
                                            {{ $device->name ?? 'Perangkat #' . $device->id }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="amount" class="form-label fw-medium">Jumlah Pakan (gram)</label>
                            <div class="input-group">
                                <span class="input-group-text bg-primary text-white">
                                    <i class="bi bi-droplet"></i>
                                </span>
                                <input type="number" id="amount" class="form-control" min="1" value="1" required>
                            </div>
                        </div>


                        <div class="d-flex justify-content-end">
    <button class="btn fw-semibold text-white px-4 py-2 shadow-sm"
        type="submit"
        style="background-color:#141421; border:none; transition:all 0.2s ease; transform-origin:right;">
        <i class="bi bi-send"></i> Berikan Pakan Sekarang
    </button>
</div>

<style>
    button:hover {
        transform: scale(0.95) translateX(5px); /* mengecil & geser sedikit ke kanan */
        background-color: #1d1d2eff; /* biru sedikit lebih terang saat hover */
    }
</style>

                    </form>

                    <div id="feedResult" class="mt-3 text-center fw-medium"></div>
                </div>
            </div>

            <!-- LOG SECTION -->
            <div class="col-md-6">
                <div class="card shadow-sm border-0 rounded-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-semibold text-dark mb-0">
                            <i class="bi bi-clock-history text-primary"></i> Log Pemberian Pakan
                        </h5>
                        <button class="btn btn-outline-primary btn-sm" onclick="refreshFeedLog()">
                            <i class="bi bi-arrow-clockwise"></i> Refresh
                        </button>
                    </div>

                    <div id="feedLogTable" class="mt-2 text-muted text-center py-3">
                        <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                        <small class="ms-2">Memuat data log...</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ================================= --}}
    {{-- SCRIPT --}}
    {{-- ================================= --}}
    <script>
        document.addEventListener('DOMContentLoaded', refreshFeedLog);

        const form = document.getElementById('manualFeedForm');
        const resultDiv = document.getElementById('feedResult');

        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const deviceId = document.getElementById('device').value;
            const amount = document.getElementById('amount').value;

            resultDiv.innerHTML = `<div class="text-info"><i class="bi bi-arrow-repeat"></i> Mengirim perintah...</div>`;

            try {
                const res = await fetch(`/api/devices/${deviceId}/feed`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({ amount })
                });

                const data = await res.json();
                if (res.ok) {
                    resultDiv.innerHTML = `<div class="text-success"><i class="bi bi-check-circle"></i> Pakan berhasil diberikan!</div>`;
                    refreshFeedLog();
                } else {
                    resultDiv.innerHTML = `<div class="text-danger"><i class="bi bi-exclamation-triangle"></i> Gagal: ${data.message || 'Terjadi kesalahan'}</div>`;
                }
            } catch (err) {
                resultDiv.innerHTML = `<div class="text-danger"><i class="bi bi-wifi-off"></i> Gagal mengirim: ${err.message}</div>`;
            }
        });

        async function refreshFeedLog() {
            const tableContainer = document.getElementById('feedLogTable');
            tableContainer.innerHTML = `
                <div class="spinner-border text-primary spinner-border-sm" role="status"></div>
                <small class="ms-2">Memuat data log...</small>
            `;

            try {
                const res = await fetch('/api/feed/logs');
                const html = await res.text();
                tableContainer.innerHTML = html || '<div class="text-muted">Belum ada data log.</div>';
            } catch (err) {
                console.error('Gagal memuat log:', err);
                tableContainer.innerHTML = '<div class="text-danger"><i class="bi bi-x-circle"></i> Gagal memuat data log.</div>';
            }
        }
    </script>
@endsection