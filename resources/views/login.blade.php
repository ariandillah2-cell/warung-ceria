<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Kasir</title>

    <link rel="stylesheet" href="{{ asset('css/global.css') }}">

    <style>
        body {
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            font-family: 'Poppins', sans-serif;
        }

        .login-container {
            background: #fff;
            width: 420px;
            padding: 40px 35px;
            border-radius: 18px;
            box-shadow: 0 12px 35px rgba(0,0,0,0.15);
            animation: fadeIn 0.6s ease;
            text-align: center;
        }

        .logo {
            width: 90px;
            height: 90px;
            object-fit: contain;
            margin-bottom: 20px;
        }

        .login-title {
            font-size: 26px;
            font-weight: 700;
            color: #333;
            margin-bottom: 5px;
        }

        .login-sub {
            font-size: 14px;
            color: #777;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
            text-align: left;
        }

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            color: #444;
        }

        .form-input {
            width: 100%;
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-size: 15px;
            margin-top: 5px;
            outline: none;
            transition: 0.2s;
        }

        .form-input:focus {
            border-color: #4a90e2;
            box-shadow: 0 0 4px rgba(74,144,226,0.5);
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: #4a90e2;
            border: none;
            color: white;
            font-size: 17px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: 0.25s;
        }

        .btn-login:hover {
            background: #3d7fcb;
        }

        .error-message {
            background: #ffeded;
            padding: 10px;
            border-left: 4px solid #e74c3c;
            color: #c0392b;
            border-radius: 8px;
            margin-bottom: 15px;
            font-size: 14px;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>

<body>

    <div class="login-container">

        {{-- LOGO --}}
        <img src="{{ asset('images/852b22ca-9b2b-4031-9aba-304aece35288.webp') }}" alt="Logo" class="logo">

        <div class="login-title">Warung Ceria</div>
        <div class="login-sub">Masukkan email & password Anda</div>

        {{-- Pesan error --}}
        @if (session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-input" placeholder="Masukkan email..." required>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-input" placeholder="Masukkan password..." required>
            </div>

            <button type="submit" class="btn-login">Login</button>
        </form>
    </div>

</body>
</html>
