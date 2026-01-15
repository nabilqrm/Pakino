@extends('layouts.app')

@section('content')
    <div class="container py-5">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h3 class="fw-bold text-primary mb-1">✏️ Edit Pengguna</h3>
                <p class="text-muted mb-0">Perbarui data akun pengguna di bawah ini</p>
            </div>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary rounded-pill px-3">
                <i class="bi bi-arrow-left"></i> Kembali
            </a>
        </div>

        <div class="card border-0 shadow-lg rounded-4 p-4">
            <form method="POST" action="{{ route('admin.users.update', $user->id) }}" id="editUserForm">
                @csrf
                @method('PUT')

                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="name" id="name" class="form-control form-control-lg rounded-3"
                            value="{{ old('name', $user->name) }}" placeholder="Masukkan nama pengguna" required>
                    </div>

                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" id="email" class="form-control form-control-lg rounded-3"
                            value="{{ old('email', $user->email) }}" placeholder="Masukkan alamat email" required>
                    </div>

                    <div class="col-md-6">
                        <label for="role" class="form-label fw-semibold">Peran</label>
                        <select name="role" id="role" class="form-select form-select-lg rounded-3" required>
                            <option value="user" {{ $user->role === 'user' ? 'selected' : '' }}>User</option>
                            <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold">Password Baru</label>
                    <input type="password" name="password" id="password" class="form-control form-control-lg rounded-3"
                        placeholder="-">
                </div>


                <div class="d-flex justify-content-end mt-4">
                    <button type="submit" id="submitBtn" class="btn btn-primary px-4 rounded-pill fw-semibold btn-animate">
                        <i class="bi bi-save me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('editUserForm').addEventListener('submit', function () {
            const btn = document.getElementById('submitBtn');
            btn.disabled = true;
            btn.classList.add('loading');
            btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Menyimpan...';
        });
    </script>

    <style>
        .card {
            background: #fff;
            transition: all 0.3s ease;
        }

        .card:hover {
            transform: scale(1.01);
        }

        /* Tombol animasi */
        .btn-animate {
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(0, 123, 255, 0.25);
        }

        .btn-animate:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 14px rgba(0, 123, 255, 0.4);
        }

        .btn-animate:active {
            transform: scale(0.96);
        }

        .btn-animate.loading {
            opacity: 0.85;
            transform: scale(0.98);
        }
    </style>
@endsection