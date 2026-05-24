<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard User - Sistem Rental Mobil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1E5F8E;
            --primary-light: #2C7CBE;
            --primary-lighter: #E6F3FF;
            --secondary: #F4A261;
            --text-dark: #2D3748;
            --text-light: #718096;
            --bg-light: #F7FAFC;
            --border: #E2E8F0;
            --white: #FFFFFF;
            --sidebar-width: 260px;
            --header-height: 70px;
            --transition: all 0.3s ease;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg-light); color: var(--text-dark); display: flex; min-height: 100vh; }
        
        .sidebar {
            width: var(--sidebar-width); background-color: var(--white); border-right: 1px solid var(--border);
            height: 100vh; position: fixed; left: 0; top: 0; display: flex; flex-direction: column;
        }
        .sidebar-header {
            height: var(--header-height); display: flex; align-items: center; padding: 0 20px;
            border-bottom: 1px solid var(--border);
        }
        .brand-logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo-icon { width: 36px; height: 36px; background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); border-radius: 10px; display: flex; align-items: center; justify-content: center; color: white; }
        .logo-text { font-size: 18px; font-weight: 700; color: var(--text-dark); }
        .logo-text span { color: var(--primary); }
        
        .user-profile { padding: 24px 20px; border-bottom: 1px solid var(--border); display: flex; align-items: center; gap: 12px; }
        .avatar { width: 42px; height: 42px; border-radius: 12px; background: linear-gradient(135deg, var(--secondary) 0%, #E76F51 100%); display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; }
        .user-name { font-weight: 600; font-size: 15px; }
        .user-role { font-size: 13px; color: var(--secondary); font-weight: 600; }
        
        .sidebar-nav { padding: 20px 0; flex: 1; }
        .nav-item { list-style: none; }
        .nav-link { display: flex; align-items: center; gap: 12px; padding: 12px 20px; color: var(--text-light); text-decoration: none; font-size: 14px; font-weight: 500; transition: var(--transition); border-left: 3px solid transparent; }
        .nav-link:hover, .nav-link.active { background-color: var(--primary-lighter); color: var(--primary); border-left-color: var(--primary); }
        .nav-icon { width: 20px; text-align: center; }
        
        .logout-btn { color: #E53E3E; margin-top: auto; }
        .logout-btn:hover { background-color: #FFF5F5; color: #E53E3E; border-left-color: #E53E3E; }

        .main-content { flex: 1; margin-left: var(--sidebar-width); }
        .main-header { height: var(--header-height); background-color: var(--white); border-bottom: 1px solid var(--border); padding: 0 30px; display: flex; align-items: center; justify-content: space-between; }
        .page-title { font-size: 22px; font-weight: 700; }
        
        .content-wrapper { padding: 30px; }
        
        .welcome-card { background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%); border-radius: 16px; padding: 30px; color: white; margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; }
        .welcome-text h2 { font-size: 28px; margin-bottom: 8px; }
        .welcome-text p { opacity: 0.9; }
        
        .content-card { background-color: var(--white); border-radius: 16px; padding: 24px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.03); border: 1px solid var(--border); }
        .card-title { font-size: 18px; font-weight: 600; margin-bottom: 20px; padding-bottom: 12px; border-bottom: 2px solid var(--border); }
        
        .cars-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 24px; }
        .car-card { border: 1px solid var(--border); border-radius: 12px; overflow: hidden; transition: var(--transition); }
        .car-card:hover { transform: translateY(-4px); box-shadow: 0 10px 20px rgba(0,0,0,0.08); }
        .car-image { height: 160px; background: var(--primary-lighter); display: flex; align-items: center; justify-content: center; font-size: 48px; color: var(--primary); }
        .car-info { padding: 20px; }
        .car-name { font-weight: 700; font-size: 18px; margin-bottom: 8px; }
        .car-price { color: var(--primary); font-weight: 700; font-size: 20px; margin-bottom: 16px; }
        .btn-rent { width: 100%; padding: 10px; background-color: var(--primary); color: white; border: none; border-radius: 8px; font-weight: 600; cursor: pointer; transition: var(--transition); }
        .btn-rent:hover { background-color: var(--primary-light); }
    </style>
</head>
<body>
    <div class="sidebar">
        <div class="sidebar-header">
            <a href="#" class="brand-logo">
                <div class="logo-icon"><i class="fas fa-car"></i></div>
                <div class="logo-text">Rent<span>Car</span></div>
            </a>
        </div>
        
        <div class="user-profile">
            <div class="avatar">{{ substr(auth()->user()->name ?? 'User', 0, 1) }}</div>
            <div class="user-info">
                <div class="user-name">{{ auth()->user()->name ?? 'User Customer' }}</div>
                <div class="user-role">
                    <i class="fas fa-circle" style="font-size: 8px; margin-right: 4px; color: var(--success);"></i>
                    Status: {{ ucfirst(auth()->user()->role ?? 'Customer') }}
                </div>
            </div>
        </div>
        
        <ul class="sidebar-nav">
            <li class="nav-item">
                <a href="#" class="nav-link active">
                    <i class="fas fa-home nav-icon"></i> Beranda
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-car nav-icon"></i> Kendaraan
                </a>
            </li>
            <li class="nav-item">
                <a href="#" class="nav-link">
                    <i class="fas fa-history nav-icon"></i> Riwayat Sewa
                </a>
            </li>
            
            <li class="nav-item" style="margin-top: 20px; border-top: 1px solid var(--border); padding-top: 10px;">
                <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="nav-link logout-btn" style="width: 100%; background:none; border:none; text-align:left; cursor:pointer; font-size: 14px;">
                        <i class="fas fa-sign-out-alt nav-icon"></i> Logout
                    </button>
                </form>
            </li>
        </ul>
    </div>

    <main class="main-content">
        <header class="main-header">
            <div class="page-title">Dashboard Customer</div>
        </header>
        
        <div class="content-wrapper">
            <div class="welcome-card">
                <div class="welcome-text">
                    <h2>Selamat Datang, {{ auth()->user()->name ?? 'Customer' }}!</h2>
                    <p>Temukan kendaraan impian untuk perjalanan Anda hari ini.</p>
                </div>
                <i class="fas fa-car-side" style="font-size: 80px; opacity: 0.5;"></i>
            </div>
            
            <div class="content-card">
                <div class="card-title">Katalog Kendaraan Tersedia</div>
                <div class="cars-grid">
                    <div class="car-card">
                        <div class="car-image"><i class="fas fa-car"></i></div>
                        <div class="car-info">
                            <div class="car-name">Toyota Avanza</div>
                            <div class="car-price">Rp 350.000 <span style="font-size: 12px; font-weight: 400; color: var(--text-light);">/ hari</span></div>
                            <button class="btn-rent">Pesan Sekarang</button>
                        </div>
                    </div>
                    <div class="car-card">
                        <div class="car-image"><i class="fas fa-car-side"></i></div>
                        <div class="car-info">
                            <div class="car-name">Honda Brio</div>
                            <div class="car-price">Rp 250.000 <span style="font-size: 12px; font-weight: 400; color: var(--text-light);">/ hari</span></div>
                            <button class="btn-rent">Pesan Sekarang</button>
                        </div>
                    </div>
                    <div class="car-card">
                        <div class="car-image"><i class="fas fa-shuttle-van"></i></div>
                        <div class="car-info">
                            <div class="car-name">Mitsubishi Xpander</div>
                            <div class="car-price">Rp 400.000 <span style="font-size: 12px; font-weight: 400; color: var(--text-light);">/ hari</span></div>
                            <button class="btn-rent">Pesan Sekarang</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
