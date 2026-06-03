<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Taspen KC Palembang</title>
    <link rel="stylesheet" href="{{ asset('css/auth.css?v=' . time()) }}">
</head>
<body>
    <div class="login-wrapper">
        <div class="login-box">
            <div class="login-header" style="margin-bottom: 40px;">
                <img src="{{ asset('img/logo_taspen.png') }}" alt="Logo Taspen" style="height: 120px; width: auto; margin-bottom: 25px; filter: drop-shadow(0 4px 15px rgba(0,0,0,0.1));">
                <p style="font-weight: 700; color: var(--taspen-blue); letter-spacing: 1.5px; font-size: 14px;">KANTOR CABANG PALEMBANG</p>
                <h2 style="font-weight: 800; letter-spacing: -1px; font-size: 26px; line-height: 1.2;">Sistem Pengelolaan<br>Tamu & Agenda Kegiatan</h2>
            </div>
            @if($errors->any())
                <div class="alert-error">
                    {{ $errors->first() }}
                </div>
            @endif
            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Email</label>
                    <input type="email" name="email" placeholder="Masukkan email" value="{{ old('email') }}" required>
                </div>
                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="Masukkan password" required>
                </div>
                <button type="submit" class="btn-login">Masuk</button>
            </form>
        </div>
    </div>
</body>
</html>