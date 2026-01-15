@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-primary mb-1">👤 Tambah Pengguna Baru</h3>
            <p class="text-muted mb-0">Isi data di bawah untuk menambahkan akun pengguna baru ke sistem</p>
        </div>
        <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    {{-- Notifikasi sukses --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm rounded-3" role="alert">
            <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card border-0 shadow-lg rounded-4 p-4">
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="name" class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="name" id="name" class="form-control form-control-lg rounded-3"
                        placeholder="Masukkan nama pengguna" required>
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" id="email" class="form-control form-control-lg rounded-3"
                        placeholder="Masukkan alamat email" required>
                </div>

                <div class="col-md-6">
                    <label for="password" class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" id="password" class="form-control form-control-lg rounded-3"
                        placeholder="Minimal 6 karakter" required>
                </div>

                <div class="col-md-6">
                    <label for="role" class="form-label fw-semibold">Peran</label>
                    <select name="role" id="role" class="form-select form-select-lg rounded-3">
                        <option value="user" selected>User</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
            </div>

            <div class="d-flex justify-content-end mt-4">
                <button type="submit" class="btn btn-primary px-4 rounded-pill fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<style>
.card {
    background: #fff;
    transition: all 0.3s ease;
}
.card:hover { transform: scale(1.01); }

.btn-primary {
    transition: all 0.25s ease;
    box-shadow: 0 4px 10px rgba(0, 123, 255, 0.25);
}
.btn-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 6px 14px rgba(0, 123, 255, 0.4);
}
.btn-primary:active { transform: scale(0.96); }
</style>
@endsection
