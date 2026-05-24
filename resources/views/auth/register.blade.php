<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - Sistem Rental Mobil</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1E5F8E;
            --primary-light: #2C7CBE;
            --text-dark: #2D3748;
            --text-light: #718096;
            --bg-light: #F7FAFC;
            --border: #E2E8F0;
            --white: #FFFFFF;
        }
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body {
            background-color: var(--bg-light);
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 30px 16px;
        }
        .register-container {
            background: var(--white);
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
            width: 100%;
            max-width: 480px;
            border: 1px solid var(--border);
        }
        .logo-section { text-align: center; margin-bottom: 28px; }
        .logo-icon {
            width: 60px; height: 60px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-light) 100%);
            border-radius: 16px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 28px; margin: 0 auto 16px;
        }
        .logo-text { font-size: 24px; font-weight: 700; color: var(--text-dark); }
        .logo-text span { color: var(--primary); }
        .subtitle { font-size: 14px; color: var(--text-light); margin-top: 6px; }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        .form-group { margin-bottom: 16px; }
        .form-group label {
            display: block; margin-bottom: 6px;
            font-weight: 500; font-size: 13px; color: var(--text-dark);
        }
        .form-control {
            width: 100%; padding: 11px 14px;
            border: 1px solid var(--border);
            border-radius: 8px; font-size: 14px;
            transition: all 0.3s;
        }
        .form-control:focus {
            outline: none; border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(30, 95, 142, 0.1);
        }
        textarea.form-control { min-height: 70px; resize: vertical; font-family: inherit; }
        .btn-register {
            width: 100%; padding: 12px;
            background-color: var(--primary); color: white;
            border: none; border-radius: 8px;
            font-size: 16px; font-weight: 600;
            cursor: pointer; transition: background-color 0.3s;
            margin-top: 8px;
        }
        .btn-register:hover { background-color: var(--primary-light); }
        .alert {
            padding: 12px;
            background-color: #FFF5F5; color: #C53030;
            border-radius: 8px; margin-bottom: 18px;
            font-size: 13px; border: 1px solid #FEB2B2;
        }
        .alert ul { margin-left: 18px; }
        .login-link {
            text-align: center;
            margin-top: 18px;
            font-size: 14px;
            color: var(--text-light);
        }
        .login-link a {
            color: var(--primary);
            font-weight: 600;
            text-decoration: none;
        }
        .login-link a:hover { text-decoration: underline; }
        @media (max-width: 480px) {
            .form-row { grid-template-columns: 1fr; }
            .register-container { padding: 28px 22px; }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <div class="logo-section">
            <div class="logo-icon"><i class="fas fa-user-plus"></i></div>
            <div class="logo-text">Rent<span>Car</span></div>
            <div class="subtitle">Buat akun baru sebagai customer</div>
        </div>

        @if($errors->any())
            <div class="alert">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="name" class="form-control" value="{{ old('name') }}" required autofocus placeholder="Masukkan nama lengkap">
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required placeholder="contoh@email.com">
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" required placeholder="Minimal 6 karakter">
                </div>
                <div class="form-group">
                    <label>Konfirmasi Password</label>
                    <input type="password" name="password_confirmation" class="form-control" required placeholder="Ulangi password">
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label>No. Telepon</label>
                    <input type="text" name="nohp" class="form-control" value="{{ old('nohp') }}" required placeholder="08xxxxxxxxxx">
                </div>
                <div class="form-group">
                    <label>No. Identitas (KTP/SIM)</label>
                    <input type="text" name="no_identitas" class="form-control" value="{{ old('no_identitas') }}" required placeholder="Nomor KTP/SIM">
                </div>
            </div>

            <div class="form-group">
                <label>Alamat</label>
                <textarea name="alamat" class="form-control" required placeholder="Alamat lengkap">{{ old('alamat') }}</textarea>
            </div>

            <button type="submit" class="btn-register">
                <i class="fas fa-user-plus" style="margin-right: 6px;"></i> Daftar Sekarang
            </button>
        </form>

        <div class="login-link">
            Sudah punya akun? <a href="{{ route('login') }}">Login di sini</a>
        </div>
    </div>
</body>
</html>
