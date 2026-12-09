
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PPLG</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            font-family: Arial, sans-serif;
            background: #eef4fc;
        }

        .login-container {
            width: 90%;
            max-width: 420px;
            padding: 35px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.1);
        }

        .logo {
            text-align: center;
            font-size: 45px;
            margin-bottom: 10px;
        }

        h2 {
            color: #bec6d1;
            text-align: center;
            margin-bottom: 8px;
        }

        .description {
            text-align: center;
            color: #718096;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 18px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd8e8;
            border-radius: 7px;
        }

        .login-button {
            width: 100%;
            padding: 13px;
            border: none;
            border-radius: 7px;
            background: #2868c7;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .login-button:hover {
            background: #1d519e;
        }

        .error {
            color: #c0392b;
            font-size: 13px;
            margin-top: 12px;
        }

        .success {
            color: #218838;
            background: #e8f7ec;
            padding: 12px;
            border-radius: 7px;
            font-size: 13px;
            margin-bottom: 18px;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #2868c7;
            text-decoration: none;
            font-size: 14px;
        }

        /* TOMBOL LOGOUT */
        .logout-area {
            display: flex;
            justify-content: flex-end;
            margin-bottom: 20px;
        }

        .logout-form {
            margin: 0;
        }

        .logout-button {
            padding: 10px 17px;
            border: none;
            border-radius: 7px;
            background: #e74c3c;
            color: white;
            font-weight: bold;
            cursor: pointer;
        }

        .logout-button:hover {
            background: #c0392b;
        }
    </style>
</head>

<body>

    <div class="login-container">

        <!-- LOGOUT HANYA UNTUK ADMIN YANG SUDAH LOGIN -->
        @auth
            <div class="logout-area">
                <form action="{{ route('logout') }}" method="POST" class="logout-form">
                    @csrf

                    <button type="submit" class="logout-button">
                        Logout
                    </button>
                </form>
            </div>
        @endauth

        <div class="logo">🎓</div>

        <h2>Login</h2>

        <p class="description">
            Silakan masuk untuk mengelola data guru PPLG.
        </p>

        <!-- PESAN BERHASIL LOGOUT -->
        @if (session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <!-- FORM LOGIN -->
        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Email</label>

                <input
                    type="email"
                    name="email"
                    id="email"
                    placeholder="Masukkan email"
                    value="{{ old('email') }}"
                    required
                >
            </div>

            <div class="form-group">
                <label for="password">Password</label>

                <input
                    type="password"
                    name="password"
                    id="password"
                    placeholder="Masukkan password"
                    required
                >
            </div>

            <button type="submit" class="login-button">
                Masuk
            </button>

            @if ($errors->any())
                <p class="error">
                    {{ $errors->first() }}
                </p>
            @endif

        </form>

        <a href="{{ url('/') }}" class="back-link">
            Kembali ke Beranda
        </a>

    </div>

</body>
</html>
