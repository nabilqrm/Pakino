<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pakan Ikan Otomatis</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body {
            background: linear-gradient(167deg, #00f2fe 0%, #194f7eff 100%);
            font-family: 'Poppins', sans-serif;
            overflow: hidden;
        }

        /* 🌫️ Efek kaca tajam */
        .card {
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            box-shadow: 0 8px 32px rgba(31, 38, 135, 0.3);
            color: #fff;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: translateY(-3px);
        }

        .icon-circle {
            width: 75px;
            height: 75px;
            background: rgba(255, 255, 255, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0 auto 15px auto;
        }

        .icon-circle i {
            color: #ffffff;
        }

        .app-title {
            font-weight: 700;
            color: #fff;
            letter-spacing: 0.5px;
        }

        .form-control {
            border-radius: 12px;
            border: none;
            background: rgba(255, 255, 255, 0.85);
            color: #000;
        }

        .form-control:focus {
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.25);
        }

        .btn-primary {
            background: linear-gradient(90deg, #007bff, #0e3a56);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            opacity: 0.9;
            transform: scale(1.02);
        }

        .alert {
            background: rgba(255, 0, 0, 0.4);
            border: none;
            color: #fff;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.8) !important;
        }

        /* ✨ Efek halus muncul */
        .card {
            animation: fadeUp 0.8s ease forwards;
            opacity: 0;
            transform: translateY(15px);
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>

<body class="d-flex justify-content-center align-items-center vh-100">

    <div class="card shadow-lg p-4" style="width: 360px;">
        <div class="icon-circle">
            <i class="bi bi-person-circle fs-1"></i>
        </div>

        <h4 class="text-center mb-4 app-title">Login Akun</h4>

        @if ($errors->any())
            <div class="alert alert-danger py-2">
                <i class="bi bi-exclamation-triangle"></i> {{ $errors->first() }}
            </div>
        @endif

        <form action="/login" method="POST">
            @csrf
            <div class="mb-3">
                <label class="form-label fw-medium text-white">Email</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary border-0">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" class="form-control" required autofocus>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-medium text-white">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light text-secondary border-0">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" class="form-control" required>
                </div>
            </div>

            <button class="btn btn-primary w-100 fw-semibold mt-2">
                <i class="bi bi-box-arrow-in-right me-1"></i> Masuk
            </button>
        </form>

        <div class="text-center mt-3 small text-light">
            Pakan Ikan Otomatis
        </div>
    </div>

</body>
</html>
