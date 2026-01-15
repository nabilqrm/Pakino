@extends('layouts.app')

@section('content')
    <div class="container py-5">

        <h1 class="text-3xl fw-bold mb-6 text-primary">Dashboard Admin</h1>

        <!-- Stats Cards -->
        <div class="row g-4 mb-5">
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm rounded-4 border-0 p-4 text-center text-white bg-primary">
                    <div class="d-flex justify-content-center mb-2">
                        <i class="bi bi-people-fill fs-2"></i>
                    </div>
                    <h5>Total Users</h5>
                    <p class="fs-3 fw-bold">{{ $totalUsers }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm rounded-4 border-0 p-4 text-center text-white bg-success">
                    <div class="d-flex justify-content-center mb-2">
                        <i class="bi bi-cpu-fill fs-2"></i>
                    </div>
                    <h5>Total Devices</h5>
                    <p class="fs-3 fw-bold">{{ $totalDevices }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm rounded-4 border-0 p-4 text-center text-white bg-warning">
                    <div class="d-flex justify-content-center mb-2">
                        <i class="bi bi-calendar-event-fill fs-2"></i>
                    </div>
                    <h5>Total Schedules</h5>
                    <p class="fs-3 fw-bold">{{ $totalSchedules }}</p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card shadow-sm rounded-4 border-0 p-4 text-center text-white bg-danger">
                    <div class="d-flex justify-content-center mb-2">
                        <i class="bi bi-list-task fs-2"></i>
                    </div>
                    <h5>Feed Logs</h5>
                    <p class="fs-3 fw-bold">{{ $totalFeedLogs }}</p>
                </div>
            </div>
            </div>
        </div>

        <!-- Latest Users -->
        <div class="mb-5">
            <h2 class="fs-4 fw-semibold mb-3">User Terbaru</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle shadow-sm rounded-4 bg-white overflow-hidden">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Nama</th>
                            <th>Email</th>
                            <th>Jumlah Device</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestUsers as $user)
                            <tr>
                                <td class="ps-4">{{ $user->name }}</td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->devices->count() }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Latest Devices -->
        <div class="mb-5">
            <h2 class="fs-4 fw-semibold mb-3">Device Terbaru</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle shadow-sm rounded-4 bg-white overflow-hidden">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Device Name</th>
                            <th>Owner</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestDevices as $device)
                            <tr>
                                <td class="ps-4">{{ $device->name }}</td>
                                <td>{{ $device->user->name ?? '-' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Latest Feed Logs -->
        <div class="mb-5">
            <h2 class="fs-4 fw-semibold mb-3">Feed Logs Terbaru</h2>
            <div class="table-responsive">
                <table class="table table-hover align-middle shadow-sm rounded-4 bg-white overflow-hidden">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">Device</th>
                            <th>User</th>
                            <th>Jumlah</th>
                            <th>Status</th>
                            <th>Waktu</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($latestFeeds as $feed)
                                    <tr>
                                        <td class="ps-4">{{ $feed->device->name ?? '-' }}</td>
                                        <td>{{ $feed->user->name ?? '-' }}</td>
                                        <td>{{ $feed->amount ?? '-' }} gr</td> <!-- jumlah pakan ditampilkan -->
                                        <td>
                                            <span
                                                class="badge 
                            {{ $feed->status === 'success' ? 'bg-success' : ($feed->status === 'failed' ? 'bg-danger' : 'bg-secondary') }}">
                                                {{ ucfirst($feed->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $feed->created_at->format('d/m/Y H:i') }}</td>
                                    </tr>
                        @endforeach

                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <style>
        .table-hover tbody tr:hover {
            background-color: #f1f5f9;
            transition: all 0.2s ease;
        }

        .card {
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
        }

        .badge {
            font-size: 0.85rem;
        }
    </style>
@endsection