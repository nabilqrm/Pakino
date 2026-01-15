<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pakino</title>
    <link rel="icon" type="image/png" href="{{ asset('images/favicon.png') }}">

    {{-- Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    {{-- Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    {{-- Custom CSS --}}
    <style>
        body {
            margin: 0;
            background: #f5f6fa;
            font-family: 'Segoe UI', sans-serif;
        }

        /* ==== SIDEBAR ==== */
        .sidebar {
            width: 250px;
            background: #141421 !important;
            position: fixed;
            height: 100vh;
            display: flex;
            flex-direction: column;
            transition: all 0.3s ease;
            z-index: 1000;
        }

        /* ==== KONTEN ==== */
        .content {
            margin-left: 250px;
            padding: 30px;
            transition: margin-left 0.3s ease;
        }

        /* ==== RESPONSIVE MODE ==== */
        @media (max-width: 768px) {
            .sidebar {
                position: absolute;
                width: 100%;
                height: auto;
                display: none; /* sembunyikan sidebar */
            }

            .content {
                margin-left: 0 !important;
                width: 100% !important;
                padding: 20px !important;
            }
        }

        /* ==== LINK & USER ==== */
        .sidebar .nav-link {
            transition: background 0.2s;
            border-radius: 8px;
            padding-left: 12px !important;
            color: white;
            text-decoration: none;
        }

        .sidebar .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
        }

        .sidebar .nav-link.active {
            background: #0d6efd;
            font-weight: 600;
        }

        .user-info {
            background: #1e1e2f;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .user-info small {
            color: #ccc;
        }
    </style>
</head>

<body>
    {{-- Sidebar --}}
    @include('layouts.sidebar')

    {{-- Konten utama --}}
    <div class="content">
        @yield('content')
    </div>

    {{-- Bootstrap JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
