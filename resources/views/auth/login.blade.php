<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Aplikasi Akademik</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top right, #d1f3ff, #edf6fb 45%, #fdf8ef 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 16px;
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
        }

        .login-card {
            width: 100%;
            max-width: 430px;
            border: 0;
            border-radius: 18px;
            box-shadow: 0 18px 30px rgba(0, 52, 89, 0.12);
        }

        .login-logo {
            width: 100%;
            height: auto;
            display: block;
            margin: 0 auto;
        }

        .logo-shine {
            position: relative;
            width: 96px;
            margin: 0 auto 10px;
            overflow: hidden;
            border-radius: 0;
            display: block;
            line-height: 0;
        }

        .logo-shine img {
            display: block;
        }

        .logo-shine::after {
            content: "";
            position: absolute;
            top: 0;
            left: -60%;
            width: 40%;
            height: 100%;
            background: linear-gradient(110deg, rgba(255, 255, 255, 0), rgba(255, 255, 255, 0.65), rgba(255, 255, 255, 0));
            transform: skewX(-25deg);
            animation: logoShine 4s ease-in-out infinite;
            pointer-events: none;
        }

        @keyframes logoShine {
            0%, 62% {
                left: -60%;
                opacity: 0;
            }
            66% {
                opacity: 0.8;
            }
            82% {
                left: 120%;
                opacity: 0.55;
            }
            100% {
                left: 120%;
                opacity: 0;
            }
        }
    </style>
</head>
<body>
<div class="card login-card">
    <div class="card-body p-4 p-md-5">
        <span class="logo-shine">
            <img src="{{ asset('images/Logo_Polnes.png') }}" alt="Logo Polnes" class="login-logo">
        </span>
        <h1 class="h4 mb-1 fw-bold">Login User</h1>
        <p class="text-secondary mb-4">Masuk untuk mengelola data jurusan, prodi, mahasiswa, dan user login.</p>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if($errors->has('login'))
            <div class="alert alert-danger">{{ $errors->first('login') }}</div>
        @endif

        <form action="{{ route('login.attempt') }}" method="POST" class="d-grid gap-3">
            @csrf
            <div>
                <label class="form-label">User ID</label>
                <input type="text" name="userid" value="{{ old('userid') }}" class="form-control" required autofocus>
            </div>
            <div>
                <label class="form-label">Password</label>
                <input type="password" name="passw" class="form-control" required>
            </div>
            <button class="btn btn-primary" type="submit">Login</button>
        </form>

    </div>
</div>
</body>
</html>
