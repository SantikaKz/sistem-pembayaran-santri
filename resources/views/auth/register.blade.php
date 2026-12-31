
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Wali Santri</title>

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

        .register-card {
            width: 100%;
            max-width: 430px;
            background: white;
            padding: 35px;
            border-radius: 12px;
            border: 1px solid #eee5e6;
            box-shadow: 0 5px 20px rgba(80, 20, 30, 0.07);
        }

        h2 {
            text-align: center;
            color: #8b2635;
            margin-bottom: 8px;
        }

        .subtitle {
            text-align: center;
            color: #777;
            font-size: 14px;
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 8px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 7px;
            margin-bottom: 17px;
            font-size: 14px;
        }

        input:focus {
            outline: none;
            border-color: #8b2635;
        }

        button {
            width: 100%;
            padding: 13px;
            background: #8b2635;
            color: white;
            border: none;
            border-radius: 7px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
        }

        .login-link {
            text-align: center;
            margin-top: 20px;
            font-size: 13px;
            color: #777;
        }

        .login-link a {
            color: #8b2635;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="register-card">

        <h2>Daftar Akun</h2>

        <p class="subtitle">
            Wali Santri PPIQ Raudlatul Jannah
        </p>

        <form action="{{ route('register.process') }}" method="POST">
            @csrf

            <label for="nis">NIS Santri</label>
            <input type="text" id="nis" name="nis"
                   placeholder="Masukkan NIS santri" required>

            <label for="kode_aktivasi">Kode Aktivasi</label>
            <input type="text" id="kode_aktivasi"
                   name="kode_aktivasi"
                   placeholder="Masukkan kode dari Pengurus" required>

            <label for="username">Username</label>
            <input type="text" id="username" name="username"
                   placeholder="Buat username" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password"
                   placeholder="Buat password" required>

            <label for="password_confirmation">Konfirmasi Password</label>
            <input type="password" id="password_confirmation"
                   name="password_confirmation"
                   placeholder="Ulangi password" required>

            <button type="submit">Daftar Akun</button>
        </form>

        <div class="login-link">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Login</a>
        </div>

    </div>

</body>
</html>
