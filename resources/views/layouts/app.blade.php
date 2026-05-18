<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard - Sistem Rental Mobil')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1E5F8E;
            --primary-light: #2C7CBE;
            --primary-lighter: #E6F3FF;
            --secondary: #F4A261;
            --secondary-light: #FFD4A8;
            --text-dark: #2D3748;
            --text-light: #718096;
            --text-lighter: #A0AEC0;
            --bg-light: #F7FAFC;
            --border: #E2E8F0;
            --white: #FFFFFF;
            --success: #38A169;
            --warning: #E53E3E;
            --sidebar-width: 260px;
            --sidebar-collapsed: 70px;
            --header-height: 70px;
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', 'Segoe UI', system-ui, sans-serif;
        }
        
        body {
            background-color: var(--bg-light);
            color: var(--text-dark);
            line-height: 1.6;
            display: flex;
            min-height: 100vh;
            overflow-x: hidden;
        }
        
        /* ==================== SIDEBAR STYLES ==================== */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--white);
            border-right: 1px solid var(--border);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 100;
            transition: var(--transition);
            display: flex;
            flex-direction: column;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.03);
        }
        
        .sidebar.collapsed {
            width: var(--sidebar-collapsed);
        }
        
        /* Sidebar Header */
        .sidebar-header {
            height: var(--header-height);
            display: flex;
            align-items: center;
            padding: 0 20px;
            border-bottom: 1px solid var(--border);
            background-color: var(--white);
        }
        
        .sidebar.collapsed .sidebar-header {
            justify-content: center;
            padding: 0;
        }
        
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        
        .sidebar.collapsed .brand-logo {
            justify-content: center;
        }
        
        .logo-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }
        
        .logo-text {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .logo-text span {
            color: var(--primary);
        }
        
        .sidebar.collapsed .logo-text {
            display: none;
        }
        
        /* User Profile */
        .user-profile {
            padding: 24px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .sidebar.collapsed .user-profile {
            padding: 20px 10px;
            justify-content: center;
        }
        
        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 12px;
            background: linear-gradient(135deg, var(--primary-light) 0%, var(--primary) 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 600;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .user-info {
            flex: 1;
            overflow: hidden;
        }
        
        .sidebar.collapsed .user-info {
            display: none;
        }
        
        .user-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 15px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .user-role {
            font-size: 13px;
            color: var(--text-light);
            margin-top: 2px;
        }
        
        /* Navigation */
        .sidebar-nav {
            flex: 1;
            overflow-y: auto;
            padding: 20px 0;
            scrollbar-width: thin;
            scrollbar-color: var(--border) transparent;
        }
        
        .sidebar-nav::-webkit-scrollbar {
            width: 4px;
        }
        
        .sidebar-nav::-webkit-scrollbar-track {
            background: transparent;
        }
        
        .sidebar-nav::-webkit-scrollbar-thumb {
            background-color: var(--border);
            border-radius: 10px;
        }
        
        .nav-section {
            margin-bottom: 24px;
        }
        
        .nav-title {
            font-size: 11px;
            font-weight: 600;
            color: var(--text-lighter);
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 0 20px 8px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .sidebar.collapsed .nav-title {
            display: none;
        }
        
        .nav-items {
            list-style: none;
        }
        
        .nav-item {
            margin-bottom: 4px;
        }
        
        .nav-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 20px;
            color: var(--text-light);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            border-left: 3px solid transparent;
            transition: var(--transition);
            position: relative;
            cursor: pointer;
        }
        
        .sidebar.collapsed .nav-link {
            padding: 12px;
            justify-content: center;
        }
        
        .nav-link:hover {
            background-color: var(--primary-lighter);
            color: var(--primary);
        }
        
        .nav-link.active {
            background-color: var(--primary-lighter);
            color: var(--primary);
            border-left-color: var(--primary);
        }
        
        .nav-icon {
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 16px;
            flex-shrink: 0;
        }
        
        .nav-text {
            flex: 1;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
        
        .sidebar.collapsed .nav-text {
            display: none;
        }
        
        /* Badge for notifications */
        .nav-badge {
            background-color: var(--secondary);
            color: white;
            font-size: 11px;
            font-weight: 600;
            padding: 2px 6px;
            border-radius: 10px;
            min-width: 20px;
            text-align: center;
        }
        
        .sidebar.collapsed .nav-badge {
            position: absolute;
            top: 8px;
            right: 8px;
        }
        
        /* Logout button specific styles */
        #logoutBtn .nav-icon {
            color: #E53E3E;
        }
        
        #logoutBtn:hover {
            background-color: #FFF5F5;
            color: #E53E3E;
        }
        
        #logoutBtn:hover .nav-icon {
            color: #E53E3E;
        }
        
        /* Toggle Button */
        .toggle-sidebar {
            position: absolute;
            top: 20px;
            right: -12px;
            width: 24px;
            height: 24px;
            background-color: var(--white);
            border: 1px solid var(--border);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            color: var(--text-light);
            font-size: 12px;
            z-index: 101;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            transition: var(--transition);
        }
        
        .toggle-sidebar:hover {
            background-color: var(--primary);
            color: white;
            border-color: var(--primary);
        }
        
        /* ==================== MAIN CONTENT STYLES ==================== */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            transition: var(--transition);
            min-height: 100vh;
        }
        
        .sidebar.collapsed ~ .main-content {
            margin-left: var(--sidebar-collapsed);
        }
        
        /* Header */
        .main-header {
            height: var(--header-height);
            background-color: var(--white);
            border-bottom: 1px solid var(--border);
            padding: 0 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 99;
        }
        
        .page-title {
            font-size: 22px;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .header-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }
        
        .search-box {
            position: relative;
        }
        
        .search-input {
            padding: 10px 16px 10px 40px;
            border: 1px solid var(--border);
            border-radius: 10px;
            font-size: 14px;
            width: 300px;
            background-color: var(--bg-light);
            transition: var(--transition);
        }
        
        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            width: 350px;
            background-color: var(--white);
        }
        
        .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
            font-size: 16px;
        }
        
        .notification-bell {
            position: relative;
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            color: var(--text-light);
            cursor: pointer;
            transition: var(--transition);
        }
        
        .notification-bell:hover {
            background-color: var(--bg-light);
            color: var(--primary);
        }
        
        .notification-count {
            position: absolute;
            top: 6px;
            right: 6px;
            background-color: var(--warning);
            color: white;
            font-size: 10px;
            font-weight: 600;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        /* Content Area */
        .content-wrapper {
            padding: 30px;
        }
        
        /* Dashboard Stats */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 24px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, var(--white) 0%, var(--bg-light) 100%);
            border-radius: 16px;
            padding: 20px;
            border: 1px solid var(--border);
            transition: var(--transition);
        }
        
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }
        
        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }
        
        .stat-icon {
            width: 48px;
            height: 48px;
            background-color: var(--primary-lighter);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 24px;
        }
        
        .stat-value {
            font-size: 32px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 8px;
        }
        
        .stat-label {
            font-size: 14px;
            color: var(--text-light);
        }
        
        /* Content Card */
        .content-card {
            background-color: var(--white);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03);
            border: 1px solid var(--border);
            transition: var(--transition);
        }
        
        .card-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-bottom: 12px;
            border-bottom: 2px solid var(--border);
        }
        
        /* Car Grid */
        .cars-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
            margin-top: 20px;
        }
        
        .car-card {
            background: var(--white);
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
            transition: var(--transition);
        }
        
        .car-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }
        
        .car-image {
            height: 180px;
            background: linear-gradient(135deg, var(--primary-light), var(--primary));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            position: relative;
        }
        
        .car-status {
            position: absolute;
            top: 12px;
            right: 12px;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-available {
            background-color: var(--success);
            color: white;
        }
        
        .status-rented {
            background-color: var(--warning);
            color: white;
        }
        
        .car-info {
            padding: 20px;
        }
        
        .car-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 8px;
        }
        
        .car-specs {
            display: flex;
            gap: 16px;
            margin-bottom: 16px;
            font-size: 13px;
            color: var(--text-light);
        }
        
        .car-specs span {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        
        .car-price {
            font-size: 24px;
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 16px;
        }
        
        .car-price small {
            font-size: 12px;
            font-weight: 400;
            color: var(--text-light);
        }
        
        .btn-rent {
            width: 100%;
            padding: 10px;
            background-color: var(--primary);
            color: white;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .btn-rent:hover {
            background-color: var(--primary-light);
        }
        
        .btn-rent:disabled {
            background-color: var(--text-lighter);
            cursor: not-allowed;
        }
        
        /* Table Styles */
        .rental-table {
            width: 100%;
            border-collapse: collapse;
        }
        
        .rental-table th,
        .rental-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid var(--border);
        }
        
        .rental-table th {
            font-weight: 600;
            color: var(--text-dark);
            background-color: var(--bg-light);
        }
        
        .status-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .status-active {
            background-color: #C6F6D5;
            color: #22543D;
        }
        
        .status-completed {
            background-color: #E2E8F0;
            color: #4A5568;
        }
        
        /* Modal Styles */
        .modal-overlay {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 1000;
            animation: fadeIn 0.3s ease-out;
        }
        
        .modal-content {
            background-color: var(--white);
            border-radius: 16px;
            width: 90%;
            max-width: 500px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            overflow: hidden;
            animation: slideUp 0.4s ease-out;
        }
        
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .modal-header {
            padding: 24px 24px 16px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 16px;
        }
        
        .modal-icon {
            width: 48px;
            height: 48px;
            background-color: var(--primary-lighter);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 22px;
        }
        
        .modal-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--text-dark);
        }
        
        .modal-body {
            padding: 24px;
        }
        
        .form-group {
            margin-bottom: 16px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 14px;
        }
        
        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 14px;
        }
        
        .form-group input:focus,
        .form-group select:focus {
            outline: none;
            border-color: var(--primary);
        }
        
        .modal-footer {
            padding: 16px 24px 24px;
            display: flex;
            gap: 12px;
            justify-content: flex-end;
            border-top: 1px solid var(--border);
        }
        
        .modal-btn {
            padding: 10px 20px;
            border-radius: 10px;
            border: none;
            font-weight: 600;
            font-size: 14px;
            cursor: pointer;
            transition: var(--transition);
        }
        
        .modal-btn-cancel {
            background-color: var(--bg-light);
            color: var(--text-light);
        }
        
        .modal-btn-cancel:hover {
            background-color: #E2E8F0;
        }
        
        .modal-btn-confirm {
            background-color: var(--primary);
            color: white;
        }
        
        .modal-btn-confirm:hover {
            background-color: var(--primary-light);
        }
        
        /* Toast Notification */
        .toast {
            position: fixed;
            top: 90px;
            right: 30px;
            background-color: var(--white);
            border-radius: 12px;
            padding: 16px;
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            gap: 16px;
            max-width: 350px;
            z-index: 1001;
            transform: translateX(400px);
            transition: transform 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
            border-left: 4px solid var(--primary);
        }
        
        .toast.show {
            transform: translateX(0);
        }
        
        .toast-icon {
            width: 36px;
            height: 36px;
            background-color: var(--primary-lighter);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 18px;
            flex-shrink: 0;
        }
        
        .toast-content {
            flex: 1;
        }
        
        .toast-title {
            font-weight: 600;
            color: var(--text-dark);
            margin-bottom: 4px;
            font-size: 15px;
        }
        
        .toast-message {
            font-size: 13px;
            color: var(--text-light);
            line-height: 1.4;
        }
        
        .toast-progress {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background-color: var(--primary);
            width: 100%;
            border-radius: 0 0 12px 12px;
            animation: progressBar 3s linear forwards;
        }
        
        @keyframes progressBar {
            from { width: 100%; }
            to { width: 0%; }
        }
        
        /* Responsiveness */
        @media (max-width: 1200px) {
            .sidebar {
                transform: translateX(-100%);
            }
            
            .sidebar.open {
                transform: translateX(0);
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .toggle-sidebar {
                right: 20px;
                top: 20px;
            }
        }
        
        @media (max-width: 768px) {
            .main-header {
                padding: 0 20px;
            }
            
            .content-wrapper {
                padding: 20px;
            }
            
            .search-input {
                width: 200px;
            }
            
            .search-input:focus {
                width: 250px;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
        
        @media (max-width: 576px) {
            .page-title {
                font-size: 18px;
            }
            
            .search-box {
                display: none;
            }
            
            .cars-grid {
                grid-template-columns: 1fr;
            }
        }
        
        /* Tabs */
        .tabs {
            display: flex;
            gap: 4px;
            border-bottom: 2px solid var(--border);
            margin-bottom: 24px;
        }
        
        .tab {
            padding: 10px 20px;
            background: none;
            border: none;
            font-weight: 500;
            color: var(--text-light);
            cursor: pointer;
            transition: var(--transition);
            position: relative;
        }
        
        .tab.active {
            color: var(--primary);
        }
        
        .tab.active::after {
            content: '';
            position: absolute;
            bottom: -2px;
            left: 0;
            right: 0;
            height: 2px;
            background-color: var(--primary);
        }
        
        .tab-content {
            display: none;
        }
        
        .tab-content.active {
            display: block;
            animation: fadeIn 0.3s ease-out;
        }
        
        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--text-light);
        }
        
        .empty-state i {
            font-size: 64px;
            margin-bottom: 16px;
            opacity: 0.5;
        }
    </style>
</head>
<body>
    <!-- Modal Logout -->
    <div class="modal-overlay" id="logoutModal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3 class="modal-title">Konfirmasi Logout</h3>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin keluar dari sistem?</p>
                <div style="background-color: #FFF5F5; padding: 12px; border-radius: 8px; margin-top: 16px; display: flex; align-items: center; gap: 8px; color: #C53030;">
                    <i class="fas fa-exclamation-circle"></i>
                    <small>Semua sesi akan berakhir</small>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" id="cancelLogout">Batal</button>
                <button class="modal-btn modal-btn-confirm" id="confirmLogout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </div>
        </div>
    </div>
    
    <!-- Rental Modal -->
    <div class="modal-overlay" id="rentalModal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-car"></i>
                </div>
                <h3 class="modal-title">Form Rental Mobil</h3>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label>Nama Penyewa</label>
                    <input type="text" id="customerName" placeholder="Masukkan nama lengkap">
                </div>
                <div class="form-group">
                    <label>Nomor Telepon</label>
                    <input type="tel" id="customerPhone" placeholder="Masukkan nomor telepon">
                </div>
                <div class="form-group">
                    <label>Tanggal Mulai Sewa</label>
                    <input type="date" id="startDate">
                </div>
                <div class="form-group">
                    <label>Tanggal Selesai Sewa</label>
                    <input type="date" id="endDate">
                </div>
                <div class="form-group">
                    <label>Metode Pembayaran</label>
                    <select id="paymentMethod">
                        <option value="tunai">Tunai</option>
                        <option value="transfer">Transfer Bank</option>
                        <option value="kartu_kredit">Kartu Kredit</option>
                    </select>
                </div>
                <div style="background-color: var(--primary-lighter); padding: 12px; border-radius: 8px; margin-top: 12px;">
                    <small style="color: var(--primary);">Total biaya akan dihitung berdasarkan durasi sewa</small>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" id="cancelRental">Batal</button>
                <button class="modal-btn modal-btn-confirm" id="confirmRental">
                    <i class="fas fa-check"></i> Sewa Sekarang
                </button>
            </div>
        </div>
    </div>
    
    <!-- Return Modal -->
    <div class="modal-overlay" id="returnModal" style="display: none;">
        <div class="modal-content">
            <div class="modal-header">
                <div class="modal-icon">
                    <i class="fas fa-undo-alt"></i>
                </div>
                <h3 class="modal-title">Konfirmasi Pengembalian</h3>
            </div>
            <div class="modal-body">
                <p>Apakah mobil ini sudah dikembalikan?</p>
                <div style="background-color: #C6F6D5; padding: 12px; border-radius: 8px; margin-top: 16px; display: flex; align-items: center; gap: 8px; color: #22543D;">
                    <i class="fas fa-check-circle"></i>
                    <small>Pastikan mobil dalam kondisi baik sebelum konfirmasi</small>
                </div>
            </div>
            <div class="modal-footer">
                <button class="modal-btn modal-btn-cancel" id="cancelReturn">Batal</button>
                <button class="modal-btn modal-btn-confirm" id="confirmReturn">
                    <i class="fas fa-check"></i> Ya, Kembalikan
                </button>
            </div>
        </div>
    </div>
    
    <!-- Toast Notification -->
    <div class="toast" id="toast">
        <div class="toast-icon">
            <i class="fas fa-check-circle"></i>
        </div>
        <div class="toast-content">
            <div class="toast-title">Notifikasi</div>
            <div class="toast-message"></div>
        </div>
        <div class="toast-progress"></div>
    </div>
    <!-- side bar -->
    @include('partials.sidebar');
    
    <!-- Main Content -->
    <main class="main-content">
        <header class="main-header">
            <div class="page-title">@yield('page-title', 'Dashboard Utama')</div>
            <div class="header-actions">
                <div class="search-box">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" class="search-input" placeholder="Cari mobil atau transaksi...">
                </div>
                <div class="notification-bell">
                    <i class="fas fa-bell"></i>
                    <span class="notification-count" id="notificationCount">0</span>
                </div>
            </div>
        </header>
        
        <div class="content-wrapper">
            @yield('content')
        </div>
    </main>

    <script>
        // Data Mobil
        const cars = [
            { id: 1, name: 'Toyota Avanza', type: 'MPV', year: 2022, price: 350000, status: 'available', image: '🚗' },
            { id: 2, name: 'Honda Brio', type: 'Hatchback', year: 2023, price: 250000, status: 'available', image: '🚙' },
            { id: 3, name: 'Mitsubishi Xpander', type: 'MPV', year: 2022, price: 400000, status: 'rented', image: '🚐' },
            { id: 4, name: 'Daihatsu Ayla', type: 'Hatchback', year: 2023, price: 200000, status: 'available', image: '🚗' },
            { id: 5, name: 'Toyota Innova', type: 'MPV', year: 2021, price: 500000, status: 'available', image: '🚙' },
            { id: 6, name: 'Honda HR-V', type: 'SUV', year: 2022, price: 600000, status: 'rented', image: '🚙' },
            { id: 7, name: 'Suzuki Ertiga', type: 'MPV', year: 2023, price: 380000, status: 'available', image: '🚐' },
            { id: 8, name: 'Wuling Almaz', type: 'SUV', year: 2022, price: 550000, status: 'available', image: '🚗' }
        ];
        
        // Data Transaksi
        let rentals = [
            { id: 1, carId: 3, carName: 'Mitsubishi Xpander', customer: 'Budi Santoso', phone: '081234567890', startDate: '2024-01-15', endDate: '2024-01-18', total: 1200000, status: 'active', paymentMethod: 'transfer' },
            { id: 2, carId: 6, carName: 'Honda HR-V', customer: 'Siti Aminah', phone: '087654321098', startDate: '2024-01-16', endDate: '2024-01-20', total: 2400000, status: 'active', paymentMethod: 'tunai' }
        ];
        
        let nextRentalId = 3;
        let selectedCarId = null;
        let selectedRentalId = null;
        
        // Helper Functions
        function formatRupiah(amount) {
            return 'Rp ' + amount.toLocaleString('id-ID');
        }
        
        function updateStats() {
            document.getElementById('totalCars').textContent = cars.length;
            document.getElementById('availableCars').textContent = cars.filter(c => c.status === 'available').length;
            document.getElementById('activeRentals').textContent = rentals.filter(r => r.status === 'active').length;
            document.getElementById('totalCustomers').textContent = [...new Set(rentals.map(r => r.customer))].length;
            document.getElementById('notificationCount').textContent = rentals.filter(r => r.status === 'active').length;
        }
        
        function renderFeaturedCars() {
            const featured = cars.slice(0, 4);
            const container = document.getElementById('featuredCars');
            container.innerHTML = featured.map(car => `
                <div class="car-card">
                    <div class="car-image">
                        <i class="fas ${car.image === '🚗' ? 'fa-car' : car.image === '🚙' ? 'fa-car-side' : 'fa-shuttle-van'}"></i>
                        <span class="car-status ${car.status === 'available' ? 'status-available' : 'status-rented'}">
                            ${car.status === 'available' ? 'Tersedia' : 'Disewa'}
                        </span>
                    </div>
                    <div class="car-info">
                        <div class="car-name">${car.name}</div>
                        <div class="car-specs">
                            <span><i class="fas fa-calendar"></i> ${car.year}</span>
                            <span><i class="fas fa-cog"></i> ${car.type}</span>
                        </div>
                        <div class="car-price">${formatRupiah(car.price)}<small>/hari</small></div>
                        <button class="btn-rent" onclick="openRentalModal(${car.id})" ${car.status !== 'available' ? 'disabled' : ''}>
                            ${car.status === 'available' ? 'Sewa Sekarang' : 'Tidak Tersedia'}
                        </button>
                    </div>
                </div>
            `).join('');
        }
        
        function renderAllCars() {
            const container = document.getElementById('allCars');
            container.innerHTML = cars.map(car => `
                <div class="car-card">
                    <div class="car-image">
                        <i class="fas ${car.image === '🚗' ? 'fa-car' : car.image === '🚙' ? 'fa-car-side' : 'fa-shuttle-van'}"></i>
                        <span class="car-status ${car.status === 'available' ? 'status-available' : 'status-rented'}">
                            ${car.status === 'available' ? 'Tersedia' : 'Disewa'}
                        </span>
                    </div>
                    <div class="car-info">
                        <div class="car-name">${car.name}</div>
                        <div class="car-specs">
                            <span><i class="fas fa-calendar"></i> ${car.year}</span>
                            <span><i class="fas fa-cog"></i> ${car.type}</span>
                        </div>
                        <div class="car-price">${formatRupiah(car.price)}<small>/hari</small></div>
                        <button class="btn-rent" onclick="openRentalModal(${car.id})" ${car.status !== 'available' ? 'disabled' : ''}>
                            ${car.status === 'available' ? 'Sewa Sekarang' : 'Tidak Tersedia'}
                        </button>
                    </div>
                </div>
            `).join('');
        }
        
        function renderActiveRentals() {
            const activeRentals = rentals.filter(r => r.status === 'active');
            const container = document.getElementById('activeRentalsList');
            
            if (activeRentals.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-calendar-check"></i>
                        <p>Tidak ada transaksi sewa aktif</p>
                    </div>
                `;
                return;
            }
            
            container.innerHTML = `
                <table class="rental-table">
                    <thead>
                        <tr><th>Mobil</th><th>Penyewa</th><th>No. Telepon</th><th>Tanggal Sewa</th><th>Total</th><th>Status</th><th>Aksi</th></tr>
                    </thead>
                    <tbody>
                        ${activeRentals.map(rental => `
                            <tr>
                                <td>${rental.carName}</td>
                                <td>${rental.customer}</td>
                                <td>${rental.phone}</td>
                                <td>${rental.startDate} s/d ${rental.endDate}</td>
                                <td>${formatRupiah(rental.total)}</td>
                                <td><span class="status-badge status-active">Aktif</span></td>
                                <td><button class="btn-rent" style="width: auto; padding: 6px 12px; font-size: 12px;" onclick="openReturnModal(${rental.id})">Kembalikan</button></td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }
        
        function renderHistory() {
            const completedRentals = rentals.filter(r => r.status === 'completed');
            const container = document.getElementById('historyList');
            
            if (completedRentals.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <i class="fas fa-history"></i>
                        <p>Belum ada riwayat penyewaan</p>
                    </div>
                `;
                return;
            }
            
            container.innerHTML = `
                <table class="rental-table">
                    <thead>
                        <tr><th>Mobil</th><th>Penyewa</th><th>No. Telepon</th><th>Tanggal Sewa</th><th>Total</th><th>Status</th></tr>
                    </thead>
                    <tbody>
                        ${completedRentals.map(rental => `
                            <tr>
                                <td>${rental.carName}</td>
                                <td>${rental.customer}</td>
                                <td>${rental.phone}</td>
                                <td>${rental.startDate} s/d ${rental.endDate}</td>
                                <td>${formatRupiah(rental.total)}</td>
                                <td><span class="status-badge status-completed">Selesai</span></td>
                            </tr>
                        `).join('')}
                    </tbody>
                </table>
            `;
        }
        
        function openRentalModal(carId) {
            selectedCarId = carId;
            document.getElementById('rentalModal').style.display = 'flex';
            document.getElementById('customerName').value = '';
            document.getElementById('customerPhone').value = '';
            document.getElementById('startDate').value = '';
            document.getElementById('endDate').value = '';
            document.getElementById('paymentMethod').value = 'tunai';
        }
        
        function openReturnModal(rentalId) {
            selectedRentalId = rentalId;
            document.getElementById('returnModal').style.display = 'flex';
        }
        
        function showToast(title, message, isError = false) {
            const toast = document.getElementById('toast');
            const toastTitle = toast.querySelector('.toast-title');
            const toastMessage = toast.querySelector('.toast-message');
            const toastIcon = toast.querySelector('.toast-icon i');
            
            toastTitle.textContent = title;
            toastMessage.textContent = message;
            
            if (isError) {
                toastIcon.className = 'fas fa-exclamation-circle';
                toast.style.borderLeftColor = '#E53E3E';
                toast.querySelector('.toast-icon').style.backgroundColor = '#FFF5F5';
                toast.querySelector('.toast-icon').style.color = '#E53E3E';
            } else {
                toastIcon.className = 'fas fa-check-circle';
                toast.style.borderLeftColor = '#1E5F8E';
                toast.querySelector('.toast-icon').style.backgroundColor = '#E6F3FF';
                toast.querySelector('.toast-icon').style.color = '#1E5F8E';
            }
            
            toast.classList.add('show');
            setTimeout(() => {
                toast.classList.remove('show');
            }, 3000);
        }
        
        function processRental() {
            const customerName = document.getElementById('customerName').value.trim();
            const customerPhone = document.getElementById('customerPhone').value.trim();
            const startDate = document.getElementById('startDate').value;
            const endDate = document.getElementById('endDate').value;
            const paymentMethod = document.getElementById('paymentMethod').value;
            
            if (!customerName || !customerPhone || !startDate || !endDate) {
                showToast('Error', 'Harap isi semua data dengan lengkap!', true);
                return;
            }
            
            const start = new Date(startDate);
            const end = new Date(endDate);
            const diffTime = Math.abs(end - start);
            const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24)) + 1;
            
            if (diffDays <= 0) {
                showToast('Error', 'Tanggal selesai harus setelah tanggal mulai!', true);
                return;
            }
            
            const car = cars.find(c => c.id === selectedCarId);
            if (!car || car.status !== 'available') {
                showToast('Error', 'Mobil tidak tersedia!', true);
                return;
            }
            
            const total = car.price * diffDays;
            
            const newRental = {
                id: nextRentalId++,
                carId: car.id,
                carName: car.name,
                customer: customerName,
                phone: customerPhone,
                startDate: startDate,
                endDate: endDate,
                total: total,
                status: 'active',
                paymentMethod: paymentMethod
            };
            
            rentals.push(newRental);
            car.status = 'rented';
            
            updateStats();
            renderAllCars();
            renderActiveRentals();
            renderFeaturedCars();
            
            document.getElementById('rentalModal').style.display = 'none';
            showToast('Berhasil', `Mobil ${car.name} berhasil disewa! Total: ${formatRupiah(total)}`);
        }
        
        function processReturn() {
            const rental = rentals.find(r => r.id === selectedRentalId);
            if (rental) {
                rental.status = 'completed';
                const car = cars.find(c => c.id === rental.carId);
                if (car) {
                    car.status = 'available';
                }
                
                updateStats();
                renderAllCars();
                renderActiveRentals();
                renderHistory();
                renderFeaturedCars();
                
                document.getElementById('returnModal').style.display = 'none';
                showToast('Berhasil', `Mobil ${rental.carName} telah dikembalikan. Terima kasih!`);
            }
        }
        
        // Page Navigation
        function showPage(pageId) {
            document.querySelectorAll('.page-content').forEach(page => {
                page.classList.remove('active');
            });
            document.getElementById(pageId + 'Page').classList.add('active');
            
            const titles = {
                dashboard: 'Dashboard',
                cars: 'Daftar Mobil',
                rentals: 'Transaksi Sewa Aktif',
                history: 'Riwayat Penyewaan',
                profile: 'Profil Admin'
            };
            document.getElementById('mainPageTitle').textContent = titles[pageId] || 'Dashboard';
            
            document.querySelectorAll('.nav-link').forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('data-page') === pageId) {
                    link.classList.add('active');
                }
            });
            
            if (pageId === 'dashboard') renderFeaturedCars();
            if (pageId === 'cars') renderAllCars();
            if (pageId === 'rentals') renderActiveRentals();
            if (pageId === 'history') renderHistory();
        }
        
        // Search functionality
        function setupSearch() {
            const searchInput = document.querySelector('.search-input');
            searchInput.addEventListener('input', function(e) {
                const searchTerm = e.target.value.toLowerCase();
                const activePage = document.querySelector('.page-content.active').id;
                
                if (activePage === 'carsPage') {
                    const filteredCars = cars.filter(car => 
                        car.name.toLowerCase().includes(searchTerm) || 
                        car.type.toLowerCase().includes(searchTerm)
                    );
                    const container = document.getElementById('allCars');
                    container.innerHTML = filteredCars.map(car => `
                        <div class="car-card">
                            <div class="car-image">
                                <i class="fas ${car.image === '🚗' ? 'fa-car' : car.image === '🚙' ? 'fa-car-side' : 'fa-shuttle-van'}"></i>
                                <span class="car-status ${car.status === 'available' ? 'status-available' : 'status-rented'}">
                                    ${car.status === 'available' ? 'Tersedia' : 'Disewa'}
                                </span>
                            </div>
                            <div class="car-info">
                                <div class="car-name">${car.name}</div>
                                <div class="car-specs">
                                    <span><i class="fas fa-calendar"></i> ${car.year}</span>
                                    <span><i class="fas fa-cog"></i> ${car.type}</span>
                                </div>
                                <div class="car-price">${formatRupiah(car.price)}<small>/hari</small></div>
                                <button class="btn-rent" onclick="openRentalModal(${car.id})" ${car.status !== 'available' ? 'disabled' : ''}>
                                    ${car.status === 'available' ? 'Sewa Sekarang' : 'Tidak Tersedia'}
                                </button>
                            </div>
                        </div>
                    `).join('');
                }
            });
        }
        
        // Event Listeners
        document.addEventListener('DOMContentLoaded', function() {
            updateStats();
            renderFeaturedCars();
            renderAllCars();
            renderActiveRentals();
            renderHistory();
            setupSearch();
            
            // Sidebar toggle
            const sidebar = document.getElementById('sidebar');
            const toggleSidebar = document.getElementById('toggleSidebar');
            const toggleIcon = toggleSidebar.querySelector('i');
            
            toggleSidebar.addEventListener('click', function() {
                sidebar.classList.toggle('collapsed');
                if (sidebar.classList.contains('collapsed')) {
                    toggleIcon.className = 'fas fa-chevron-right';
                } else {
                    toggleIcon.className = 'fas fa-chevron-left';
                }
            });
            
            // Navigation
            document.querySelectorAll('.nav-link[data-page]').forEach(link => {
                link.addEventListener('click', function(e) {
                    e.preventDefault();
                    showPage(this.getAttribute('data-page'));
                });
            });
            
            // Modal controls
            document.getElementById('cancelRental').addEventListener('click', () => {
                document.getElementById('rentalModal').style.display = 'none';
            });
            document.getElementById('confirmRental').addEventListener('click', processRental);
            
            document.getElementById('cancelReturn').addEventListener('click', () => {
                document.getElementById('returnModal').style.display = 'none';
            });
            document.getElementById('confirmReturn').addEventListener('click', processReturn);
            
            // Logout
            const logoutBtn = document.getElementById('logoutBtn');
            const logoutModal = document.getElementById('logoutModal');
            
            logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                logoutModal.style.display = 'flex';
            });
            
            document.getElementById('cancelLogout').addEventListener('click', () => {
                logoutModal.style.display = 'none';
            });
            document.getElementById('confirmLogout').addEventListener('click', () => {
                showToast('Logout', 'Anda telah keluar dari sistem');
                setTimeout(() => {
                    logoutModal.style.display = 'none';
                }, 1500);
            });
            
            // Close modals on outside click
            window.addEventListener('click', (e) => {
                if (e.target.classList.contains('modal-overlay')) {
                    e.target.style.display = 'none';
                }
            });
            
            // Notification bell
            document.querySelector('.notification-bell').addEventListener('click', () => {
                showPage('rentals');
            });
        });
    </script>
</body>
</html>