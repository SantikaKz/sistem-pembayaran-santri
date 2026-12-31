
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Pembayaran Santri</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: Arial, sans-serif;
            background: #f8f5f5;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 20px;
        }

        .login-card {
            width: 100%;
            max-width: 410px;
            background: white;
            padding: 38px;
            border-radius: 12px;
            border: 1px solid #eee5e6;
            box-shadow: 0 5px 20px rgba(80, 20, 30, 0.07);
        }

        .logo {
            text-align: center;
            margin-bottom: 22px;
        }

        .logo img {
            width: 85px;
            height: 85px;
            object-fit: contain;
        }

        h1 {
            text-align: center;
            color: #8b2635;
            font-size: 24px;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #333;
        }

        input {
            width: 100%;
            padding: 13px;
            border: 1px solid #ddd;
            border-radius: 7px;
            font-size: 14px;
            margin-bottom: 18px;
        }

        input:focus {
            outline: none;
            border-color: #8b2635;
        }

        .login-button {
            width: 100%;
            padding: 14px;
            background: #8b2635;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-button:hover {
            background: #6f1d2a;
        }

        .error {
            color: #a32626;
            background: #fff0f0;
            padding: 11px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .footer {
            text-align: center;
            margin-top: 25px;
            color: #888;
            font-size: 12px;
        }
        .register-link {
    text-align: center;
    margin-top: 20px;
    font-size: 14px;
    color: #666;
}

.register-link a {
    color: #8B2635;
    font-weight: bold;
    text-decoration: none;
}

.register-link a:hover {
    text-decoration: underline;
}
    </style>
</head>

<body>

<div class="login-card">

    <div class="logo">
        <img src="{{ asset('assets/logopondok.png') }}"
             alt="Logo Pondok">
    </div>

    <h1>Pembayaran Santri</h1>

    <p class="subtitle">
        Pondok Pesantren Ilmu Al-Qur'an
        Raudlatul Jannah
    </p>

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('login.process') }}" method="POST">
        @csrf

        <label for="username">Username</label>
        <input
            type="text"
            id="username"
            name="username"
            placeholder="Masukkan username"
            value="{{ old('username') }}"
            required
        >

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            placeholder="Masukkan password"
            required
        >

        <button type="submit" class="login-button">
            Login
        </button>
        <div class="register-link">
    Belum punya akun?
    <a href="{{ route('register') }}">Daftar di sini</a>
</div>
    </form>

    <div class="footer">
        Sistem Informasi Pembayaran Santri
    </div>

</div>

</body>
</html>
