<div class="sidebar d-flex flex-column" id="sidebar">
    <a href="{{ Auth::check() && Auth::user()->role === 'admin' ? route('admin.dashboard') : route('dashboard') }}"
        class="logo-link mt-3 mb-4">
        <img src="{{ asset('images/pakinologo.png') }}" alt="Pakino Logo">
        <span>Pakino</span>
    </a>

    <nav class="nav flex-column px-3">
        @if(Auth::check() && Auth::user()->role === 'admin')
            <a href="{{ route('admin.users.index') }}"
                class="nav-link fade-item d-flex align-items-center py-2 {{ request()->routeIs('admin.users.*') ? 'active' : '' }}">
                <i class="bi bi-people me-2"></i> Kelola Pengguna
            </a>

            <a href="{{ route('admin.devices.index') }}"
                class="nav-link fade-item d-flex align-items-center py-2 {{ request()->routeIs('admin.devices.*') ? 'active' : '' }}">
                <i class="bi bi-hdd-network me-2"></i> Pantau Perangkat
            </a>
        @else
            <a href="{{ route('devices.index') }}"
                class="nav-link fade-item d-flex align-items-center py-2 {{ request()->routeIs('devices.*') ? 'active' : '' }}">
                <i class="bi bi-cpu me-2"></i> Perangkat
            </a>

            <a href="{{ route('schedules.index') }}"
                class="nav-link fade-item d-flex align-items-center py-2 {{ request()->routeIs('schedules.*') ? 'active' : '' }}">
                <i class="bi bi-calendar-check me-2"></i> Jadwal
            </a>

            <a href="{{ route('notifications.index') }}"
                class="nav-link fade-item d-flex align-items-center py-2 {{ request()->routeIs('notifications.*') ? 'active' : '' }}">
                <i class="bi bi-journal-text me-2"></i>History
            </a>
        @endif
    </nav>

    @auth
        <div class="user-info text-white px-3 py-4 border-top mt-auto">
            <div class="d-flex align-items-center mb-3 user-profile" style="cursor:pointer; gap:10px;">
                <div class="d-flex justify-content-center align-items-center shadow-sm" style="width:42px; height:42px; border-radius:50%;
                            background:linear-gradient(135deg, #004aad, #007bff);
                            color:white; font-weight:600; font-size:15px;">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>

                <div>
                    <div class="fw-semibold" style="font-size:14px;">{{ Auth::user()->name }}</div>
                    <div style="font-size:12px; color:rgba(255,255,255,0.6);">{{ Auth::user()->email }}</div>
                </div>
            </div>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="btn w-100 text-white fw-semibold logout-btn">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    @endauth
</div>

<!-- Tombol toggle sidebar -->
<button class="btn btn-primary d-md-none toggle-sidebar-btn" id="toggleSidebar">
    <i class="bi bi-list fs-4"></i>
</button>

<style>
    /* ====== SIDEBAR BASE ====== */
    .sidebar {
        width: 250px;
        background: #141421;
        height: 100vh;
        position: fixed;
        left: 0;
        top: 0;
        display: flex;
        flex-direction: column;
        transition: all 0.3s ease;
        box-shadow: 2px 0 15px #0000004d;
        z-index: 1000;
    }

    /* ====== MOBILE (portrait) ====== */
    @media (max-width: 768px) {
        .sidebar {
            transform: translateX(-100%);
        }

        .sidebar.active {
            transform: translateX(0);
        }

        .toggle-sidebar-btn {
            position: fixed;
            top: 15px;
            left: 15px;
            z-index: 1100;
            background: #3b82f6;
            border: none;
            border-radius: 50%;
            width: 45px;
            height: 45px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
        }
    }

    /* ====== LOGO ====== */
    .sidebar a.logo-link {
        text-decoration: none;
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        transition: transform 0.3s ease;
    }

    .sidebar a.logo-link img {
        width: 80px;
        height: auto;
        transition: transform 0.4s ease, filter 0.4s ease;
        filter: drop-shadow(0 0 8px rgba(59, 130, 246, 0.4));
    }

    /* ✨ Efek saat hover logo ✨ */
    .sidebar a.logo-link:hover img {
        transform: scale(1.1) rotate(-5deg);
        filter: drop-shadow(0 0 15px rgba(59, 130, 246, 0.8));
    }

    .sidebar a.logo-link:hover span {
        transform: translateY(-2px);
        text-shadow: 0 0 12px #3b82f6;
    }

    .sidebar a.logo-link span {
        margin-top: 5px;
        font-weight: 600;
        font-size: 16px;
        transition: all 0.3s ease;
    }

    /* ====== MENU LINK ====== */
    .nav-link {
        color: white !important;
        border-radius: 8px;
        margin-bottom: 4px;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .nav-link i {
        font-size: 1.2rem;
        transition: transform 0.25s ease, color 0.25s ease;
    }

    /* ✨ Efek hover menu ✨ */
    .nav-link:hover {
        background: rgba(255, 255, 255, 0.1);
        transform: translateX(6px);
        color: #3b82f6 !important;
    }

    .nav-link:hover i {
        color: #3b82f6;
        transform: rotate(15deg);
    }

    .nav-link.active {
        background-color: #3b82f6;
        box-shadow: 0 0 12px rgba(59, 130, 246, 0.4);
    }

    /* ====== LOGOUT BUTTON ====== */
    .logout-btn {
        background: linear-gradient(135deg, #0056b3, #070371);
        border: none;
        border-radius: 30px;
        font-size: 13px;
        padding: 8px 0;
        transition: all 0.3s ease;
    }

    .logout-btn:hover {
        opacity: 0.85;
        transform: scale(1.05);
        box-shadow: 0 0 10px rgba(0, 123, 255, 0.4);
    }

    /* ====== USER INFO ====== */
    .user-info {
        background: #1e1e2f;
        border-top: 1px solid rgba(255, 255, 255, 0.1);
    }

    .user-profile:hover {
        transform: scale(1.03);
        transition: all 0.3s ease;
    }
</style>

<script>
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.getElementById('toggleSidebar');

    function updateSidebarVisibility() {
        if (window.innerWidth <= 768) {
            sidebar.classList.remove('active'); // otomatis sembunyi di mode portrait
        } else {
            sidebar.classList.add('active'); // tampil lagi di mode desktop
        }
    }

    toggleBtn.addEventListener('click', () => {
        sidebar.classList.toggle('active');
    });

    // Jalankan saat pertama kali & saat resize layar
    updateSidebarVisibility();
    window.addEventListener('resize', updateSidebarVisibility);
</script>