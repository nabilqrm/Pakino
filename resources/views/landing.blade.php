<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pakan Ikan Otomatis</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: linear-gradient(135deg, #0d1b2a, #1b263b, #415a77);
            color: #fff;
            font-family: 'Poppins', sans-serif;
            overflow-x: hidden;
        }
        nav.navbar {
            background: rgba(0, 0, 0, 0.2);
            backdrop-filter: blur(10px);
        }
        .hero {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-direction: column;
            text-align: center;
        }
        .hero h1 {
            font-weight: 700;
            font-size: 3rem;
            color: #00b4d8;
        }
        .hero p {
            font-size: 1.1rem;
            color: #dceefc;
        }
        .btn-main {
            background: #00b4d8;
            border: none;
            color: white;
            font-weight: 600;
            padding: 12px 32px;
            border-radius: 50px;
            transition: 0.3s;
        }
        .btn-main:hover {
            background: #0077b6;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(0, 183, 255, 0.3);
        }
        .feature-icon {
            font-size: 2.5rem;
            color: #00b4d8;
        }
        footer {
            background: rgba(0, 0, 0, 0.3);
            padding: 20px;
            text-align: center;
            color: #aaa;
            font-size: 0.9rem;
        }
    </style>
</head>
<body>

    {{-- 🔹 Navbar --}}
    <nav class="navbar navbar-expand-lg navbar-dark fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <img src="{{ asset('images/pakinologo.png') }}" alt="Pakino" width="45" class="me-2">
                Pakino
            </a>
            <div class="ms-auto">
                <a href="{{ route('login') }}" class="btn btn-outline-light me-2">Login</a>
            </div>
        </div>
    </nav>

    {{-- 🌊 Hero Section --}}
    <section class="hero">
        <div class="container">
            <h1>Automasi Pemberian Pakan Ikan dengan Cerdas</h1>
            <p class="mt-3 mb-4">
                Pantau, atur, dan kontrol pemberian pakan ikan dari mana saja dengan sistem otomatis berbasis IoT.
            </p>
            <a href="{{ route('login') }}" class="btn btn-main btn-lg">
                <i class="bi bi-play-circle"></i> Mulai Sekarang
            </a>
        </div>
    </section>

    {{-- 💧 Fitur --}}
    <section class="py-5 bg-light text-dark">
        <div class="container text-center">
            <h2 class="fw-bold mb-4">Fitur Unggulan</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <i class="bi bi-wifi feature-icon mb-3"></i>
                    <h5>Kendali Jarak Jauh</h5>
                    <p>Hubungkan perangkat dengan internet untuk mengontrol pemberian pakan dari dashboard.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-calendar-check feature-icon mb-3"></i>
                    <h5>Penjadwalan Otomatis</h5>
                    <p>Atur jadwal harian sesuai kebutuhan ikan tanpa khawatir lupa memberi pakan.</p>
                </div>
                <div class="col-md-4">
                    <i class="bi bi-bell feature-icon mb-3"></i>
                    <h5>Notifikasi Real-time</h5>
                    <p>Dapatkan pemberitahuan saat pakan diberikan atau jika terjadi kesalahan sistem.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- 🌿 CTA Section --}}
    <section class="py-5 text-center" style="background:#001d3d;">
        <div class="container">
            <h2 class="fw-bold mb-3 text-white">Mulai Otomatiskan Kolam Ikanmu Hari Ini</h2>
            <p class="mb-4 text-light">Bergabunglah dengan ratusan peternak yang sudah lebih efisien menggunakan Pakino.</p>
            </a>
        </div>
    </section>

    {{-- ⚓ Footer --}}
    <footer>
        <p>© {{ date('Y') }} Pakino — Sistem Pemberian Pakan Ikan Otomatis</p>
    </footer>

</body>
</html>
