<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Aplikasi Peminjaman Alat</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            background:
                linear-gradient(135deg, #4f46e5, #2563eb);
        }

        .login-card {
            width: 420px;
            background: #fff;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0, 0, 0, .2);
        }

        .login-header {
            background: #343a40;
            color: white;
            text-align: center;
            padding: 30px;
        }

        .login-header i {
            font-size: 50px;
            margin-bottom: 10px;
        }

        .login-header h3 {
            margin: 0;
            font-weight: 700;
        }

        .login-body {
            padding: 30px;
        }

        .form-control {
            height: 50px;
            border-radius: 10px;
        }

        .input-group-text {
            border-radius: 0 10px 10px 0;
        }

        .btn-login {
            height: 50px;
            border-radius: 10px;
            font-weight: 600;
        }

        .copyright {
            text-align: center;
            font-size: 13px;
            color: #888;
            margin-top: 20px;
        }

        .alert {
            border-radius: 10px;
        }
    </style>
</head>

<body>

    <div class="login-card">

        <div class="login-header">
            <i class="fas fa-toolbox"></i>
            <h3>Aplikasi Peminjaman Alat</h3>
            <p class="mb-0 mt-2">Silakan Login</p>
        </div>

        <div class="login-body">

            @if(session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
            @endif

            <form action="{{ route('login.proses') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">
                        Username
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="fas fa-user"></i>
                        </span>

                        <input
                            type="text"
                            name="username"
                            class="form-control"
                            placeholder="Masukkan Username"
                            required>

                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">
                        Password
                    </label>

                    <div class="input-group">

                        <span class="input-group-text">
                            <i class="fas fa-lock"></i>
                        </span>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            placeholder="Masukkan Password"
                            required>

                    </div>
                </div>

                <button
                    type="submit"
                    class="btn btn-primary w-100 btn-login">

                    <i class="fas fa-sign-in-alt"></i>
                    Login

                </button>

            </form>

            <div class="copyright">
                © 2026 Aplikasi Peminjaman Alat
            </div>

        </div>

    </div>

</body>

</html>