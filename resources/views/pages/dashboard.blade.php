@extends('layouts.app')

@section('title', 'Dashboard - Sistem Rental Mobil')

@section('page-title', 'Dashboard')

@section('content')
<div class="content-wrapper">
    <!-- Dashboard Page -->
    <div id="dashboardPage" class="page-content active">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-car"></i>
                    </div>
                </div>
                <div class="stat-value" id="totalCars">0</div>
                <div class="stat-label">Total Mobil</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-check-circle"></i>
                    </div>
                </div>
                <div class="stat-value" id="availableCars">0</div>
                <div class="stat-label">Mobil Tersedia</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                </div>
                <div class="stat-value" id="activeRentals">0</div>
                <div class="stat-label">Sewa Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-header">
                    <div class="stat-icon">
                        <i class="fas fa-users"></i>
                    </div>
                </div>
                <div class="stat-value" id="totalCustomers">0</div>
                <div class="stat-label">Total Pelanggan</div>
            </div>
        </div>
        
        <div class="content-card">
            <div class="card-title">
                <span><i class="fas fa-car" style="margin-right: 8px; color: var(--primary);"></i> Mobil Populer</span>
                <a href="#" style="color: var(--primary); text-decoration: none; font-size: 14px;" data-page="cars">Lihat Semua <i class="fas fa-arrow-right"></i></a>
            </div>
            <div class="cars-grid" id="featuredCars"></div>
        </div>
    </div>
    
    <!-- Cars Page -->
    <div id="carsPage" class="page-content">
        <div class="content-card">
            <div class="card-title">
                <span><i class="fas fa-car" style="margin-right: 8px; color: var(--primary);"></i> Daftar Mobil Rental</span>
            </div>
            <div class="cars-grid" id="allCars"></div>
        </div>
    </div>
    
    <!-- Rentals Page -->
    <div id="rentalsPage" class="page-content">
        <div class="content-card">
            <div class="card-title">
                <span><i class="fas fa-calendar-check" style="margin-right: 8px; color: var(--primary);"></i> Transaksi Sewa Aktif</span>
            </div>
            <div id="activeRentalsList"></div>
        </div>
    </div>
    
    <!-- History Page -->
    <div id="historyPage" class="page-content">
        <div class="content-card">
            <div class="card-title">
                <span><i class="fas fa-history" style="margin-right: 8px; color: var(--primary);"></i> Riwayat Penyewaan</span>
            </div>
            <div id="historyList"></div>
        </div>
    </div>
    
    <!-- Profile Page -->
    <div id="profilePage" class="page-content">
        <div class="content-card">
            <div class="card-title">
                <span><i class="fas fa-user-circle" style="margin-right: 8px; color: var(--primary);"></i> Profil Admin</span>
            </div>
            <div style="text-align: center; padding: 20px;">
                <div class="avatar" style="width: 80px; height: 80px; font-size: 32px; margin: 0 auto 20px;">
                    <i class="fas fa-user"></i>
                </div>
                <h3>Admin Rental</h3>
                <p style="color: var(--text-light);">Administrator Sistem</p>
                <div style="margin-top: 20px; text-align: left;">
                    <div style="padding: 12px; border-bottom: 1px solid var(--border);">
                        <strong>Email:</strong> admin@rentcar.com
                    </div>
                    <div style="padding: 12px; border-bottom: 1px solid var(--border);">
                        <strong>No. Telepon:</strong> +62 812 3456 7890
                    </div>
                    <div style="padding: 12px;">
                        <strong>Bergabung Sejak:</strong> 1 Januari 2024
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Script tambahan untuk dashboard jika diperlukan
    document.addEventListener('DOMContentLoaded', function() {
        console.log('Dashboard page loaded');
    });
</script>
@endpush