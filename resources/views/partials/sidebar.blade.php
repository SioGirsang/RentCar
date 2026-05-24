<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="toggle-sidebar" id="toggleSidebar">
        <i class="fas fa-chevron-left"></i>
    </div>

    <div class="sidebar-header">
        <a href="#" class="brand-logo">
            <div class="logo-icon">
                <i class="fas fa-car"></i>
            </div>
            <div class="logo-text">Rent<span>Car</span></div>
        </a>
    </div>

    <div class="user-profile">
        <div class="avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="user-info">
            <div class="user-name">Admin Rental</div>
            <div class="user-role">Administrator</div>
        </div>
    </div>

    <div class="sidebar-nav">
        <div class="nav-section">
            <div class="nav-title">MAIN MENU</div>
            <ul class="nav-items">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('pages.dashboard') ? 'active' : '' }}"
                        href="{{ route('pages.dashboard') }}">
                        <i class="fas fa-tachometer-alt nav-icon"></i>
                        <span class="nav-text">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('kendaraan.*') ? 'active' : '' }}"
                        href="{{ route('kendaraan.index') }}">
                        <i class="fas fa-car nav-icon"></i>
                        <span class="nav-text">Mobil</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-page="rentals">
                        <i class="fas fa-users nav-icon"></i>
                        <span class="nav-text">Customer</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-page="rentals">
                        <i class="fas fa-calendar-check nav-icon"></i>
                        <span class="nav-text">Transaksi Sewa</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" data-page="history">
                        <i class="fas fa-history nav-icon"></i>
                        <span class="nav-text">Riwayat</span>
                    </a>
                </li>
            </ul>
        </div>

        <div class="nav-section">
            <div class="nav-title">SETTINGS</div>
            <ul class="nav-items">
                <li class="nav-item">
                    <a class="nav-link" data-page="profile">
                        <i class="fas fa-user-circle nav-icon"></i>
                        <span class="nav-text">Profil</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="logoutBtn" style="cursor:pointer;">
                        <i class="fas fa-sign-out-alt nav-icon"></i>
                        <span class="nav-text">Logout</span>
                    </a>
                    <form id="logoutForm" action="{{ route('logout') }}" method="POST" style="display:none;">
                        @csrf
                    </form>
                </li>
            </ul>
        </div>
    </div>
</div>
